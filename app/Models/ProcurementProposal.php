<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementProposal extends Model
{
    protected $table = 'procurement_proposals';
    
    protected $fillable = [
        'procurement_item_id', 'company_name', 'contact_person', 'email',
        'phone', 'product_name', 'product_description', 'quantity_offered',
        'unit_price', 'total_price', 'delivery_time', 'specifications',
        'warranty_period', 'additional_documents', 'proposal_file', 'terms_conditions',
        'status', 'admin_notes', 'reviewed_at', 'reviewed_by'
    ];
    
    protected $casts = [
        'additional_documents' => 'array',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'reviewed_at' => 'datetime'
    ];
    
    public function procurementItem(): BelongsTo
    {
        return $this->belongsTo(ProcurementItem::class);
    }
    
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
    
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
    
    public function isAccepted(): bool
    {
        return $this->status === 'accepted';
    }
}
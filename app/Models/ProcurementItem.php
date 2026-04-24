<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementItem extends Model
{
    protected $table = 'procurement_items';
    
    protected $fillable = [
        'title', 'description', 'category', 'quantity_required', 'unit',
        'estimated_budget', 'deadline', 'status', 'is_purchased',
        'purchased_at', 'purchase_notes', 'created_by'
    ];
    
    protected $casts = [
        'deadline' => 'date',
        'purchased_at' => 'datetime',
        'estimated_budget' => 'decimal:2',
        'is_purchased' => 'boolean'
    ];
    
    public function proposals(): HasMany
    {
        return $this->hasMany(ProcurementProposal::class);
    }
    
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function acceptedProposal()
    {
        return $this->hasOne(ProcurementProposal::class)->where('status', 'accepted');
    }
    
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
    
    public function scopeOpen($query)
    {
        return $query->where('status', 'published')
                     ->where('deadline', '>=', now())
                     ->where('is_purchased', false);
    }
}
<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Procurement extends Model
{
    protected $fillable = [
        'reference',
        'title',
        'description',
        'type',
        'publish_date',
        'closing_date',
        'status',
        'pdf_file',
        'user_id',
    ];

    protected $casts = [
    'publish_date' => 'date',
    'closing_date' => 'date',
];

    protected $dates = ['publish_date', 'closing_date'];

    // Relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Auto Status Accessor
    public function getComputedStatusAttribute()
    {
        return $this->closing_date < Carbon::today() ? 'Closed' : 'Open';
    }
}
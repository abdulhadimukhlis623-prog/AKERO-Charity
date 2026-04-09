<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Achievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'about_us_id',
        'year',
        'title',
        'description'
    ];

    public function aboutUs()
    {
        return $this->belongsTo(AboutUs::class);
    }
}

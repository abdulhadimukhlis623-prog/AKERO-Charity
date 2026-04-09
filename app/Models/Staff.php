<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $fillable = [
        'province_id',
        'district_id',
        'village_id',
        'first_name',
        'last_name',
        'phone',
        'email',
        'position',
        'hire_date',
        'salary',
        'photo',
        'status',
    ];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;

    protected $fillable = [
        'province_id',
        'name',
        'image',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // District belongs to Province
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    // Future: District has many Villages
    public function villages()
    {
        return $this->hasMany(Village::class);
    }

    // Future: District has many Projects
    // public function projects()
    // {
    //     return $this->hasMany(Project::class);
    // }

    // app/Models/Province.php

// app/Models/District.php

public function scopeActive($query)
{
    return $query->where('status', 1);
}

    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

}

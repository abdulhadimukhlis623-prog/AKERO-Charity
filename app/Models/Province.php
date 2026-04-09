<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Future: One Province has many Districts
    public function districts()
    {
        return $this->hasMany(District::class);
    }

    // app/Models/Province.php

public function scopeActive($query)
{
    return $query->where('status', 1);
}

    public function donors()
    {
        return $this->hasMany(Donor::class);
    }


    // // Future: One Province has many Staff
    public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    public function projects()
{
    return $this->belongsToMany(Project::class);
}

    // // Future: One Province has many Projects
    // public function projects()
    // {
    //     return $this->hasMany(Project::class);
    // }

}

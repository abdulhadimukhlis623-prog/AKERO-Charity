<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    use HasFactory;

    protected $fillable = [
        'district_id',
        'name',
        'image',
        'status'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    // Village belongs to District
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    // Village belongs to Province via District
    public function province()
    {
        return $this->district->province();
    }
    
     public function staff()
    {
        return $this->hasMany(Staff::class);
    }

    // Future: Village has many Students/Farmers/Patients/Families
    // public function students() { return $this->hasMany(Student::class); }
    // public function farmers() { return $this->hasMany(Farmer::class); }
    // public function patients() { return $this->hasMany(Patient::class); }
    // public function families() { return $this->hasMany(Family::class); }
}

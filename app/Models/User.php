<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'lastname',
        'email',
        'phone',
        'password',
        'date_of_birth',
        'address',
        'city',
        'country',
        'postal_code',
        'designation',
        'department',
        'bio',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'role',
        'profile_image',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    // Accessor for full name
    public function getFullNameAttribute(): string
    {
        return trim($this->name . ' ' . $this->lastname);
    }

    // Check if user is admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Get profile image URL
    public function getProfileImageUrlAttribute(): string
    {
        if ($this->profile_image && file_exists(public_path('uploads/profile/' . $this->profile_image))) {
            return asset('uploads/profile/' . $this->profile_image);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->full_name) . '&background=0d6efd&color=fff';
    }

    // Get full address
    public function getFullAddressAttribute(): string
    {
        $addressParts = array_filter([$this->address, $this->city, $this->country, $this->postal_code]);
        return implode(', ', $addressParts);
    }

    // Get age from date of birth
    public function getAgeAttribute(): ?int
    {
        if ($this->date_of_birth) {
            return $this->date_of_birth->age;
        }
        return null;
    }

    // Get social links as array
    public function getSocialLinksAttribute(): array
    {
        return array_filter([
            'facebook' => $this->facebook,
            'twitter' => $this->twitter,
            'instagram' => $this->instagram,
            'linkedin' => $this->linkedin,
        ]);
    }
}
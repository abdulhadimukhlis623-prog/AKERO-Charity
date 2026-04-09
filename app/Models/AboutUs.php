<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AboutUs extends Model
{
    use HasFactory;

    protected $table = 'about_us';

   protected $fillable = [
    'title',
    'description',
    'video',

    'vision_title',
    'vision_description',
    'vision_image',

    'mission_title',
    'mission_description',
    'mission_image',

    'goal_title',
    'goal_description',
    'goal_image',
];

    public function principles()
    {
        return $this->hasMany(Principle::class);
    }

    public function achievements()
    {
        return $this->hasMany(Achievement::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'reading_time',
        'published_at',
        'user_id',
    ];


    protected $casts = [
    'published_at' => 'datetime',
];

    protected $dates = ['published_at'];

    // Relationship
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Auto Slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($blog) {
            $blog->slug = Str::slug($blog->title);
            $blog->reading_time = ceil(str_word_count(strip_tags($blog->content)) / 200);
        });

        static::updating(function ($blog) {
            $blog->slug = Str::slug($blog->title);
            $blog->reading_time = ceil(str_word_count(strip_tags($blog->content)) / 200);
        });
    }
}

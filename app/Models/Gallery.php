<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Gallery extends Model
{
    

    protected $fillable = [
        'category_id',
        'project_id',
        'title',
        'description',
        'cover_image',
        'images',
        'status'
    ];

    protected $casts = [
        'images' => 'array'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
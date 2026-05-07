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
        'images' => 'array' // This stores multiple images as JSON
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
    
    // Helper method to get all images as an array
    public function getImageListAttribute()
    {
        if (is_array($this->images)) {
            return $this->images;
        }
        
        // If images is stored as JSON string
        $images = json_decode($this->images, true);
        return is_array($images) ? $images : [];
    }
    
    // Get cover image or first image
    public function getDisplayImageAttribute()
    {
        if ($this->cover_image) {
            return $this->cover_image;
        }
        
        $images = $this->image_list;
        return !empty($images) ? $images[0] : null;
    }
}
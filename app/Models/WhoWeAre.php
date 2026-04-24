<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class WhoWeAre extends Model
{
    protected $table = 'who_we_are';
    
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'status'
    ];
    
    protected $casts = [
        'status' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->slug = Str::slug($model->title);
        });
        
        static::updating(function ($model) {
            $model->slug = Str::slug($model->title);
        });
    }
    
    /**
     * Get image URL attribute
     */
    public function getImageUrlAttribute()
    {
        if ($this->image && file_exists(public_path('uploads/who_we_are/' . $this->image))) {
            return asset('uploads/who_we_are/' . $this->image);
        }
        return asset('assets/images/default-placeholder.jpg');
    }
    
    /**
     * Scope for active records
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
}
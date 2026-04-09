<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'donor_id',
        'title',
        'slug',
        'short_description',
        'full_description',
        'details_text',
        'start_date',
        'end_date',
        'beneficiaries',
        'status',
        'image',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            $project->slug = Str::slug($project->title);
        });

        static::saving(function ($project) {
            $project->status = self::calculateStatus(
                $project->start_date,
                $project->end_date
            );
        });
    }

    // ✅ AUTO STATUS FUNCTION
    public static function calculateStatus($start, $end)
    {
        $today = Carbon::today();

        if ($start && $today->lt(Carbon::parse($start))) {
            return 'planned';
        }

        if ($start && $end &&
            $today->between(Carbon::parse($start), Carbon::parse($end))) {
            return 'ongoing';
        }

        if ($end && $today->gt(Carbon::parse($end))) {
            return 'completed';
        }

        return 'planned';
    }

    // ✅ ALWAYS RETURN UPDATED STATUS (REALTIME)
    public function getStatusAttribute($value)
    {
        return self::calculateStatus(
            $this->start_date,
            $this->end_date
        );
    }

    // RELATIONS
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function provinces()
    {
        return $this->belongsToMany(Province::class);
    }
}
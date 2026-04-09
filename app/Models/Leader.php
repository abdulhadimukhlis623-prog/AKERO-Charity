<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Leader extends Model
{
    use HasFactory;

    protected $fillable = [
        'leadership_group_id',
        'name',
        'position',
        'image',
        'biography',
        'email',
        'phone',
        'status'
    ];

    public function group()
    {
        return $this->belongsTo(LeadershipGroup::class,'leadership_group_id');
    }

    public function directorMessage()
    {
     return $this->hasOne(DirectorMessage::class);
    }
}

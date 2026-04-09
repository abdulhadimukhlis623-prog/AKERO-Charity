<?php

// app/Models/DirectorMessage.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DirectorMessage extends Model
{
    protected $fillable = [
        'leader_id',
        'title',
        'message',
    ];

    public function leader()
    {
        return $this->belongsTo(Leader::class);
    }
}
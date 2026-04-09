<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactReply extends Model
{
    protected $fillable = [
        'contact_message_id',
        'message',
        'is_admin'
    ];

    public function message()
    {
        return $this->belongsTo(ContactMessage::class);
    }
}

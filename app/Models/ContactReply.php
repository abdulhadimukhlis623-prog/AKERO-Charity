<?php
// File: app/Models/ContactReply.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_message_id',
        'message',
        'is_admin',
        'admin_name',
    ];

    protected $casts = [
        'is_admin' => 'boolean',
    ];

    public function message()
    {
        return $this->belongsTo(ContactMessage::class, 'contact_message_id');
    }

    public function getSenderNameAttribute()
    {
        if ($this->is_admin) {
            return $this->admin_name ?? 'Support Team';
        }
        return $this->message->name ?? 'User';
    }
}
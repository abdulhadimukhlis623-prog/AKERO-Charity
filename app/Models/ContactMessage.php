<?php
// File: app/Models/ContactMessage.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'subject',
        'message',
        'status',
        'ip_address',
        'user_agent',
        'read_at',
        'replied_at',
        'reference_number',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'replied_at' => 'datetime',
    ];

    public function replies()
    {
        return $this->hasMany(ContactReply::class);
    }

    public function getInitialsAttribute()
    {
        return strtoupper(substr($this->name, 0, 1));
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'unread' => '<span class="badge bg-danger">Unread</span>',
            'read' => '<span class="badge bg-info">Read</span>',
            'replied' => '<span class="badge bg-success">Replied</span>',
            default => '<span class="badge bg-secondary">Unknown</span>',
        };
    }

    public function scopeUnread($query)
    {
        return $query->where('status', 'unread');
    }

    public function scopeReplied($query)
    {
        return $query->where('status', 'replied');
    }
}
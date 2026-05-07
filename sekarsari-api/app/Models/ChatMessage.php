<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'session_id',
        'name',
        'phone',
        'message',
        'payload',
        'is_admin',
        'is_read',
    ];

    protected $casts = [
        'payload' => 'array',
        'is_admin' => 'boolean',
        'is_read' => 'boolean',
    ];
}

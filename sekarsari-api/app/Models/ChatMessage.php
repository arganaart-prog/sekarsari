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
        'is_admin',
        'is_read',
    ];
}

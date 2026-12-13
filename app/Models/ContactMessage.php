<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'organization',
        'subject',
        'message',
        'newsletter',
        'read_at',
    ];

    protected $casts = [
        'newsletter' => 'boolean',
        'read_at' => 'datetime',
    ];
}

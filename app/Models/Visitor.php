<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    protected $fillable = [
        'session_id',
        'ip_address',
        'url',
        'device',
        'referer',
        'city',      // <-- baru
        'region',    // <-- baru
        'country',   // <-- baru
        'user_agent',
    ];
}

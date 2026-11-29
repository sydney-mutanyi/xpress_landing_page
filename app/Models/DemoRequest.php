<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoRequest extends Model
{
    protected $fillable = [
        'name',
        'company',
        'email',
        'phone',
        'subscribers',
        'message',
        'source',
        'status',
        'ip_address',
        'user_agent',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolSetting extends Model
{
    protected $fillable = ['npsn', 'name', 'dapodik_token', 'dapodik_url', 'last_sync_at'];

    protected $casts = [
        'last_sync_at' => 'datetime',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Map database notifications table (Laravel default)
 */
class DatabaseNotification extends Model
{
    protected $table = 'notifications';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id','type','notifiable_type','notifiable_id','data','read_at'];

    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];
}

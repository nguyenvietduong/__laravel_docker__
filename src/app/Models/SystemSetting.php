<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory;

    protected $table = 'system_settings';

    protected $fillable = [
        'group','key','value','type','label','description','is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];
}

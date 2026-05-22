<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','code','check_in_time','check_out_time','late_threshold_minutes','work_days','is_default','is_active','description',
    ];

    protected $casts = [
        'check_in_time'          => 'string',
        'check_out_time'         => 'string',
        'late_threshold_minutes' => 'integer',
        'work_days'              => 'array',
        'is_default'             => 'boolean',
        'is_active'              => 'boolean',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'work_schedule_id');
    }
}

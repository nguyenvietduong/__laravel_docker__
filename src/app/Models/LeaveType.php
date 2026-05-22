<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','code','days_per_year','is_paid','requires_approval','min_notice_days','allow_half_day','color','description','is_active','sort_order',
    ];

    protected $casts = [
        'days_per_year' => 'integer',
        'is_paid' => 'boolean',
        'requires_approval' => 'boolean',
        'min_notice_days' => 'integer',
        'allow_half_day' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function balances()
    {
        return $this->hasMany(LeaveBalance::class, 'leave_type_id');
    }
}

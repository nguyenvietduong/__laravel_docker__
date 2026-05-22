<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasFactory;

    protected $table = 'attendance_logs';

    protected $fillable = [
        'employee_id','date','check_in','check_out','work_hours','overtime_hours','status','leave_request_id','check_in_ip','check_out_ip','note','is_manual','edited_by',
    ];

    protected $casts = [
        'date'           => 'date',
        'check_in'       => 'string',
        'check_out'      => 'string',
        'work_hours'     => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'is_manual'      => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function leaveRequest()
    {
        return $this->belongsTo(LeaveRequest::class, 'leave_request_id');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}

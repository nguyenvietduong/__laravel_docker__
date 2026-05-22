<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * EmployeeSalaryHistory: lịch sử thay đổi lương (immutable)
 */
class EmployeeSalaryHistory extends Model
{
    use HasFactory;

    protected $table = 'employee_salary_histories';

    public $timestamps = false; // chỉ created_at được dùng

    protected $fillable = [
        'employee_id', 'old_salary', 'new_salary', 'old_allowances', 'new_allowances',
        'reason', 'note', 'effective_date', 'approved_by',
    ];

    protected $casts = [
        'old_salary' => 'decimal:2',
        'new_salary' => 'decimal:2',
        'old_allowances' => 'decimal:2',
        'new_allowances' => 'decimal:2',
        'effective_date' => 'date',
        'created_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

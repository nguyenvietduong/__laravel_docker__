<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id','month','year','standard_work_days','actual_work_days','leave_days','unpaid_leave_days','overtime_hours',
        'base_salary','actual_base','allowances','overtime_pay','bonus','other_income','gross_salary',
        'bhxh_employee','bhyt_employee','bhtn_employee','pit','other_deductions',
        'bhxh_employer','bhyt_employer','bhtn_employer','total_employer_cost','net_salary',
        'status','paid_at','payment_method','generated_by','confirmed_by','note',
    ];

    protected $casts = [
        'month' => 'integer',
        'year' => 'integer',
        'standard_work_days' => 'decimal:1',
        'actual_work_days' => 'decimal:1',
        'leave_days' => 'decimal:1',
        'unpaid_leave_days' => 'decimal:1',
        'overtime_hours' => 'decimal:2',
        'base_salary' => 'decimal:2',
        'actual_base' => 'decimal:2',
        'allowances' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'bonus' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function allowanceDetails()
    {
        return $this->hasMany(PayrollAllowanceDetail::class, 'payroll_id');
    }
}

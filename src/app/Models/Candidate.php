<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'job_posting_id','full_name','email','phone','date_of_birth','current_position','current_company','years_of_experience','cv_path','cv_filename','expected_salary','stage','rejection_reason','offer_salary','expected_join_date','converted_employee_id','note','assigned_to',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'expected_salary' => 'decimal:2',
        'offer_salary' => 'decimal:2',
        'expected_join_date' => 'date',
        'years_of_experience' => 'integer',
    ];

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class, 'job_posting_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'converted_employee_id');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}

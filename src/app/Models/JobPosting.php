<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPosting extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'department_id','title','code','description','requirements','benefits','employment_type','vacancies','salary_min','salary_max','salary_negotiable','open_date','deadline','status','created_by',
    ];

    protected $casts = [
        'vacancies' => 'integer',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'open_date' => 'date',
        'deadline' => 'date',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'job_posting_id');
    }
}

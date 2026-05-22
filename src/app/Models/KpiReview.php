<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KpiReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id','kpi_template_id','reviewer_id','period','period_value','criteria_scores',
        'self_total_score','manager_total_score','final_score','grade','self_review','manager_comment','development_plan','status','self_submitted_at','completed_at',
    ];

    protected $casts = [
        'criteria_scores' => 'array',
        'self_total_score' => 'decimal:2',
        'manager_total_score' => 'decimal:2',
        'final_score' => 'decimal:2',
        'self_submitted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function template()
    {
        return $this->belongsTo(KpiTemplate::class, 'kpi_template_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}

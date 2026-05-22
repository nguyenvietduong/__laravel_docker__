<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AllowanceType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name','code','is_taxable','is_active','description',
    ];

    protected $casts = [
        'is_taxable' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function employeeAllowances()
    {
        return $this->hasMany(EmployeeAllowance::class, 'allowance_type_id');
    }
}

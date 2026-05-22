<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Position
 *
 * Model cho chức danh/vị trí công việc.
 *
 * Cột chính (theo migration):
 * - id
 * - department_id: references `departments`
 * - name, code, level, description, is_active
 * - timestamps
 *
 * Quan hệ:
 * - department(): belongsTo(Department)
 * - employees(): hasMany(Employee)
 */
class Position extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'name',
        'code',
        'level',
        'description',
        'is_active',
    ];

    protected $casts = [
        'level' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class, 'position_id');
    }
}

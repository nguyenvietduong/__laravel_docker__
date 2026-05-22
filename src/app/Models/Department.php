<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Department
 *
 * Model đại diện cho một phòng ban trong công ty.
 *
 * Cột chính (theo migration):
 * - id: bigint
 * - name: string
 * - code: string (unique)
 * - description: text|null
 * - parent_id: nullable self reference (để hỗ trợ cây phòng ban)
 * - manager_id: nullable reference tới `employees` (quản lý trực tiếp)
 * - is_active: boolean
 * - sort_order: unsigned small integer
 * - timestamps
 *
 * Quan hệ thường dùng:
 * - parent(): belongsTo(Department)
 * - children(): hasMany(Department)
 * - manager(): belongsTo(Employee) (nullable)
 * - employees(): hasMany(Employee)
 */
class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'description',
        'parent_id',
        'manager_id',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /** Parent department (nullable self relation) */
    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    /** Child departments */
    public function children()
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /** Manager of this department (nullable) */
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    /** Employees that belong to this department */
    public function employees()
    {
        return $this->hasMany(Employee::class, 'department_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

/**
 * App\Models\Employee
 *
 * Model đại diện cho nhân viên. Các trường nhạy cảm như `id_card`,
 * `bank_account`, `tax_code` được lưu dưới dạng TEXT theo migration (dự kiến
 * chứa dữ liệu đã mã hoá). Việc mã hoá/giải mã nên được xử lý khi lưu/đọc
 * (ví dụ: Mutators / Accessors hoặc sử dụng casts nếu dùng package hỗ trợ).
 *
 * Cột chính (theo migration):
 * - id, user_id
 * - code, full_name, date_of_birth, gender
 * - id_card (encrypted), contact fields (phone, personal_email, company_email)
 * - department_id, position_id, manager_id
 * - join_date, probation_end_date, contract_end_date, contract_type
 * - status, base_salary, allowances
 * - bank_account (encrypted), bank_name, bank_branch
 * - tax_code (encrypted), social_insurance_code, dependants
 * - avatar, emergency contact fields, note
 * - timestamps, deleted_at (soft deletes)
 *
 * Quan hệ thường dùng:
 * - user(): belongsTo(User)
 * - department(): belongsTo(Department)
 * - position(): belongsTo(Position)
 * - manager(): belongsTo(Employee)
 * - subordinates(): hasMany(Employee)
 */
class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'code',
        'full_name',
        'date_of_birth',
        'gender',
        'id_card',
        'phone',
        'personal_email',
        'company_email',
        'address',
        'temporary_address',
        'department_id',
        'position_id',
        'manager_id',
        'join_date',
        'probation_end_date',
        'contract_end_date',
        'contract_type',
        'status',
        'base_salary',
        'allowances',
        'bank_account',
        'bank_name',
        'bank_branch',
        'tax_code',
        'social_insurance_code',
        'dependants',
        'avatar',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relation',
        'note',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'join_date' => 'date',
        'probation_end_date' => 'date',
        'contract_end_date' => 'date',
        'base_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'dependants' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * Hide sensitive fields from array / JSON serialization
     */
    protected $hidden = [
        'id_card',
        'bank_account',
        'tax_code',
    ];

    /**
     * Encrypt sensitive fields when setting them on the model.
     */
    public function setIdCardAttribute($value)
    {
        $this->attributes['id_card'] = $value === null ? null : Crypt::encryptString($value);
    }

    public function getIdCardAttribute($value)
    {
        if ($value === null) {
            return null;
        }
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException $e) {
            // If it's not encrypted (older data), return raw value
            return $value;
        }
    }

    public function setBankAccountAttribute($value)
    {
        $this->attributes['bank_account'] = $value === null ? null : Crypt::encryptString($value);
    }

    public function getBankAccountAttribute($value)
    {
        if ($value === null) {
            return null;
        }
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException $e) {
            return $value;
        }
    }

    public function setTaxCodeAttribute($value)
    {
        $this->attributes['tax_code'] = $value === null ? null : Crypt::encryptString($value);
    }

    public function getTaxCodeAttribute($value)
    {
        if ($value === null) {
            return null;
        }
        try {
            return Crypt::decryptString($value);
        } catch (DecryptException $e) {
            return $value;
        }
    }

    /** Account (optional) */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Department */
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /** Position (may be null) */
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    /** Direct manager (self relation) */
    public function manager()
    {
        return $this->belongsTo(self::class, 'manager_id');
    }

    /** Employees managed by this employee */
    public function subordinates()
    {
        return $this->hasMany(self::class, 'manager_id');
    }
}

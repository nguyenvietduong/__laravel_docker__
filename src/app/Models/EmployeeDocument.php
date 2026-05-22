<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * EmployeeDocument: tài liệu đính kèm của nhân viên (hợp đồng, CV, chứng chỉ...)
 */
class EmployeeDocument extends Model
{
    use HasFactory;

    protected $table = 'employee_documents';

    protected $fillable = [
        'employee_id', 'type', 'title', 'file_path', 'file_name', 'mime_type', 'file_size',
        'issued_date', 'expired_date', 'note', 'uploaded_by',
    ];

    protected $casts = [
        'issued_date' => 'date',
        'expired_date' => 'date',
        'file_size' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}

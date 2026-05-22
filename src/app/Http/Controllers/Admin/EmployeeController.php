<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSalaryHistory;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'position', 'manager']);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('contract_type')) {
            $query->where('contract_type', $request->contract_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', '%' . $search . '%')
                  ->orWhere('code', 'like', '%' . $search . '%')
                  ->orWhere('company_email', 'like', '%' . $search . '%');
            });
        }

        $employees = $query->orderBy('code')->paginate(20)->withQueryString();

        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('admin.employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $positions   = Position::where('is_active', true)->orderBy('name')->get();
        $managers    = Employee::where('status', 'active')->orderBy('full_name')->get();

        return view('admin.employees.create', compact('departments', 'positions', 'managers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'                   => ['required', 'string', 'max:255'],
            'date_of_birth'               => ['nullable', 'date'],
            'gender'                      => ['nullable', 'in:male,female,other'],
            'id_card'                     => ['nullable', 'string', 'max:20'],
            'phone'                       => ['nullable', 'string', 'max:20'],
            'personal_email'              => ['nullable', 'email', 'max:255'],
            'company_email'               => ['nullable', 'email', 'max:255', 'unique:employees,company_email'],
            'address'                     => ['nullable', 'string', 'max:500'],
            'temporary_address'           => ['nullable', 'string', 'max:500'],
            'department_id'               => ['nullable', 'exists:departments,id'],
            'position_id'                 => ['nullable', 'exists:positions,id'],
            'manager_id'                  => ['nullable', 'exists:employees,id'],
            'join_date'                   => ['nullable', 'date'],
            'probation_end_date'          => ['nullable', 'date'],
            'contract_end_date'           => ['nullable', 'date'],
            'contract_type'               => ['nullable', 'in:full_time,part_time,probation,contract,intern'],
            'status'                      => ['nullable', 'in:active,probation,on_leave,resigned,terminated'],
            'base_salary'                 => ['nullable', 'numeric', 'min:0'],
            'allowances'                  => ['nullable', 'numeric', 'min:0'],
            'bank_account'                => ['nullable', 'string', 'max:30'],
            'bank_name'                   => ['nullable', 'string', 'max:100'],
            'bank_branch'                 => ['nullable', 'string', 'max:100'],
            'tax_code'                    => ['nullable', 'string', 'max:20'],
            'social_insurance_code'       => ['nullable', 'string', 'max:20'],
            'dependants'                  => ['nullable', 'integer', 'min:0'],
            'emergency_contact_name'      => ['nullable', 'string', 'max:100'],
            'emergency_contact_phone'     => ['nullable', 'string', 'max:20'],
            'emergency_contact_relation'  => ['nullable', 'string', 'max:50'],
            'note'                        => ['nullable', 'string'],
            'avatar'                      => ['nullable', 'image', 'max:2048'],
        ]);

        $data['code']   = $this->generateCode();
        $data['status'] = $data['status'] ?? 'active';

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $employee = Employee::create($data);

        // Create initial salary history record
        if (!empty($data['base_salary']) || !empty($data['allowances'])) {
            EmployeeSalaryHistory::create([
                'employee_id'    => $employee->id,
                'old_salary'     => 0,
                'new_salary'     => $data['base_salary'] ?? 0,
                'old_allowances' => 0,
                'new_allowances' => $data['allowances'] ?? 0,
                'reason'         => 'Khởi tạo lương ban đầu',
                'effective_date' => $data['join_date'] ?? now()->toDateString(),
                'created_at'     => now(),
            ]);
        }

        return redirect()->route('admin.employees.show', $employee)
            ->with('success', 'Nhân viên "' . $employee->full_name . '" (' . $employee->code . ') đã được tạo thành công.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'position', 'manager', 'user']);

        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
        $positions   = Position::where('is_active', true)->orderBy('name')->get();
        $managers    = Employee::where('status', 'active')
            ->where('id', '!=', $employee->id)
            ->orderBy('full_name')
            ->get();

        return view('admin.employees.edit', compact('employee', 'departments', 'positions', 'managers'));
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'full_name'                   => ['required', 'string', 'max:255'],
            'date_of_birth'               => ['nullable', 'date'],
            'gender'                      => ['nullable', 'in:male,female,other'],
            'id_card'                     => ['nullable', 'string', 'max:20'],
            'phone'                       => ['nullable', 'string', 'max:20'],
            'personal_email'              => ['nullable', 'email', 'max:255'],
            'company_email'               => ['nullable', 'email', 'max:255', 'unique:employees,company_email,' . $employee->id],
            'address'                     => ['nullable', 'string', 'max:500'],
            'temporary_address'           => ['nullable', 'string', 'max:500'],
            'department_id'               => ['nullable', 'exists:departments,id'],
            'position_id'                 => ['nullable', 'exists:positions,id'],
            'manager_id'                  => ['nullable', 'exists:employees,id'],
            'join_date'                   => ['nullable', 'date'],
            'probation_end_date'          => ['nullable', 'date'],
            'contract_end_date'           => ['nullable', 'date'],
            'contract_type'               => ['nullable', 'in:full_time,part_time,probation,contract,intern'],
            'status'                      => ['nullable', 'in:active,probation,on_leave,resigned,terminated'],
            'base_salary'                 => ['nullable', 'numeric', 'min:0'],
            'allowances'                  => ['nullable', 'numeric', 'min:0'],
            'bank_account'                => ['nullable', 'string', 'max:30'],
            'bank_name'                   => ['nullable', 'string', 'max:100'],
            'bank_branch'                 => ['nullable', 'string', 'max:100'],
            'tax_code'                    => ['nullable', 'string', 'max:20'],
            'social_insurance_code'       => ['nullable', 'string', 'max:20'],
            'dependants'                  => ['nullable', 'integer', 'min:0'],
            'emergency_contact_name'      => ['nullable', 'string', 'max:100'],
            'emergency_contact_phone'     => ['nullable', 'string', 'max:20'],
            'emergency_contact_relation'  => ['nullable', 'string', 'max:50'],
            'note'                        => ['nullable', 'string'],
            'avatar'                      => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            // Remove old avatar if exists
            if ($employee->avatar) {
                Storage::disk('public')->delete($employee->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $employee->update($data);

        return redirect()->route('admin.employees.show', $employee)
            ->with('success', 'Thông tin nhân viên "' . $employee->full_name . '" đã được cập nhật.');
    }

    public function destroy(Employee $employee)
    {
        $name = $employee->full_name;
        $employee->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Đã xóa nhân viên "' . $name . '".');
    }

    private function generateCode(): string
    {
        $last = Employee::withTrashed()->where('code', 'like', 'NV%')->orderByDesc('code')->value('code');
        $num  = $last ? (intval(substr($last, 2)) + 1) : 1;

        return 'NV' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}

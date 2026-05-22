<?php

namespace Database\Seeders;

use App\Models\AttendanceLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeSalaryHistory;
use App\Models\Holiday;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\Payroll;
use App\Models\Position;
use App\Models\User;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FakeDataSeeder extends Seeder
{
    private const MONTH = 4;
    private const YEAR  = 2024;

    // Ngày làm việc tháng 4/2024 (T2-T6, trừ 30/4 nghỉ lễ)
    private array $workDays = [
        '2024-04-01','2024-04-02','2024-04-03','2024-04-04','2024-04-05',
        '2024-04-08','2024-04-09','2024-04-10','2024-04-11','2024-04-12',
        '2024-04-15','2024-04-16','2024-04-17','2024-04-18','2024-04-19',
        '2024-04-22','2024-04-23','2024-04-24','2024-04-25','2024-04-26',
        '2024-04-29',
    ];

    private const STANDARD_WORK_DAYS = 22; // Tổng T2-T6 tháng 4 (bao gồm ngày lễ 30/4)
    private const HOLIDAY_DAYS       = 1;  // 30/4

    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $this->cleanOldData();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $adminUser = User::where('email', 'admin@test.com')->first();

        $this->seedHolidays();
        $schedule  = $this->seedWorkSchedule();
        $depts     = $this->seedDepartments();
        $positions = $this->seedPositions($depts);
        $leaveTypes = $this->seedLeaveTypes();
        $employees  = $this->seedEmployees($depts, $positions, $schedule, $adminUser);
        $this->seedLeaveRequestsAndAttendance($employees, $leaveTypes, $adminUser);
        $this->seedPayroll($employees, $leaveTypes, $adminUser);

        $this->command->info('✅  Fake data seeded successfully!');
    }

    // ──────────────────────────────────────────────────────────────
    private function cleanOldData(): void
    {
        Payroll::truncate();
        AttendanceLog::truncate();
        LeaveBalance::truncate();
        LeaveRequest::truncate();
        EmployeeSalaryHistory::truncate();
        Employee::withTrashed()->forceDelete();
        User::where('email', '!=', 'admin@test.com')->delete();
        Position::truncate();
        Department::truncate();
        WorkSchedule::truncate();
        LeaveType::truncate();
        Holiday::truncate();
    }

    // ──────────────────────────────────────────────────────────────
    private function seedHolidays(): void
    {
        $holidays = [
            ['date' => '2024-04-30', 'name' => 'Ngày Giải phóng miền Nam',  'is_recurring' => true],
            ['date' => '2024-05-01', 'name' => 'Quốc tế Lao động',           'is_recurring' => true],
            ['date' => '2024-01-01', 'name' => 'Tết Dương lịch',             'is_recurring' => true],
        ];
        foreach ($holidays as $h) {
            Holiday::create($h);
        }
    }

    // ──────────────────────────────────────────────────────────────
    private function seedWorkSchedule(): WorkSchedule
    {
        return WorkSchedule::create([
            'name'                   => 'Ca hành chính',
            'code'                   => 'HC',
            'check_in_time'          => '08:00:00',
            'check_out_time'         => '17:00:00',
            'late_threshold_minutes' => 15,
            'work_days'              => [1, 2, 3, 4, 5],
            'is_default'             => true,
            'is_active'              => true,
            'description'            => 'Ca làm việc hành chính 8h–17h, thứ Hai đến thứ Sáu',
        ]);
    }

    // ──────────────────────────────────────────────────────────────
    private function seedDepartments(): array
    {
        $data = [
            ['name' => 'Phòng Công nghệ thông tin', 'code' => 'IT',   'description' => 'Phát triển & vận hành hệ thống'],
            ['name' => 'Phòng Nhân sự',              'code' => 'HR',   'description' => 'Quản lý nhân sự & tuyển dụng'],
            ['name' => 'Phòng Kế toán',              'code' => 'FIN',  'description' => 'Kế toán & tài chính'],
            ['name' => 'Phòng Marketing',            'code' => 'MKT',  'description' => 'Tiếp thị & truyền thông'],
            ['name' => 'Phòng Kinh doanh',           'code' => 'SALES','description' => 'Bán hàng & phát triển kinh doanh'],
        ];
        $out = [];
        foreach ($data as $d) {
            $out[$d['code']] = Department::create($d);
        }
        return $out;
    }

    // ──────────────────────────────────────────────────────────────
    private function seedPositions(array $depts): array
    {
        $data = [
            ['name' => 'Trưởng phòng IT',          'code' => 'IT-MANAGER',  'department_id' => $depts['IT']->id,    'level' => 4],
            ['name' => 'Lập trình viên Senior',    'code' => 'IT-DEV-SR',   'department_id' => $depts['IT']->id,    'level' => 2],
            ['name' => 'Lập trình viên Junior',    'code' => 'IT-DEV-JR',   'department_id' => $depts['IT']->id,    'level' => 1],
            ['name' => 'Kỹ thuật viên IT',         'code' => 'IT-SUPPORT',  'department_id' => $depts['IT']->id,    'level' => 1],
            ['name' => 'Trưởng phòng Nhân sự',     'code' => 'HR-MANAGER',  'department_id' => $depts['HR']->id,    'level' => 4],
            ['name' => 'Chuyên viên Nhân sự',      'code' => 'HR-STAFF',    'department_id' => $depts['HR']->id,    'level' => 1],
            ['name' => 'Kế toán trưởng',           'code' => 'FIN-CHIEF',   'department_id' => $depts['FIN']->id,   'level' => 3],
            ['name' => 'Kế toán viên',             'code' => 'FIN-STAFF',   'department_id' => $depts['FIN']->id,   'level' => 1],
            ['name' => 'Trưởng phòng Marketing',   'code' => 'MKT-MANAGER', 'department_id' => $depts['MKT']->id,   'level' => 4],
            ['name' => 'Chuyên viên Marketing',    'code' => 'MKT-STAFF',   'department_id' => $depts['MKT']->id,   'level' => 1],
            ['name' => 'Trưởng phòng Kinh doanh',  'code' => 'SALES-MGR',   'department_id' => $depts['SALES']->id, 'level' => 4],
            ['name' => 'Nhân viên Kinh doanh',     'code' => 'SALES-STAFF', 'department_id' => $depts['SALES']->id, 'level' => 1],
        ];
        $out = [];
        foreach ($data as $d) {
            $pos = Position::create($d);
            $out[$d['code']] = $pos;
        }
        return $out;
    }

    // ──────────────────────────────────────────────────────────────
    private function seedLeaveTypes(): array
    {
        $data = [
            ['name' => 'Nghỉ phép năm',   'code' => 'NPN', 'days_per_year' => 12, 'is_paid' => true,  'requires_approval' => true,  'min_notice_days' => 3,  'allow_half_day' => true,  'color' => 'success',   'sort_order' => 1],
            ['name' => 'Nghỉ ốm',         'code' => 'NO',  'days_per_year' => 30, 'is_paid' => true,  'requires_approval' => true,  'min_notice_days' => 0,  'allow_half_day' => true,  'color' => 'warning',   'sort_order' => 2],
            ['name' => 'Nghỉ việc riêng', 'code' => 'NVR', 'days_per_year' => 3,  'is_paid' => true,  'requires_approval' => true,  'min_notice_days' => 1,  'allow_half_day' => false, 'color' => 'info',      'sort_order' => 3],
            ['name' => 'Nghỉ thai sản',   'code' => 'NTS', 'days_per_year' => 180,'is_paid' => true,  'requires_approval' => true,  'min_notice_days' => 30, 'allow_half_day' => false, 'color' => 'primary',   'sort_order' => 4],
            ['name' => 'Nghỉ không lương','code' => 'NKL', 'days_per_year' => 0,  'is_paid' => false, 'requires_approval' => true,  'min_notice_days' => 3,  'allow_half_day' => false, 'color' => 'danger',    'sort_order' => 5],
        ];
        $out = [];
        foreach ($data as $d) {
            $out[$d['code']] = LeaveType::create($d);
        }
        return $out;
    }

    // ──────────────────────────────────────────────────────────────
    private function seedEmployees(array $depts, array $positions, WorkSchedule $schedule, ?User $adminUser): array
    {
        $profiles = [
            [
                'user'       => ['name' => 'Đỗ Minh Quân',     'email' => 'quan.do@hrm.vn',     'role' => 'manager'],
                'employee'   => [
                    'code' => 'NV001', 'full_name' => 'Đỗ Minh Quân',
                    'date_of_birth' => '1985-03-12', 'gender' => 'male',
                    'id_card' => '012345678901', 'phone' => '0901234567',
                    'personal_email' => 'quan.do@gmail.com', 'company_email' => 'quan.do@hrm.vn',
                    'address' => '12 Lê Duẩn, Quận 1, TP.HCM',
                    'department_id' => $depts['IT']->id, 'position_id' => $positions['IT-MANAGER']->id,
                    'join_date' => '2018-01-15', 'contract_type' => 'full_time',
                    'status' => 'active', 'base_salary' => 35000000, 'allowances' => 3000000,
                    'bank_account' => '0123456789012', 'bank_name' => 'Vietcombank', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '0123456789', 'social_insurance_code' => 'SI001', 'dependants' => 1,
                ],
                'story'      => 'Nghỉ phép dài 5 ngày (8–12/4), đi kết hợp du lịch gia đình',
                'leave'      => ['type' => 'NPN', 'start' => '2024-04-08', 'end' => '2024-04-12', 'days' => 5.0],
                'late_days'  => [],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Nguyễn Thị Lan',   'email' => 'lan.nguyen@hrm.vn',  'role' => 'hr_manager'],
                'employee'   => [
                    'code' => 'NV002', 'full_name' => 'Nguyễn Thị Lan',
                    'date_of_birth' => '1990-07-22', 'gender' => 'female',
                    'id_card' => '012345678902', 'phone' => '0912345678',
                    'personal_email' => 'lan.nguyen@gmail.com', 'company_email' => 'lan.nguyen@hrm.vn',
                    'address' => '45 Nguyễn Huệ, Quận 1, TP.HCM',
                    'department_id' => $depts['HR']->id, 'position_id' => $positions['HR-MANAGER']->id,
                    'join_date' => '2020-03-01', 'contract_type' => 'full_time',
                    'status' => 'active', 'base_salary' => 25000000, 'allowances' => 2000000,
                    'bank_account' => '1234567890123', 'bank_name' => 'BIDV', 'bank_branch' => 'Hà Nội',
                    'tax_code' => '1234567890', 'social_insurance_code' => 'SI002', 'dependants' => 0,
                ],
                'story'      => 'Đi làm đầy đủ, nghỉ 1 ngày phép năm (10/4) để giải quyết việc cá nhân',
                'leave'      => ['type' => 'NPN', 'start' => '2024-04-10', 'end' => '2024-04-10', 'days' => 1.0],
                'late_days'  => [],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Trần Văn Minh',    'email' => 'minh.tran@hrm.vn',   'role' => 'employee'],
                'employee'   => [
                    'code' => 'NV003', 'full_name' => 'Trần Văn Minh',
                    'date_of_birth' => '1992-11-08', 'gender' => 'male',
                    'id_card' => '012345678903', 'phone' => '0923456789',
                    'personal_email' => 'minh.tran@gmail.com', 'company_email' => 'minh.tran@hrm.vn',
                    'address' => '78 Điện Biên Phủ, Bình Thạnh, TP.HCM',
                    'department_id' => $depts['IT']->id, 'position_id' => $positions['IT-DEV-SR']->id,
                    'join_date' => '2019-06-01', 'contract_type' => 'full_time',
                    'status' => 'active', 'base_salary' => 30000000, 'allowances' => 1500000,
                    'bank_account' => '2345678901234', 'bank_name' => 'Techcombank', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '2345678901', 'social_insurance_code' => 'SI003', 'dependants' => 1,
                ],
                'story'      => 'Dev Senior chăm chỉ, không nghỉ ngày nào, thường xuyên tăng ca dự án deadline',
                'leave'      => null,
                'late_days'  => [],
                'absent_days'=> [],
                'ot_days'    => ['2024-04-03','2024-04-04','2024-04-09','2024-04-10','2024-04-16','2024-04-17','2024-04-23','2024-04-24'],
            ],
            [
                'user'       => ['name' => 'Lê Thị Hoa',       'email' => 'hoa.le@hrm.vn',      'role' => 'employee'],
                'employee'   => [
                    'code' => 'NV004', 'full_name' => 'Lê Thị Hoa',
                    'date_of_birth' => '1994-05-18', 'gender' => 'female',
                    'id_card' => '012345678904', 'phone' => '0934567890',
                    'personal_email' => 'hoa.le@gmail.com', 'company_email' => 'hoa.le@hrm.vn',
                    'address' => '23 Trần Hưng Đạo, Quận 5, TP.HCM',
                    'department_id' => $depts['FIN']->id, 'position_id' => $positions['FIN-STAFF']->id,
                    'join_date' => '2021-09-01', 'contract_type' => 'contract',
                    'status' => 'active', 'base_salary' => 18000000, 'allowances' => 800000,
                    'bank_account' => '3456789012345', 'bank_name' => 'ACB', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '3456789012', 'social_insurance_code' => 'SI004', 'dependants' => 0,
                ],
                'story'      => 'Nghỉ ốm 3 ngày (15–17/4) do cảm cúm nặng, có giấy chứng nhận bệnh viện',
                'leave'      => ['type' => 'NO', 'start' => '2024-04-15', 'end' => '2024-04-17', 'days' => 3.0],
                'late_days'  => [],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Phạm Quốc Tuấn',   'email' => 'tuan.pham@hrm.vn',   'role' => 'employee'],
                'employee'   => [
                    'code' => 'NV005', 'full_name' => 'Phạm Quốc Tuấn',
                    'date_of_birth' => '1997-02-28', 'gender' => 'male',
                    'id_card' => '012345678905', 'phone' => '0945678901',
                    'personal_email' => 'tuan.pham@gmail.com', 'company_email' => 'tuan.pham@hrm.vn',
                    'address' => '56 Cộng Hòa, Tân Bình, TP.HCM',
                    'department_id' => $depts['IT']->id, 'position_id' => $positions['IT-DEV-JR']->id,
                    'join_date' => '2022-07-15', 'contract_type' => 'contract',
                    'status' => 'active', 'base_salary' => 15000000, 'allowances' => 730000,
                    'bank_account' => '4567890123456', 'bank_name' => 'MB Bank', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '4567890123', 'social_insurance_code' => 'SI005', 'dependants' => 0,
                ],
                'story'      => 'Nghỉ phép năm 2 ngày (22–23/4) để tổ chức đám cưới người thân ở quê',
                'leave'      => ['type' => 'NPN', 'start' => '2024-04-22', 'end' => '2024-04-23', 'days' => 2.0],
                'late_days'  => [],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Hoàng Thị Mai',    'email' => 'mai.hoang@hrm.vn',   'role' => 'manager'],
                'employee'   => [
                    'code' => 'NV006', 'full_name' => 'Hoàng Thị Mai',
                    'date_of_birth' => '1988-09-14', 'gender' => 'female',
                    'id_card' => '012345678906', 'phone' => '0956789012',
                    'personal_email' => 'mai.hoang@gmail.com', 'company_email' => 'mai.hoang@hrm.vn',
                    'address' => '89 Lý Tự Trọng, Quận 1, TP.HCM',
                    'department_id' => $depts['MKT']->id, 'position_id' => $positions['MKT-MANAGER']->id,
                    'join_date' => '2017-04-01', 'contract_type' => 'full_time',
                    'status' => 'active', 'base_salary' => 22000000, 'allowances' => 2500000,
                    'bank_account' => '5678901234567', 'bank_name' => 'VPBank', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '5678901234', 'social_insurance_code' => 'SI006', 'dependants' => 2,
                ],
                'story'      => 'Đi làm đầy đủ cả tháng, không có ngày nghỉ hay đi muộn',
                'leave'      => null,
                'late_days'  => [],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Nguyễn Văn Đức',   'email' => 'duc.nguyen@hrm.vn',  'role' => 'employee'],
                'employee'   => [
                    'code' => 'NV007', 'full_name' => 'Nguyễn Văn Đức',
                    'date_of_birth' => '1995-12-03', 'gender' => 'male',
                    'id_card' => '012345678907', 'phone' => '0967890123',
                    'personal_email' => 'duc.nguyen@gmail.com', 'company_email' => 'duc.nguyen@hrm.vn',
                    'address' => '34 Nguyễn Đình Chiểu, Quận 3, TP.HCM',
                    'department_id' => $depts['SALES']->id, 'position_id' => $positions['SALES-STAFF']->id,
                    'join_date' => '2023-01-02', 'contract_type' => 'contract',
                    'status' => 'active', 'base_salary' => 12000000, 'allowances' => 500000,
                    'bank_account' => '6789012345678', 'bank_name' => 'Sacombank', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '6789012345', 'social_insurance_code' => 'SI007', 'dependants' => 0,
                ],
                'story'      => 'Hay đi muộn (5 ngày), nghỉ việc riêng 1 ngày (5/4) để làm thủ tục nhà',
                'leave'      => ['type' => 'NVR', 'start' => '2024-04-05', 'end' => '2024-04-05', 'days' => 1.0],
                'late_days'  => ['2024-04-01','2024-04-08','2024-04-12','2024-04-18','2024-04-25'],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Trần Thị Bích',    'email' => 'bich.tran@hrm.vn',   'role' => 'employee'],
                'employee'   => [
                    'code' => 'NV008', 'full_name' => 'Trần Thị Bích',
                    'date_of_birth' => '1996-08-25', 'gender' => 'female',
                    'id_card' => '012345678908', 'phone' => '0978901234',
                    'personal_email' => 'bich.tran@gmail.com', 'company_email' => 'bich.tran@hrm.vn',
                    'address' => '67 Võ Văn Tần, Quận 3, TP.HCM',
                    'department_id' => $depts['MKT']->id, 'position_id' => $positions['MKT-STAFF']->id,
                    'join_date' => '2022-11-01', 'contract_type' => 'contract',
                    'status' => 'active', 'base_salary' => 14000000, 'allowances' => 730000,
                    'bank_account' => '7890123456789', 'bank_name' => 'Agribank', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '7890123456', 'social_insurance_code' => 'SI008', 'dependants' => 0,
                ],
                'story'      => 'Nhân viên chăm chỉ, đi làm đúng giờ, không nghỉ ngày nào trong tháng',
                'leave'      => null,
                'late_days'  => [],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Lê Văn Hùng',      'email' => 'hung.le@hrm.vn',     'role' => 'employee'],
                'employee'   => [
                    'code' => 'NV009', 'full_name' => 'Lê Văn Hùng',
                    'date_of_birth' => '1998-04-11', 'gender' => 'male',
                    'id_card' => '012345678909', 'phone' => '0989012345',
                    'personal_email' => 'hung.le@gmail.com', 'company_email' => 'hung.le@hrm.vn',
                    'address' => '90 Đinh Tiên Hoàng, Bình Thạnh, TP.HCM',
                    'department_id' => $depts['IT']->id, 'position_id' => $positions['IT-SUPPORT']->id,
                    'join_date' => '2023-04-01', 'contract_type' => 'contract',
                    'status' => 'active', 'base_salary' => 13000000, 'allowances' => 730000,
                    'bank_account' => '8901234567890', 'bank_name' => 'OCB', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '8901234567', 'social_insurance_code' => 'SI009', 'dependants' => 0,
                ],
                'story'      => 'Nghỉ không phép 1 ngày (26/4, thứ Sáu) không thông báo, bị trừ lương',
                'leave'      => null,
                'late_days'  => [],
                'absent_days'=> ['2024-04-26'],
                'ot_days'    => [],
            ],
            [
                'user'       => ['name' => 'Phạm Thị Thu',     'email' => 'thu.pham@hrm.vn',    'role' => 'employee'],
                'employee'   => [
                    'code' => 'NV010', 'full_name' => 'Phạm Thị Thu',
                    'date_of_birth' => '1993-06-30', 'gender' => 'female',
                    'id_card' => '012345678910', 'phone' => '0990123456',
                    'personal_email' => 'thu.pham@gmail.com', 'company_email' => 'thu.pham@hrm.vn',
                    'address' => '11 Trường Sơn, Tân Bình, TP.HCM',
                    'department_id' => $depts['HR']->id, 'position_id' => $positions['HR-STAFF']->id,
                    'join_date' => '2021-03-15', 'contract_type' => 'full_time',
                    'status' => 'active', 'base_salary' => 16000000, 'allowances' => 730000,
                    'bank_account' => '9012345678901', 'bank_name' => 'TPBank', 'bank_branch' => 'TP.HCM',
                    'tax_code' => '9012345678', 'social_insurance_code' => 'SI010', 'dependants' => 1,
                ],
                'story'      => 'Thường xuyên đi muộn (8 ngày trong tháng), nhắc nhở nhiều lần vẫn không cải thiện',
                'leave'      => null,
                'late_days'  => ['2024-04-01','2024-04-02','2024-04-04','2024-04-08','2024-04-11','2024-04-15','2024-04-22','2024-04-25'],
                'absent_days'=> [],
                'ot_days'    => [],
            ],
        ];

        $adminUserId = User::where('email', 'admin@test.com')->value('id');
        $result = [];

        foreach ($profiles as $idx => $p) {
            // Tạo User
            $user = User::create([
                'name'              => $p['user']['name'],
                'email'             => $p['user']['email'],
                'password'          => Hash::make('Password123!'),
                'role'              => $p['user']['role'],
                'is_active'         => true,
                'must_change_password' => false,
            ]);

            // Tạo Employee
            $empData = array_merge($p['employee'], ['user_id' => $user->id]);
            $employee = Employee::create($empData);

            // Salary history ban đầu
            EmployeeSalaryHistory::create([
                'employee_id'    => $employee->id,
                'old_salary'     => 0,
                'new_salary'     => $employee->base_salary,
                'old_allowances' => 0,
                'new_allowances' => $employee->allowances,
                'reason'         => 'initial',
                'note'           => 'Lương khởi điểm khi ký hợp đồng',
                'effective_date' => $employee->join_date,
                'approved_by'    => $adminUserId,
            ]);

            $result[] = array_merge($p, ['model' => $employee, 'user_model' => $user]);
        }

        // Gán manager cho IT department
        $itMgrId = collect($result)->firstWhere('employee.code', 'NV001')['model']->id;
        Department::where('code', 'IT')->update(['manager_id' => $itMgrId]);

        $hrMgrId = collect($result)->firstWhere('employee.code', 'NV002')['model']->id;
        Department::where('code', 'HR')->update(['manager_id' => $hrMgrId]);

        $mktMgrId = collect($result)->firstWhere('employee.code', 'NV006')['model']->id;
        Department::where('code', 'MKT')->update(['manager_id' => $mktMgrId]);

        // Gán manager_id cho nhân viên phòng IT
        foreach ($result as $p) {
            $emp = $p['model'];
            if ($emp->department_id === Department::where('code','IT')->value('id') && $emp->code !== 'NV001') {
                $emp->update(['manager_id' => $itMgrId]);
            }
            if ($emp->department_id === Department::where('code','HR')->value('id') && $emp->code !== 'NV002') {
                $emp->update(['manager_id' => $hrMgrId]);
            }
        }

        return $result;
    }

    // ──────────────────────────────────────────────────────────────
    private function seedLeaveRequestsAndAttendance(array $employees, array $leaveTypes, ?User $adminUser): void
    {
        $adminUserId = $adminUser?->id ?? User::where('email','admin@test.com')->value('id');

        // Seed leave balances cho tất cả nhân viên
        foreach ($employees as $p) {
            $emp = $p['model'];
            foreach ($leaveTypes as $code => $lt) {
                LeaveBalance::create([
                    'employee_id'   => $emp->id,
                    'leave_type_id' => $lt->id,
                    'year'          => self::YEAR,
                    'total_days'    => $lt->days_per_year,
                    'used_days'     => 0,
                    'pending_days'  => 0,
                    'carried_over'  => 0,
                ]);
            }
        }

        $hrLanUser = User::where('email','lan.nguyen@hrm.vn')->value('id');
        $approverUserId = $hrLanUser ?? $adminUserId;

        // Tạo leave requests và attendance logs
        foreach ($employees as $p) {
            $emp       = $p['model'];
            $leave     = $p['leave'];
            $lateDays  = $p['late_days'];
            $absentDays= $p['absent_days'];
            $otDays    = $p['ot_days'];

            // Xác định ngày nghỉ phép
            $leaveDaySet = [];
            $leaveRequestId = null;
            if ($leave) {
                $lt = $leaveTypes[$leave['type']];
                $lr = LeaveRequest::create([
                    'employee_id'   => $emp->id,
                    'leave_type_id' => $lt->id,
                    'start_date'    => $leave['start'],
                    'end_date'      => $leave['end'],
                    'total_days'    => $leave['days'],
                    'reason'        => $this->leaveReason($leave['type'], $p['story']),
                    'status'        => 'approved',
                    'approved_by'   => $approverUserId,
                    'approved_at'   => Carbon::parse($leave['start'])->subDays(1),
                ]);
                $leaveRequestId = $lr->id;

                // Cập nhật balance
                LeaveBalance::where('employee_id', $emp->id)
                    ->where('leave_type_id', $lt->id)
                    ->where('year', self::YEAR)
                    ->increment('used_days', $leave['days']);

                // Danh sách ngày nghỉ phép
                $start = Carbon::parse($leave['start']);
                $end   = Carbon::parse($leave['end']);
                for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
                    if ($d->isWeekday()) {
                        $leaveDaySet[] = $d->toDateString();
                    }
                }
            }

            // Tạo attendance cho từng ngày làm việc
            foreach ($this->workDays as $dateStr) {
                if (in_array($dateStr, $leaveDaySet)) {
                    // Nghỉ phép có phép
                    AttendanceLog::create([
                        'employee_id'      => $emp->id,
                        'date'             => $dateStr,
                        'status'           => 'on_leave',
                        'leave_request_id' => $leaveRequestId,
                        'note'             => $this->leaveReason($leave['type'], $p['story']),
                    ]);
                    continue;
                }

                if (in_array($dateStr, $absentDays)) {
                    // Vắng không phép
                    AttendanceLog::create([
                        'employee_id' => $emp->id,
                        'date'        => $dateStr,
                        'status'      => 'absent',
                        'note'        => 'Vắng mặt không có lý do, không liên lạc được',
                    ]);
                    continue;
                }

                $isLate = in_array($dateStr, $lateDays);
                $isOt   = in_array($dateStr, $otDays);

                // Check-in time
                if ($isLate) {
                    $lateMinutes = rand(20, 55);
                    $checkIn = sprintf('08:%02d:00', $lateMinutes);
                } else {
                    // Đến sớm hoặc đúng giờ
                    $earlyMinutes = rand(-10, 5);
                    $checkInH = 8;
                    $checkInM = max(0, $earlyMinutes);
                    if ($earlyMinutes < 0) {
                        $checkInH = 7;
                        $checkInM = 60 + $earlyMinutes;
                    }
                    $checkIn = sprintf('%02d:%02d:00', $checkInH, $checkInM);
                }

                // Check-out time
                if ($isOt) {
                    $otHours   = rand(1, 3);
                    $checkOutH = 17 + $otHours;
                    $checkOutM = rand(0, 59);
                    $checkOut  = sprintf('%02d:%02d:00', $checkOutH, $checkOutM);
                } else {
                    $outMinutes = rand(0, 45);
                    $checkOut   = sprintf('17:%02d:00', $outMinutes);
                }

                // Tính work_hours
                $ciCarbon  = Carbon::createFromFormat('H:i:s', $checkIn);
                $coCarbon  = Carbon::createFromFormat('H:i:s', $checkOut);
                $workHours = $ciCarbon->diffInMinutes($coCarbon) / 60;
                $otHoursVal = max(0, $workHours - 8);

                $status = $isLate ? 'late' : 'present';

                AttendanceLog::create([
                    'employee_id'    => $emp->id,
                    'date'           => $dateStr,
                    'check_in'       => $checkIn,
                    'check_out'      => $checkOut,
                    'work_hours'     => round($workHours, 2),
                    'overtime_hours' => round($otHoursVal, 2),
                    'status'         => $status,
                    'check_in_ip'    => '192.168.1.' . rand(10, 50),
                    'check_out_ip'   => '192.168.1.' . rand(10, 50),
                ]);
            }

            // Thêm bản ghi holiday cho ngày 30/4
            AttendanceLog::create([
                'employee_id' => $emp->id,
                'date'        => '2024-04-30',
                'status'      => 'holiday',
                'note'        => 'Ngày Giải phóng miền Nam 30/4',
            ]);
        }
    }

    // ──────────────────────────────────────────────────────────────
    private function seedPayroll(array $employees, array $leaveTypes, ?User $adminUser): void
    {
        $adminUserId = $adminUser?->id ?? User::where('email','admin@test.com')->value('id');
        $hrUser      = User::where('email','lan.nguyen@hrm.vn')->first();
        $confirmedBy = $hrUser?->id ?? $adminUserId;

        foreach ($employees as $p) {
            $emp = $p['model'];

            // Đếm từ attendance_logs
            $logs = AttendanceLog::where('employee_id', $emp->id)
                ->where('date', 'like', '2024-04-%')
                ->get();

            $presentDays  = $logs->whereIn('status', ['present','late','remote','half_day'])->count();
            $leaveDays    = $logs->where('status', 'on_leave')->count();
            $absentDays   = $logs->where('status', 'absent')->count();
            $holidayDays  = $logs->where('status', 'holiday')->count();
            $otHoursTotal = $logs->sum('overtime_hours');

            // Xác định paid days (ngày được hưởng lương)
            // Nghỉ ốm & phép năm & việc riêng đều được trả lương
            $paidLeaveDays   = $leaveDays; // tất cả leave trong seeder này đều paid
            $unpaidLeaveDays = $absentDays;

            // Ngày công thực hưởng lương = present + paid_leave + holiday
            $paidDays = $presentDays + $paidLeaveDays + $holidayDays;

            $baseSalary = (float) $emp->base_salary;
            $allowances = (float) $emp->allowances;

            // Lương thực tế theo ngày công
            $actualBase = round($baseSalary * $paidDays / self::STANDARD_WORK_DAYS, 2);

            // Lương OT: hourly = base / standard_days / 8, OT rate = 1.5x
            $hourlyRate = $baseSalary / self::STANDARD_WORK_DAYS / 8;
            $otPay      = round($hourlyRate * 1.5 * $otHoursTotal, 2);

            // Gross
            $grossSalary = $actualBase + $allowances + $otPay;

            // Các khoản bảo hiểm NLĐ (tính trên lương cơ bản, không vượt 20x lương tối thiểu)
            $siBase = min($baseSalary, 20 * 1800000); // lương tối thiểu vùng 1 = 4,680,000 (2024), nhưng BHXH cap = 20 * lương cơ sở
            $bhxhEmployee = round($siBase * 0.08, 2);
            $bhytEmployee = round($siBase * 0.015, 2);
            $bhtnEmployee = round($siBase * 0.01, 2);

            // PIT
            $taxableIncome = $grossSalary - $bhxhEmployee - $bhytEmployee - $bhtnEmployee;
            $personalDeduction = 11000000;
            $dependantDeduction = ($emp->dependants ?? 0) * 4400000;
            $taxableNet = max(0, $taxableIncome - $personalDeduction - $dependantDeduction);
            $pit = $this->calcPIT($taxableNet);

            // Thực nhận
            $netSalary = $grossSalary - $bhxhEmployee - $bhytEmployee - $bhtnEmployee - $pit;

            // Chi phí NSDLĐ
            $bhxhEmployer = round($siBase * 0.175, 2);
            $bhytEmployer = round($siBase * 0.03, 2);
            $bhtnEmployer = round($siBase * 0.01, 2);
            $totalEmployerCost = $grossSalary + $bhxhEmployer + $bhytEmployer + $bhtnEmployer;

            Payroll::create([
                'employee_id'        => $emp->id,
                'month'              => self::MONTH,
                'year'               => self::YEAR,
                'standard_work_days' => self::STANDARD_WORK_DAYS,
                'actual_work_days'   => $presentDays,
                'leave_days'         => $paidLeaveDays,
                'unpaid_leave_days'  => $unpaidLeaveDays,
                'overtime_hours'     => round($otHoursTotal, 2),
                'base_salary'        => $baseSalary,
                'actual_base'        => $actualBase,
                'allowances'         => $allowances,
                'overtime_pay'       => $otPay,
                'bonus'              => 0,
                'other_income'       => 0,
                'gross_salary'       => round($grossSalary, 2),
                'bhxh_employee'      => $bhxhEmployee,
                'bhyt_employee'      => $bhytEmployee,
                'bhtn_employee'      => $bhtnEmployee,
                'pit'                => round($pit, 2),
                'other_deductions'   => 0,
                'bhxh_employer'      => $bhxhEmployer,
                'bhyt_employer'      => $bhytEmployer,
                'bhtn_employer'      => $bhtnEmployer,
                'total_employer_cost'=> round($totalEmployerCost, 2),
                'net_salary'         => round($netSalary, 2),
                'status'             => 'confirmed',
                'payment_method'     => 'bank_transfer',
                'generated_by'       => $adminUserId,
                'confirmed_by'       => $confirmedBy,
                'note'               => 'Bảng lương tháng ' . self::MONTH . '/' . self::YEAR . ' — ' . ($p['story'] ?? ''),
            ]);
        }
    }

    // ──────────────────────────────────────────────────────────────
    private function calcPIT(float $taxableIncome): float
    {
        $brackets = [
            [60_000_000,  0.05],
            [60_000_000,  0.10],
            [90_000_000,  0.15],
            [120_000_000, 0.20],
            [120_000_000, 0.25],
            [240_000_000, 0.30],
            [PHP_INT_MAX, 0.35],
        ];
        $tax       = 0.0;
        $remaining = $taxableIncome;
        foreach ($brackets as [$limit, $rate]) {
            if ($remaining <= 0) break;
            $taxable    = min($remaining, $limit);
            $tax       += $taxable * $rate;
            $remaining -= $taxable;
        }
        return $tax;
    }

    // ──────────────────────────────────────────────────────────────
    private function leaveReason(string $type, string $story): string
    {
        return match($type) {
            'NPN' => 'Nghỉ phép năm — ' . $story,
            'NO'  => 'Nghỉ ốm có xác nhận của bác sĩ — ' . $story,
            'NVR' => 'Nghỉ việc riêng — ' . $story,
            'NTS' => 'Nghỉ thai sản theo quy định',
            'NKL' => 'Nghỉ không lương',
            default => $story,
        };
    }
}

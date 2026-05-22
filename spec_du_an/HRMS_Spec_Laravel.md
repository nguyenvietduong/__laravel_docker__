# 🏢 HỆ THỐNG QUẢN LÝ CÔNG TY & NHÂN VIÊN
### HR Management System — Project Specification

> **Tech Stack:** Laravel 11 · Blade · Alpine.js · Tailwind CSS · MySQL 8.0
> **Phiên bản:** 1.1.0 · **Ngày:** 22/05/2026 · **Quy mô:** Startup / SME (< 100 nhân viên)

---

## 📑 Mục Lục

1. [Tổng Quan Dự Án](#1-tổng-quan-dự-án)
2. [Kiến Trúc Hệ Thống](#2-kiến-trúc-hệ-thống)
3. [Database Schema](#3-database-schema)
4. [Chi Tiết Các Mô-đun](#4-chi-tiết-các-mô-đun)
5. [Blade Template Structure](#5-blade-template-structure)
6. [Yêu Cầu Phi Chức Năng](#6-yêu-cầu-phi-chức-năng)
7. [Cấu Hình & Packages](#7-cấu-hình--packages)
8. [Roadmap Phát Triển](#8-roadmap-phát-triển)

---

## 1. Tổng Quan Dự Án

### 1.1 Mục Tiêu

Xây dựng hệ thống web quản lý nhân sự toàn diện cho Startup/SME, giúp tự động hoá các quy trình HR, giảm sai sót thủ công và nâng cao hiệu quả vận hành nội bộ.

### 1.2 Tech Stack

| Thành phần | Công nghệ | Phiên bản |
|---|---|---|
| Backend Framework | Laravel | 11.x |
| Frontend / Template | Blade + Alpine.js | Latest |
| CSS Framework | Tailwind CSS | 3.x |
| Database | MySQL | 8.0+ |
| Authentication | Laravel Breeze | Latest |
| File Storage | Laravel Storage (local / S3) | Latest |
| Queue / Job | Laravel Queue (database driver) | Latest |
| Cache | Redis | 7.x |
| Export Excel | Maatwebsite Laravel Excel | 3.x |
| Export PDF | barryvdh/laravel-dompdf | Latest |
| Permission | spatie/laravel-permission | Latest |
| Activity Log | spatie/laravel-activitylog | Latest |

### 1.3 Đối Tượng Người Dùng

| Role | Mô tả | Quyền hạn chính |
|---|---|---|
| `super_admin` | Quản trị toàn hệ thống | Toàn quyền cấu hình, xem mọi dữ liệu |
| `hr_manager` | Quản lý nhân sự | CRUD nhân viên, lương, phép, tuyển dụng |
| `manager` | Trưởng bộ phận | Xem team, duyệt phép, đánh giá KPI |
| `employee` | Nhân viên | Xem hồ sơ cá nhân, nộp đơn xin phép |

---

## 2. Kiến Trúc Hệ Thống

### 2.1 Cấu Trúc Thư Mục Laravel

```
project/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                    # Xác thực (Breeze)
│   │   │   ├── DashboardController.php
│   │   │   ├── EmployeeController.php
│   │   │   ├── DepartmentController.php
│   │   │   ├── AttendanceController.php
│   │   │   ├── LeaveController.php
│   │   │   ├── PayrollController.php
│   │   │   ├── KpiController.php
│   │   │   ├── RecruitmentController.php
│   │   │   └── ReportController.php
│   │   ├── Middleware/
│   │   │   ├── RoleMiddleware.php        # Kiểm tra role
│   │   │   └── AuditLogMiddleware.php    # Ghi log hành động
│   │   └── Requests/                    # Form Request Validation
│   │       ├── StoreEmployeeRequest.php
│   │       ├── StoreLeaveRequest.php
│   │       └── GeneratePayrollRequest.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Employee.php
│   │   ├── Department.php
│   │   ├── Position.php
│   │   ├── EmployeeDocument.php
│   │   ├── EmployeeSalaryHistory.php
│   │   ├── WorkSchedule.php
│   │   ├── Holiday.php
│   │   ├── AttendanceLog.php
│   │   ├── LeaveType.php
│   │   ├── LeaveRequest.php
│   │   ├── LeaveBalance.php
│   │   ├── AllowanceType.php
│   │   ├── EmployeeAllowance.php
│   │   ├── Payroll.php
│   │   ├── PayrollAllowanceDetail.php
│   │   ├── KpiTemplate.php
│   │   ├── KpiCriteria.php
│   │   ├── KpiReview.php
│   │   ├── JobPosting.php
│   │   ├── Candidate.php
│   │   ├── Interview.php
│   │   ├── OnboardingTask.php
│   │   ├── SystemSetting.php
│   │   └── AuditLog.php
│   ├── Services/                        # Business Logic tách biệt
│   │   ├── PayrollService.php
│   │   ├── AttendanceService.php
│   │   └── NotificationService.php
│   ├── Observers/                       # Model Observers cho audit log
│   └── Mail/
│       ├── LeaveApprovedMail.php
│       └── PayslipMail.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       ├── DepartmentSeeder.php
│       └── EmployeeSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php            # Layout chính
│       │   ├── sidebar.blade.php
│       │   └── auth.blade.php
│       ├── components/
│       │   ├── flash-message.blade.php
│       │   ├── pagination.blade.php
│       │   └── stat-card.blade.php
│       ├── dashboard/
│       ├── employees/
│       ├── attendance/
│       ├── leave/
│       ├── payroll/
│       ├── kpi/
│       └── recruitment/
└── routes/
    ├── web.php
    └── auth.php
```

### 2.2 Docker Infrastructure

Dự án chạy hoàn toàn trong Docker với các service sau:

| Service | Image | Port | Mô tả |
|---|---|---|---|
| `app` | PHP-FPM (custom Dockerfile) | — | Laravel app |
| `nginx` | nginx:alpine | 8080:80 | Web server |
| `db` | mysql:8.0 | 3306:3306 | Database |
| `redis` | redis:7-alpine | 6379:6379 | Cache + Queue |
| `queue` | PHP-FPM (custom) | — | Worker xử lý job: `queue:work --tries=3` |
| `scheduler` | PHP-FPM (custom) | — | Cron: `schedule:run` mỗi 60s |
| `vite` | node:20-alpine | 5173:5173 | Hot reload frontend |
| `phpmyadmin` | phpmyadmin:latest | 8081:80 | Quản lý DB qua UI |

**Network:** `laravel_network` (bridge)
**Volumes:** `db_data` (MySQL data), `redis_data` (Redis data)

```yaml
# Khởi chạy
docker compose up -d

# Truy cập app: http://localhost:8080
# phpMyAdmin:   http://localhost:8081
# Vite HMR:    http://localhost:5173
```

### 2.3 Routes Chính (`routes/web.php`)

```php
<?php

use App\Http\Controllers\{
    DashboardController, EmployeeController, AttendanceController,
    LeaveController, PayrollController, KpiController,
    RecruitmentController, CandidateController, ReportController
};

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ── Nhân viên ──────────────────────────────────────────────
    Route::resource('employees', EmployeeController::class);
    Route::post('employees/import', [EmployeeController::class, 'import'])->name('employees.import');
    Route::get('employees/export', [EmployeeController::class, 'export'])->name('employees.export');
    Route::get('org-chart', [EmployeeController::class, 'orgChart'])->name('org-chart');

    // ── Chấm công ──────────────────────────────────────────────
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::post('check-in', [AttendanceController::class, 'checkIn'])->name('check-in');
        Route::post('check-out', [AttendanceController::class, 'checkOut'])->name('check-out');
        Route::get('summary', [AttendanceController::class, 'summary'])->name('summary');
        Route::get('report', [AttendanceController::class, 'report'])->name('report');
    });

    // ── Nghỉ phép ──────────────────────────────────────────────
    Route::resource('leave-requests', LeaveController::class);
    Route::patch('leave-requests/{id}/approve', [LeaveController::class, 'approve'])->name('leave-requests.approve');
    Route::patch('leave-requests/{id}/reject', [LeaveController::class, 'reject'])->name('leave-requests.reject');
    Route::get('leave-balance', [LeaveController::class, 'balance'])->name('leave-requests.balance');

    // ── Lương ──────────────────────────────────────────────────
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->name('index');
        Route::post('generate', [PayrollController::class, 'generate'])->name('generate');
        Route::get('{id}/slip', [PayrollController::class, 'slip'])->name('slip');
        Route::get('{id}/slip/pdf', [PayrollController::class, 'slipPdf'])->name('slip.pdf');
        Route::post('{id}/confirm', [PayrollController::class, 'confirm'])->name('confirm');
        Route::post('send-all', [PayrollController::class, 'sendAll'])->name('send-all');
    });

    // ── KPI ────────────────────────────────────────────────────
    Route::resource('kpi', KpiController::class);

    // ── Tuyển dụng ─────────────────────────────────────────────
    Route::resource('recruitment', RecruitmentController::class);
    Route::resource('candidates', CandidateController::class);
    Route::patch('candidates/{id}/stage', [CandidateController::class, 'updateStage'])->name('candidates.stage');
    Route::post('candidates/{id}/hire', [CandidateController::class, 'hire'])->name('candidates.hire');

    // ── Báo cáo ────────────────────────────────────────────────
    Route::prefix('reports')->name('reports.')->middleware('role:hr_manager,super_admin')->group(function () {
        Route::get('headcount', [ReportController::class, 'headcount'])->name('headcount');
        Route::get('turnover', [ReportController::class, 'turnover'])->name('turnover');
        Route::get('payroll-summary', [ReportController::class, 'payrollSummary'])->name('payroll-summary');
    });
});
```

### 2.4 Middleware Phân Quyền

```php
// app/Http/Middleware/RoleMiddleware.php

public function handle(Request $request, Closure $next, ...$roles): Response
{
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    if (!in_array(auth()->user()->role, $roles)) {
        abort(403, 'Bạn không có quyền truy cập trang này.');
    }

    return $next($request);
}

// Đăng ký trong bootstrap/app.php (Laravel 11)
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ]);
})

// Sử dụng trong route
Route::middleware(['auth', 'role:hr_manager,super_admin'])->group(function () {
    // ...
});
```

---

## 3. Database Schema

> **Tổng cộng: 22 bảng chính + 3 bảng hệ thống** (sessions, cache, jobs)
>
> **Quy ước bảo mật:** `id_card`, `bank_account`, `tax_code` lưu dạng `TEXT` (ciphertext từ `Crypt::encryptString()`). Không bao giờ lưu plaintext.

### 3.1 Bảng `users`

```sql
CREATE TABLE users (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                  VARCHAR(255) NOT NULL,
    email                 VARCHAR(255) UNIQUE NOT NULL,
    password              VARCHAR(255) NOT NULL,
    role                  ENUM('super_admin','hr_manager','manager','employee') DEFAULT 'employee',
    is_active             TINYINT(1) DEFAULT 1,
    must_change_password  TINYINT(1) DEFAULT 0,      -- Bắt đổi PW lần đầu đăng nhập
    last_login_at         TIMESTAMP NULL,
    last_login_ip         VARCHAR(45),               -- Lưu IP đăng nhập lần cuối
    remember_token        VARCHAR(100),
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL,

    INDEX idx_role (role),
    INDEX idx_active (is_active),
    INDEX idx_role_active (role, is_active)
);

-- Bảng hỗ trợ auth
CREATE TABLE password_reset_tokens (
    email       VARCHAR(255) PRIMARY KEY,
    token       VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP NULL
);

CREATE TABLE sessions (
    id            VARCHAR(255) PRIMARY KEY,
    user_id       BIGINT UNSIGNED NULL,
    ip_address    VARCHAR(45),
    user_agent    TEXT,
    payload       LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_last_activity (last_activity)
);
```

### 3.2 Bảng `departments` & `positions`

```sql
CREATE TABLE departments (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    code        VARCHAR(50) UNIQUE NOT NULL,          -- VD: IT, HR, SALES
    description VARCHAR(255),
    parent_id   BIGINT UNSIGNED REFERENCES departments(id) ON DELETE SET NULL,  -- Cây phòng ban
    manager_id  BIGINT UNSIGNED REFERENCES employees(id) ON DELETE SET NULL,    -- Thêm sau qua migration riêng
    is_active   TINYINT(1) DEFAULT 1,
    sort_order  SMALLINT UNSIGNED DEFAULT 0,          -- Thứ tự hiển thị
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    INDEX idx_parent_active (parent_id, is_active),
    INDEX idx_sort (sort_order)
);

-- Lưu ý: manager_id được thêm vào departments sau khi tạo employees
-- (migration riêng để tránh circular FK dependency)

CREATE TABLE positions (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_id BIGINT UNSIGNED REFERENCES departments(id) ON DELETE CASCADE,
    name          VARCHAR(255) NOT NULL,
    code          VARCHAR(50) UNIQUE,                 -- VD: DEV-SR, ACC-JR
    level         TINYINT UNSIGNED DEFAULT 1,         -- 1=Nhân viên, 2=Senior, 3=Lead, 4=Manager, 5=Director
    description   TEXT,
    is_active     TINYINT(1) DEFAULT 1,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL,

    INDEX idx_dept_active (department_id, is_active),
    INDEX idx_level (level)
);
```

### 3.3 Bảng `employees`

```sql
CREATE TABLE employees (
    id                          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    -- Liên kết tài khoản
    user_id                     BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,

    -- Định danh
    code                        VARCHAR(20) UNIQUE NOT NULL,   -- NV001, NV002...
    full_name                   VARCHAR(255) NOT NULL,
    date_of_birth               DATE,
    gender                      ENUM('male','female','other'),
    id_card                     TEXT,                          -- Mã hoá CCCD/CMND

    -- Liên lạc
    phone                       VARCHAR(20),
    personal_email              VARCHAR(255),
    company_email               VARCHAR(255) UNIQUE,
    address                     TEXT,                          -- Địa chỉ thường trú
    temporary_address           TEXT,                          -- Địa chỉ tạm trú (THÊM MỚI)

    -- Tổ chức
    department_id               BIGINT UNSIGNED REFERENCES departments(id) ON DELETE SET NULL,
    position_id                 BIGINT UNSIGNED REFERENCES positions(id) ON DELETE SET NULL,
    manager_id                  BIGINT UNSIGNED REFERENCES employees(id) ON DELETE SET NULL,
    work_schedule_id            BIGINT UNSIGNED REFERENCES work_schedules(id) ON DELETE SET NULL,  -- Ca làm việc

    -- Hợp đồng
    join_date                   DATE NOT NULL,
    probation_end_date          DATE,                          -- Ngày kết thúc thử việc (THÊM MỚI)
    contract_end_date           DATE,                          -- Ngày hết hợp đồng (THÊM MỚI)
    contract_type               ENUM('full_time','part_time','probation','contract','intern') DEFAULT 'full_time',
    status                      ENUM('active','probation','on_leave','resigned','terminated') DEFAULT 'active',

    -- Tài chính
    base_salary                 DECIMAL(15,2) DEFAULT 0,
    allowances                  DECIMAL(15,2) DEFAULT 0,       -- Tổng phụ cấp cố định (snapshot)
    bank_account                TEXT,                          -- Mã hoá
    bank_name                   VARCHAR(100),
    bank_branch                 VARCHAR(150),                  -- Chi nhánh ngân hàng (THÊM MỚI)
    tax_code                    TEXT,                          -- Mã hoá MST cá nhân
    social_insurance_code       VARCHAR(20),                   -- Mã BHXH (đổi tên từ social_insurance)
    dependants                  TINYINT UNSIGNED DEFAULT 0,    -- Số người phụ thuộc (giảm trừ thuế)

    -- Hồ sơ
    avatar                      VARCHAR(500),
    emergency_contact_name      VARCHAR(255),                  -- Liên hệ khẩn cấp (THÊM MỚI)
    emergency_contact_phone     VARCHAR(20),
    emergency_contact_relation  VARCHAR(50),
    note                        TEXT,
    created_at                  TIMESTAMP NULL,
    updated_at                  TIMESTAMP NULL,
    deleted_at                  TIMESTAMP NULL,                -- Soft Delete

    INDEX idx_dept_status (department_id, status),
    INDEX idx_manager (manager_id),
    INDEX idx_status_contract (status, contract_type),
    INDEX idx_join_date (join_date)
);
```

### 3.4 Bảng `employee_documents` *(MỚI)*

```sql
-- Tài liệu đính kèm nhân viên: hợp đồng, bằng cấp, ảnh CCCD, chứng chỉ...
CREATE TABLE employee_documents (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id   BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    type          VARCHAR(50) NOT NULL,     -- contract, degree, id_card, certificate...
    title         VARCHAR(255) NOT NULL,    -- Tên hiển thị
    file_path     VARCHAR(255) NOT NULL,    -- Path trong storage
    file_name     VARCHAR(255) NOT NULL,    -- Tên file gốc
    mime_type     VARCHAR(100),
    file_size     INT UNSIGNED,             -- Bytes
    issued_date   DATE,
    expired_date  DATE,                     -- Ngày hết hạn (cảnh báo sắp hết hạn)
    note          TEXT,
    uploaded_by   BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL,

    INDEX idx_emp_type (employee_id, type),
    INDEX idx_expired (expired_date)        -- Để query cảnh báo sắp hết hạn
);
```

### 3.5 Bảng `employee_salary_histories` *(MỚI)*

```sql
-- Lịch sử thay đổi lương — bất biến (immutable), chỉ INSERT không UPDATE/DELETE
CREATE TABLE employee_salary_histories (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id      BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    old_salary       DECIMAL(15,2) NOT NULL,
    new_salary       DECIMAL(15,2) NOT NULL,
    old_allowances   DECIMAL(15,2) DEFAULT 0,
    new_allowances   DECIMAL(15,2) DEFAULT 0,
    reason           ENUM('initial','annual_review','promotion','performance','market_adjust','other') DEFAULT 'other',
    note             TEXT,
    effective_date   DATE NOT NULL,         -- Ngày áp dụng
    approved_by      BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,   -- Chỉ created_at, không updated_at

    INDEX idx_emp_date (employee_id, effective_date)
);
```

### 3.6 Bảng `work_schedules` & `holidays` *(MỚI)*

```sql
-- Lịch làm việc — định nghĩa ca, giờ vào/ra chuẩn, ngưỡng đi muộn
CREATE TABLE work_schedules (
    id                      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name                    VARCHAR(255) NOT NULL,   -- Ca hành chính, Ca sáng...
    code                    VARCHAR(30) UNIQUE NOT NULL,
    check_in_time           TIME NOT NULL,           -- Giờ vào chuẩn: 08:30
    check_out_time          TIME NOT NULL,           -- Giờ ra chuẩn: 17:30
    late_threshold_minutes  TINYINT UNSIGNED DEFAULT 15,  -- Sau N phút là đi muộn
    work_days               JSON DEFAULT '[1,2,3,4,5]',   -- [1-7] = T2-CN
    is_default              TINYINT(1) DEFAULT 0,
    is_active               TINYINT(1) DEFAULT 1,
    description             TEXT,
    created_at              TIMESTAMP NULL,
    updated_at              TIMESTAMP NULL
);

-- Ngày nghỉ lễ, tết theo quy định nhà nước và công ty
CREATE TABLE holidays (
    id           BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name         VARCHAR(255) NOT NULL,     -- Tết Nguyên Đán, Lễ 30/4...
    date         DATE UNIQUE NOT NULL,
    is_recurring TINYINT(1) DEFAULT 0,      -- Lặp lại hàng năm
    type         ENUM('national','company') DEFAULT 'national',
    note         TEXT,
    created_at   TIMESTAMP NULL,
    updated_at   TIMESTAMP NULL,

    INDEX idx_date (date)
);
```

### 3.7 Bảng chấm công

```sql
CREATE TABLE attendance_logs (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id      BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    date             DATE NOT NULL,
    check_in         TIME,
    check_out        TIME,
    work_hours       DECIMAL(4,2),
    overtime_hours   DECIMAL(4,2) DEFAULT 0,
    status           ENUM('present','absent','late','half_day','holiday','remote','on_leave') DEFAULT 'present',
    leave_request_id BIGINT UNSIGNED REFERENCES leave_requests(id) ON DELETE SET NULL,  -- Khi status=on_leave (MỚI)
    check_in_ip      VARCHAR(45),           -- Tách IP check-in (đổi từ ip_address)
    check_out_ip     VARCHAR(45),           -- IP check-out (MỚI)
    is_manual        TINYINT(1) DEFAULT 0,  -- HR chỉnh sửa thủ công (MỚI)
    edited_by        BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,  -- (MỚI)
    note             TEXT,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,

    UNIQUE KEY uq_emp_date (employee_id, date),
    INDEX idx_date_status (date, status)
);
```

### 3.8 Bảng nghỉ phép

```sql
CREATE TABLE leave_types (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name              VARCHAR(100) NOT NULL,         -- Phép năm, Nghỉ ốm, Thai sản...
    code              VARCHAR(30) UNIQUE NOT NULL,   -- ANNUAL, SICK, MATERNITY... (MỚI)
    days_per_year     SMALLINT UNSIGNED DEFAULT 0,
    is_paid           TINYINT(1) DEFAULT 1,
    requires_approval TINYINT(1) DEFAULT 1,          -- Cần duyệt không (MỚI)
    min_notice_days   TINYINT UNSIGNED DEFAULT 1,    -- Báo trước tối thiểu N ngày (MỚI)
    allow_half_day    TINYINT(1) DEFAULT 1,          -- Cho phép nghỉ nửa ngày (MỚI)
    color             VARCHAR(7) DEFAULT '#3498DB',
    description       TEXT,
    is_active         TINYINT(1) DEFAULT 1,          -- (MỚI)
    sort_order        SMALLINT UNSIGNED DEFAULT 0,   -- (MỚI)
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL
);

CREATE TABLE leave_requests (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id     BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    leave_type_id   BIGINT UNSIGNED REFERENCES leave_types(id),
    start_date      DATE NOT NULL,
    end_date        DATE NOT NULL,
    total_days      DECIMAL(5,1) NOT NULL,
    half_day_type   ENUM('morning','afternoon'),     -- Nếu nghỉ nửa ngày (MỚI)
    reason          TEXT,
    status          ENUM('pending','approved','rejected','cancelled') DEFAULT 'pending',
    approved_by     BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    approved_at     TIMESTAMP NULL,
    reject_reason   TEXT,
    attachment      VARCHAR(500),                    -- Giấy tờ đính kèm, VD: giấy khám bệnh (MỚI)
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_emp_status (employee_id, status),
    INDEX idx_dates (start_date, end_date),
    INDEX idx_approved_by (approved_by)
);

-- Số dư phép theo năm
-- remaining = total_days + carried_over - used_days - pending_days (tính ở app layer, không phải GENERATED COLUMN)
CREATE TABLE leave_balances (
    id              BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id     BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    leave_type_id   BIGINT UNSIGNED REFERENCES leave_types(id) ON DELETE CASCADE,
    year            SMALLINT UNSIGNED NOT NULL,
    total_days      DECIMAL(5,1) DEFAULT 0,
    used_days       DECIMAL(5,1) DEFAULT 0,
    pending_days    DECIMAL(5,1) DEFAULT 0,          -- Đang chờ duyệt (MỚI)
    carried_over    DECIMAL(5,1) DEFAULT 0,          -- Kết dư từ năm trước (MỚI)
    -- remaining = total_days + carried_over - used_days - pending_days
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    UNIQUE KEY uq_emp_type_year (employee_id, leave_type_id, year),
    INDEX idx_year (year)
);
```

### 3.9 Bảng phụ cấp *(MỚI)*

```sql
-- Danh mục loại phụ cấp: ăn trưa, đi lại, điện thoại, nhà ở, chức vụ...
CREATE TABLE allowance_types (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    code        VARCHAR(30) UNIQUE NOT NULL,   -- LUNCH, TRAVEL, PHONE...
    is_taxable  TINYINT(1) DEFAULT 0,          -- Có tính thuế TNCN không
    is_active   TINYINT(1) DEFAULT 1,
    description TEXT,
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL
);

-- Phụ cấp gán cho từng nhân viên (có hiệu lực từ ngày / đến ngày)
CREATE TABLE employee_allowances (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id       BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    allowance_type_id BIGINT UNSIGNED REFERENCES allowance_types(id) ON DELETE CASCADE,
    amount            DECIMAL(15,2) NOT NULL,
    effective_from    DATE NOT NULL,
    effective_to      DATE,                    -- NULL = còn hiệu lực
    is_active         TINYINT(1) DEFAULT 1,
    note              TEXT,
    created_at        TIMESTAMP NULL,
    updated_at        TIMESTAMP NULL,

    INDEX idx_emp_active (employee_id, is_active)
);
```

### 3.10 Bảng lương

```sql
CREATE TABLE payrolls (
    id                  BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id         BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    month               TINYINT UNSIGNED NOT NULL,   -- 1–12
    year                SMALLINT UNSIGNED NOT NULL,

    -- Ngày công
    standard_work_days  DECIMAL(4,1) DEFAULT 26,    -- Ngày chuẩn tháng (thay thế work_days cũ)
    actual_work_days    DECIMAL(4,1) DEFAULT 0,     -- Thực tế đi làm
    leave_days          DECIMAL(4,1) DEFAULT 0,     -- Ngày nghỉ phép có lương (MỚI)
    unpaid_leave_days   DECIMAL(4,1) DEFAULT 0,     -- Ngày nghỉ không lương (MỚI)
    overtime_hours      DECIMAL(5,2) DEFAULT 0,

    -- Thu nhập (snapshot tại thời điểm tính lương)
    base_salary         DECIMAL(15,2) NOT NULL,     -- Snapshot lương CB
    actual_base         DECIMAL(15,2) NOT NULL,     -- Lương CB × (actual_days / standard_days)
    allowances          DECIMAL(15,2) DEFAULT 0,    -- Tổng phụ cấp kỳ này
    overtime_pay        DECIMAL(15,2) DEFAULT 0,
    bonus               DECIMAL(15,2) DEFAULT 0,
    other_income        DECIMAL(15,2) DEFAULT 0,    -- Thu nhập khác (MỚI)
    gross_salary        DECIMAL(15,2) NOT NULL,     -- Tổng thu nhập

    -- Khấu trừ phía người lao động (NLĐ)
    bhxh_employee       DECIMAL(15,2) DEFAULT 0,    -- 8% lương CB (đổi tên)
    bhyt_employee       DECIMAL(15,2) DEFAULT 0,    -- 1.5%
    bhtn_employee       DECIMAL(15,2) DEFAULT 0,    -- 1%
    pit                 DECIMAL(15,2) DEFAULT 0,    -- Thuế TNCN
    other_deductions    DECIMAL(15,2) DEFAULT 0,    -- Ứng lương, phạt... (đổi tên từ deductions)

    -- Đóng góp phía công ty (để báo cáo chi phí nhân sự)
    bhxh_employer       DECIMAL(15,2) DEFAULT 0,    -- 17.5% (MỚI)
    bhyt_employer       DECIMAL(15,2) DEFAULT 0,    -- 3% (MỚI)
    bhtn_employer       DECIMAL(15,2) DEFAULT 0,    -- 1% (MỚI)
    total_employer_cost DECIMAL(15,2) DEFAULT 0,    -- Tổng chi phí SD lao động (MỚI)

    net_salary          DECIMAL(15,2) NOT NULL,     -- Thực nhận
    status              ENUM('draft','confirmed','paid') DEFAULT 'draft',
    paid_at             TIMESTAMP NULL,
    payment_method      VARCHAR(50),                -- bank_transfer, cash (MỚI)
    generated_by        BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    confirmed_by        BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,  -- (MỚI)
    note                TEXT,
    created_at          TIMESTAMP NULL,
    updated_at          TIMESTAMP NULL,

    UNIQUE KEY uq_emp_month_year (employee_id, month, year),
    INDEX idx_month_year_status (month, year, status)
);

-- Chi tiết từng khoản phụ cấp trong phiếu lương (snapshot)
CREATE TABLE payroll_allowance_details (
    id                BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    payroll_id        BIGINT UNSIGNED REFERENCES payrolls(id) ON DELETE CASCADE,
    allowance_type_id BIGINT UNSIGNED REFERENCES allowance_types(id) ON DELETE CASCADE,
    name              VARCHAR(255) NOT NULL,    -- Snapshot tên tại thời điểm tính lương
    amount            DECIMAL(15,2) NOT NULL,
    is_taxable        TINYINT(1) DEFAULT 0,

    INDEX idx_payroll (payroll_id)
);
```

### 3.11 Bảng KPI

```sql
-- Template đánh giá KPI — HR có thể tạo nhiều mẫu theo phòng ban
CREATE TABLE kpi_templates (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name          VARCHAR(255) NOT NULL,     -- Mẫu đánh giá chung, Mẫu IT...
    department_id BIGINT UNSIGNED REFERENCES departments(id) ON DELETE SET NULL,  -- NULL = áp dụng tất cả
    is_default    TINYINT(1) DEFAULT 0,
    is_active     TINYINT(1) DEFAULT 1,
    description   TEXT,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL
);

-- Tiêu chí trong từng template (linh hoạt, không hardcode 4 tiêu chí cố định)
CREATE TABLE kpi_criteria (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kpi_template_id  BIGINT UNSIGNED REFERENCES kpi_templates(id) ON DELETE CASCADE,
    name             VARCHAR(255) NOT NULL,  -- Hoàn thành công việc
    weight           DECIMAL(5,2) NOT NULL,  -- Trọng số: 40.00 (tổng các tiêu chí phải = 100)
    description      TEXT,
    scoring_guide    TEXT,                   -- Hướng dẫn chấm điểm
    sort_order       SMALLINT UNSIGNED DEFAULT 0,

    INDEX idx_template (kpi_template_id)
);

-- Kết quả đánh giá theo kỳ
-- criteria_scores (JSON): {"criteria_id": {"name":"...", "weight":40, "self_score":85, "manager_score":80}}
CREATE TABLE kpi_reviews (
    id                    BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id           BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    kpi_template_id       BIGINT UNSIGNED REFERENCES kpi_templates(id) ON DELETE SET NULL,
    reviewer_id           BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    period                ENUM('monthly','quarterly','yearly') DEFAULT 'quarterly',
    period_value          VARCHAR(10) NOT NULL,   -- '2026-Q1', '2026-05', '2026'

    -- Điểm từng tiêu chí lưu JSON để linh hoạt với template
    criteria_scores       JSON,

    -- Tổng hợp điểm
    self_total_score      DECIMAL(5,2),           -- Nhân viên tự đánh giá (MỚI)
    manager_total_score   DECIMAL(5,2),           -- Manager đánh giá (MỚI)
    final_score           DECIMAL(5,2),           -- Điểm cuối cùng (thay thế total_score)
    grade                 ENUM('A','B','C','D'),

    -- Nhận xét
    self_review           TEXT,                   -- Nhân viên tự nhận xét
    manager_comment       TEXT,
    development_plan      TEXT,                   -- Kế hoạch phát triển (MỚI)

    -- Workflow
    status                ENUM('pending','self_reviewing','manager_reviewing','completed') DEFAULT 'pending',
    self_submitted_at     TIMESTAMP NULL,         -- (MỚI)
    completed_at          TIMESTAMP NULL,         -- (MỚI)
    created_at            TIMESTAMP NULL,
    updated_at            TIMESTAMP NULL,

    UNIQUE KEY uq_emp_period (employee_id, period_value),
    INDEX idx_reviewer_status (reviewer_id, status)
);
```

### 3.12 Bảng tuyển dụng

```sql
CREATE TABLE job_postings (
    id               BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    department_id    BIGINT UNSIGNED REFERENCES departments(id) ON DELETE SET NULL,
    title            VARCHAR(255) NOT NULL,
    code             VARCHAR(30) UNIQUE NOT NULL,   -- JOB-2026-001 (MỚI)
    description      LONGTEXT,
    requirements     TEXT,
    benefits         TEXT,                          -- (MỚI)
    employment_type  ENUM('full_time','part_time','contract','intern') DEFAULT 'full_time',  -- (MỚI)
    vacancies        SMALLINT UNSIGNED DEFAULT 1,
    salary_min       DECIMAL(15,2),                 -- (MỚI)
    salary_max       DECIMAL(15,2),                 -- (MỚI)
    salary_negotiable TINYINT(1) DEFAULT 1,         -- (MỚI)
    open_date        DATE,                          -- (MỚI)
    deadline         DATE,
    status           ENUM('draft','open','paused','closed') DEFAULT 'draft',  -- thêm 'paused'
    created_by       BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    created_at       TIMESTAMP NULL,
    updated_at       TIMESTAMP NULL,
    deleted_at       TIMESTAMP NULL,                -- Soft Delete (MỚI)

    INDEX idx_status_deadline (status, deadline)
);

CREATE TABLE candidates (
    id                     BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_posting_id         BIGINT UNSIGNED REFERENCES job_postings(id) ON DELETE CASCADE,
    full_name              VARCHAR(255) NOT NULL,
    email                  VARCHAR(255),
    phone                  VARCHAR(20),
    date_of_birth          DATE,                   -- (MỚI)
    current_position       VARCHAR(255),           -- Vị trí hiện tại (MỚI)
    current_company        VARCHAR(255),           -- Công ty hiện tại (MỚI)
    years_of_experience    SMALLINT UNSIGNED,      -- (MỚI)
    cv_path                VARCHAR(500),
    cv_filename            VARCHAR(255),           -- (MỚI)
    expected_salary        DECIMAL(15,2),          -- (MỚI)
    stage                  ENUM('applied','screening','interview','offer','hired','rejected') DEFAULT 'applied',
    rejection_reason       VARCHAR(255),           -- (MỚI)
    offer_salary           DECIMAL(15,2),
    expected_join_date     DATE,                   -- (MỚI)
    converted_employee_id  BIGINT UNSIGNED REFERENCES employees(id) ON DELETE SET NULL,  -- Khi hired (MỚI)
    note                   TEXT,
    assigned_to            BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,  -- HR phụ trách (MỚI)
    created_at             TIMESTAMP NULL,
    updated_at             TIMESTAMP NULL,

    INDEX idx_posting_stage (job_posting_id, stage)
);

-- Lịch phỏng vấn — tách riêng khỏi candidates (MỚI hoàn toàn)
CREATE TABLE interviews (
    id                 BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    candidate_id       BIGINT UNSIGNED REFERENCES candidates(id) ON DELETE CASCADE,
    round              TINYINT UNSIGNED DEFAULT 1,   -- Vòng 1, 2, 3...
    title              VARCHAR(255) NOT NULL,         -- Phỏng vấn vòng 1, Test kỹ thuật
    type               ENUM('phone','video','in_person','test') DEFAULT 'in_person',
    scheduled_at       DATETIME NOT NULL,
    duration_minutes   SMALLINT UNSIGNED DEFAULT 60,
    location           VARCHAR(255),                 -- Phòng họp / link Meet
    meeting_url        VARCHAR(500),
    result             ENUM('pending','passed','failed','no_show','rescheduled') DEFAULT 'pending',
    feedback           TEXT,
    score              DECIMAL(5,2),
    interviewer_id     BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    created_at         TIMESTAMP NULL,
    updated_at         TIMESTAMP NULL,

    INDEX idx_candidate_round (candidate_id, round)
);

CREATE TABLE onboarding_tasks (
    id            BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    employee_id   BIGINT UNSIGNED REFERENCES employees(id) ON DELETE CASCADE,
    title         VARCHAR(255) NOT NULL,
    description   TEXT,
    category      ENUM('it','hr','manager','finance','general') DEFAULT 'general',  -- (MỚI)
    assigned_to   BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    due_date      DATE,
    is_required   TINYINT(1) DEFAULT 1,     -- (MỚI)
    sort_order    SMALLINT UNSIGNED DEFAULT 0,  -- (MỚI)
    is_completed  TINYINT(1) DEFAULT 0,
    completed_at  TIMESTAMP NULL,
    completed_by  BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,  -- (MỚI)
    note          TEXT,
    created_at    TIMESTAMP NULL,
    updated_at    TIMESTAMP NULL,

    INDEX idx_emp_completed (employee_id, is_completed),
    INDEX idx_assigned (assigned_to)
);
```

### 3.13 Bảng audit log & notifications & system_settings

```sql
-- Audit log — bất biến (append-only), không có updated_at
CREATE TABLE audit_logs (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     BIGINT UNSIGNED REFERENCES users(id) ON DELETE SET NULL,
    user_name   VARCHAR(255),           -- Snapshot tên user lúc thao tác (MỚI)
    user_role   VARCHAR(30),            -- Snapshot role (MỚI)
    action      VARCHAR(50) NOT NULL,   -- created, updated, deleted, login, logout, approved...
    model_type  VARCHAR(100),           -- App\Models\Employee
    model_id    BIGINT UNSIGNED,
    old_values  JSON,
    new_values  JSON,
    description VARCHAR(255),          -- Mô tả ngắn dễ đọc (MỚI)
    ip_address  VARCHAR(45),
    user_agent  TEXT,
    url         VARCHAR(500),          -- Request URL (MỚI)
    method      VARCHAR(10),           -- GET, POST, PUT... (MỚI)
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,   -- Chỉ created_at

    INDEX idx_model (model_type, model_id),
    INDEX idx_user_action (user_id, action),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at)
);

-- Laravel database notifications
CREATE TABLE notifications (
    id              CHAR(36) PRIMARY KEY,   -- UUID
    type            VARCHAR(255) NOT NULL,  -- App\Notifications\LeaveApproved
    notifiable_type VARCHAR(255) NOT NULL,
    notifiable_id   BIGINT UNSIGNED NOT NULL,
    data            TEXT NOT NULL,          -- JSON payload
    read_at         TIMESTAMP NULL,
    created_at      TIMESTAMP NULL,
    updated_at      TIMESTAMP NULL,

    INDEX idx_notifiable_read (notifiable_type, notifiable_id, read_at)
);

-- Cài đặt hệ thống — key/value store cho cấu hình toàn cục (super_admin)
CREATE TABLE system_settings (
    id          BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `group`     VARCHAR(50) DEFAULT 'general',  -- general, payroll, attendance...
    `key`       VARCHAR(100) UNIQUE NOT NULL,
    value       TEXT,
    type        VARCHAR(20) DEFAULT 'string',   -- string, integer, boolean, json
    label       VARCHAR(255),                   -- Nhãn hiển thị trên UI
    description TEXT,
    is_public   TINYINT(1) DEFAULT 0,           -- Có expose ra frontend không
    created_at  TIMESTAMP NULL,
    updated_at  TIMESTAMP NULL,

    INDEX idx_group (`group`)
);
```

### 3.14 Tổng Hợp Quan Hệ Bảng (ERD Summary)

```
users ──────────────── employees (user_id)
                         │
         ┌───────────────┼────────────────────┐
         │               │                    │
    departments       positions          work_schedules
         │               │
    employee_documents    employee_allowances ── allowance_types
    employee_salary_histories
         │
    attendance_logs ── leave_requests ── leave_types
                                       └── leave_balances
         │
    payrolls ── payroll_allowance_details ── allowance_types
         │
    kpi_reviews ── kpi_templates ── kpi_criteria
         │
    job_postings ── candidates ── interviews
                              └── onboarding_tasks
         │
    audit_logs
    notifications
    system_settings
```

---

## 4. Chi Tiết Các Mô-đun

### 4.1 🔐 Xác Thực & Phân Quyền

#### User Stories
- `[AUTH-01]` HR Manager tạo tài khoản cho nhân viên mới, gửi email mật khẩu tạm
- `[AUTH-02]` Employee đăng nhập, buộc đổi mật khẩu lần đầu (`must_change_password = true`)
- `[AUTH-03]` Admin xem danh sách tài khoản, khoá/mở khoá
- `[AUTH-04]` Hệ thống khoá tự động sau 5 lần đăng nhập sai (Rate Limiter 15 phút)

#### Implementation

```php
// app/Http/Controllers/Auth/LoginController.php

protected function attemptLogin(Request $request): bool
{
    $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

    if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
        throw ValidationException::withMessages([
            'email' => 'Tài khoản bị khoá 15 phút do đăng nhập sai nhiều lần.',
        ]);
    }

    if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
        RateLimiter::clear($throttleKey);
        auth()->user()->update([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ]);
        return true;
    }

    RateLimiter::hit($throttleKey, 900); // 15 phút
    return false;
}
```

---

### 4.2 👤 Quản Lý Nhân Viên

#### Tính Năng
- CRUD nhân viên với lịch sử thay đổi (Model Observer)
- Quản lý tài liệu đính kèm (`employee_documents`): hợp đồng, CCCD, bằng cấp
- Lịch sử lương bất biến (`employee_salary_histories`)
- Tìm kiếm, lọc theo phòng ban / trạng thái / ngày vào
- Import hàng loạt qua Excel (Maatwebsite)
- Export danh sách ra Excel / PDF
- Sơ đồ tổ chức dạng cây (Alpine.js)
- Tự động sinh mã nhân viên: `NV001`, `NV002`...

#### Controller

```php
// app/Http/Controllers/EmployeeController.php

public function index(Request $request)
{
    $employees = Employee::with(['department', 'position', 'manager'])
        ->when($request->department_id, fn($q, $v) => $q->where('department_id', $v))
        ->when($request->status, fn($q, $v) => $q->where('status', $v))
        ->when($request->contract_type, fn($q, $v) => $q->where('contract_type', $v))
        ->when($request->search, fn($q, $v) =>
            $q->where('full_name', 'like', "%{$v}%")
              ->orWhere('code', 'like', "%{$v}%")
              ->orWhere('company_email', 'like', "%{$v}%")
        )
        ->orderBy('code')
        ->paginate(20)
        ->withQueryString();

    $departments = Department::orderBy('name')->get();

    return view('employees.index', compact('employees', 'departments'));
}

public function store(StoreEmployeeRequest $request)
{
    $data = $request->validated();

    // Mã hoá dữ liệu nhạy cảm
    $data['id_card']       = encrypt($data['id_card'] ?? '');
    $data['bank_account']  = encrypt($data['bank_account'] ?? '');
    $data['tax_code']      = encrypt($data['tax_code'] ?? '');

    // Upload avatar
    if ($request->hasFile('avatar')) {
        $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
    }

    // Tự động sinh mã nhân viên
    $data['code'] = $this->generateCode();

    $employee = Employee::create($data);

    // Ghi lịch sử lương ban đầu (immutable)
    EmployeeSalaryHistory::create([
        'employee_id'    => $employee->id,
        'old_salary'     => 0,
        'new_salary'     => $employee->base_salary,
        'reason'         => 'initial',
        'effective_date' => $employee->join_date,
        'approved_by'    => auth()->id(),
    ]);

    // Tạo tài khoản user nếu chọn
    if ($request->create_account) {
        $user = User::create([
            'name'                 => $employee->full_name,
            'email'                => $employee->company_email,
            'password'             => bcrypt(Str::random(12)),
            'role'                 => 'employee',
            'must_change_password' => true,
        ]);
        $employee->update(['user_id' => $user->id]);
        // Gửi mail với mật khẩu tạm
    }

    return redirect()->route('employees.show', $employee)->with('success', 'Tạo nhân viên thành công!');
}
```

#### Form Request Validation

```php
// app/Http/Requests/StoreEmployeeRequest.php

public function rules(): array
{
    return [
        'full_name'      => 'required|string|max:255',
        'date_of_birth'  => 'required|date|before:-18 years',
        'gender'         => 'required|in:male,female,other',
        'id_card'        => 'nullable|string|max:20',
        'phone'          => 'required|string|max:20|unique:employees,phone',
        'company_email'  => 'required|email|unique:employees,company_email',
        'department_id'  => 'required|exists:departments,id',
        'position_id'    => 'required|exists:positions,id',
        'join_date'      => 'required|date',
        'contract_type'  => 'required|in:full_time,part_time,probation,contract,intern',
        'base_salary'    => 'required|numeric|min:0',
        'dependants'     => 'nullable|integer|min:0|max:20',
        'avatar'         => 'nullable|image|max:2048',
    ];
}

public function messages(): array
{
    return [
        'full_name.required'     => 'Họ tên không được để trống.',
        'company_email.unique'   => 'Email công ty đã được sử dụng.',
        'date_of_birth.before'   => 'Nhân viên phải đủ 18 tuổi.',
    ];
}
```

---

### 4.3 🕐 Chấm Công & Nghỉ Phép

#### Quy Trình Check-in / Check-out

Giờ vào/ra chuẩn được lấy từ `work_schedules` của nhân viên (không hardcode 8:30). Ngưỡng đi muộn cũng theo `late_threshold_minutes` của ca.

```
Employee nhấn Check-in
    → Lấy work_schedule của employee
    → So sánh giờ hiện tại với check_in_time + late_threshold_minutes
    → status = 'late' nếu quá ngưỡng, 'present' nếu đúng giờ
    → Lưu attendance_logs (check_in_ip = IP hiện tại)

Employee nhấn Check-out
    → Tính work_hours = (check_out - check_in) / 60
    → Tính overtime_hours = max(0, work_hours - 8)
    → Lưu check_out, work_hours, overtime_hours, check_out_ip
```

```php
// app/Http/Controllers/AttendanceController.php

public function checkIn(Request $request)
{
    $employee = auth()->user()->employee;

    if (!$employee) {
        return back()->withErrors(['Tài khoản chưa liên kết nhân viên.']);
    }

    $today = Carbon::today();
    $log = AttendanceLog::where('employee_id', $employee->id)
                        ->whereDate('date', $today)->first();

    if ($log?->check_in) {
        return back()->withErrors(['Bạn đã check-in hôm nay lúc ' . $log->check_in . '.']);
    }

    // Lấy ca làm việc (mặc định nếu không có)
    $schedule = $employee->workSchedule
                ?? WorkSchedule::where('is_default', true)->first();

    $checkInTime    = now();
    $standardTime   = Carbon::today()->setTimeFromTimeString($schedule?->check_in_time ?? '08:30');
    $lateThreshold  = $schedule?->late_threshold_minutes ?? 15;
    $lateMinutes    = $standardTime->addMinutes($lateThreshold)->diffInMinutes($checkInTime, false);
    $status         = $lateMinutes > 0 ? 'late' : 'present';

    AttendanceLog::updateOrCreate(
        ['employee_id' => $employee->id, 'date' => $today],
        [
            'check_in'    => $checkInTime->toTimeString(),
            'status'      => $status,
            'check_in_ip' => $request->ip(),
        ]
    );

    $message = $status === 'late'
        ? 'Check-in lúc ' . $checkInTime->format('H:i') . ' (Đi muộn ' . $lateMinutes . ' phút)'
        : 'Check-in thành công lúc ' . $checkInTime->format('H:i');

    return back()->with('success', $message);
}

public function checkOut(Request $request)
{
    $employee = auth()->user()->employee;
    $today    = Carbon::today();

    $log = AttendanceLog::where('employee_id', $employee->id)
                        ->whereDate('date', $today)->firstOrFail();

    if (!$log->check_in) {
        return back()->withErrors(['Bạn chưa check-in hôm nay.']);
    }

    if ($log->check_out) {
        return back()->withErrors(['Bạn đã check-out rồi.']);
    }

    $checkOut  = now();
    $checkIn   = Carbon::parse($today->format('Y-m-d') . ' ' . $log->check_in);
    $workHours = $checkIn->diffInMinutes($checkOut) / 60;
    $otHours   = max(0, $workHours - 8);

    $log->update([
        'check_out'      => $checkOut->toTimeString(),
        'work_hours'     => round($workHours, 2),
        'overtime_hours' => round($otHours, 2),
        'check_out_ip'   => $request->ip(),
    ]);

    return back()->with('success', 'Check-out thành công. Tổng: ' . round($workHours, 1) . 'h');
}
```

#### Quy Trình Duyệt Nghỉ Phép

```
Employee nộp đơn (pending)
    → [email Manager]
    → Manager duyệt (approved) hoặc từ chối (rejected)
        ↓ approved
    [email Employee + HR]
        ↓
    DB::transaction:
        leave_requests.status = 'approved'
        leave_balances.used_days += total_days   (trừ ngày phép)
        leave_balances.pending_days -= total_days (bỏ trạng thái chờ)
```

```php
// app/Http/Controllers/LeaveController.php

public function approve(int $id)
{
    $this->authorize('approve', LeaveRequest::class);

    $leave = LeaveRequest::with('employee', 'leaveType')->findOrFail($id);

    abort_if($leave->status !== 'pending', 422, 'Đơn này đã được xử lý.');

    // Kiểm tra số dư phép (remaining = total + carried_over - used - pending)
    $balance = LeaveBalance::where('employee_id', $leave->employee_id)
                           ->where('leave_type_id', $leave->leave_type_id)
                           ->where('year', now()->year)->first();

    $remaining = $balance
        ? ($balance->total_days + $balance->carried_over - $balance->used_days - $balance->pending_days)
        : 0;

    if ($remaining < $leave->total_days) {
        return back()->withErrors(['Nhân viên không đủ số ngày phép (còn ' . $remaining . ' ngày).']);
    }

    DB::transaction(function () use ($leave, $balance) {
        $leave->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        if ($balance) {
            $balance->increment('used_days', $leave->total_days);
            $balance->decrement('pending_days', $leave->total_days);
        }
    });

    Mail::to($leave->employee->company_email)->queue(new LeaveApprovedMail($leave));

    return back()->with('success', 'Đã duyệt đơn nghỉ phép.');
}
```

---

### 4.4 💰 Bảng Lương

#### Cấu Trúc Tính Lương

```
Lương CB theo ngày = base_salary / standard_work_days (26)

actual_base   = (base_salary / 26) × actual_work_days

Gross salary  = actual_base
             + allowances (tổng phụ cấp từ employee_allowances)
             + overtime_pay (giờ OT × đơn giá × 1.5)
             + bonus
             + other_income

Khấu trừ NLĐ:
  - BHXH  = base_salary × 8%
  - BHYT  = base_salary × 1.5%
  - BHTN  = base_salary × 1%
  - Thuế TNCN (biểu lũy tiến 7 bậc, giảm trừ bản thân 11tr + 4.4tr/người phụ thuộc)

Đóng góp Công ty (báo cáo chi phí):
  - BHXH employer = base_salary × 17.5%
  - BHYT employer = base_salary × 3%
  - BHTN employer = base_salary × 1%
  - total_employer_cost = gross_salary + bhxh_employer + bhyt_employer + bhtn_employer

Net salary = gross_salary - bhxh_employee - bhyt_employee - bhtn_employee - pit - other_deductions
```

```php
// app/Services/PayrollService.php

public function generateMonthly(int $month, int $year): int
{
    $employees = Employee::where('status', 'active')->get();
    $generated = 0;

    foreach ($employees as $employee) {
        $actualWorkDays = $this->countActualWorkDays($employee->id, $month, $year);
        $leaveDays      = $this->countPaidLeaveDays($employee->id, $month, $year);
        $unpaidDays     = $this->countUnpaidLeaveDays($employee->id, $month, $year);
        $otHours        = $this->getOvertimeHours($employee->id, $month, $year);
        $standardDays   = 26;

        $actualBase  = ($employee->base_salary / $standardDays) * $actualWorkDays;
        $dailyRate   = $employee->base_salary / $standardDays;
        $otPay       = $otHours * ($dailyRate / 8) * 1.5;

        // Tổng phụ cấp từ employee_allowances (đang active trong tháng)
        $allowances  = $this->getActiveAllowances($employee->id, $month, $year);
        $grossSalary = $actualBase + $allowances->sum('amount') + $otPay;

        $bhxhEmp  = $employee->base_salary * 0.08;
        $bhytEmp  = $employee->base_salary * 0.015;
        $bhtnEmp  = $employee->base_salary * 0.01;
        $taxable  = $grossSalary - $bhxhEmp - $bhytEmp - $bhtnEmp;
        $pit      = $this->calcPersonalIncomeTax($taxable, $employee->dependants);

        $bhxhEmployer = $employee->base_salary * 0.175;
        $bhytEmployer = $employee->base_salary * 0.03;
        $bhtnEmployer = $employee->base_salary * 0.01;

        $payroll = Payroll::updateOrCreate(
            ['employee_id' => $employee->id, 'month' => $month, 'year' => $year],
            [
                'standard_work_days' => $standardDays,
                'actual_work_days'   => $actualWorkDays,
                'leave_days'         => $leaveDays,
                'unpaid_leave_days'  => $unpaidDays,
                'overtime_hours'     => $otHours,
                'base_salary'        => $employee->base_salary,
                'actual_base'        => $actualBase,
                'allowances'         => $allowances->sum('amount'),
                'overtime_pay'       => $otPay,
                'gross_salary'       => $grossSalary,
                'bhxh_employee'      => $bhxhEmp,
                'bhyt_employee'      => $bhytEmp,
                'bhtn_employee'      => $bhtnEmp,
                'pit'                => $pit,
                'bhxh_employer'      => $bhxhEmployer,
                'bhyt_employer'      => $bhytEmployer,
                'bhtn_employer'      => $bhtnEmployer,
                'total_employer_cost'=> $grossSalary + $bhxhEmployer + $bhytEmployer + $bhtnEmployer,
                'net_salary'         => $grossSalary - $bhxhEmp - $bhytEmp - $bhtnEmp - $pit,
                'status'             => 'draft',
                'generated_by'       => auth()->id(),
            ]
        );

        // Lưu chi tiết từng khoản phụ cấp (snapshot)
        $payroll->allowanceDetails()->delete();
        foreach ($allowances as $allowance) {
            $payroll->allowanceDetails()->create([
                'allowance_type_id' => $allowance->allowance_type_id,
                'name'              => $allowance->type->name,
                'amount'            => $allowance->amount,
                'is_taxable'        => $allowance->type->is_taxable,
            ]);
        }

        $generated++;
    }

    return $generated;
}

private function calcPersonalIncomeTax(float $income, int $dependants = 0): float
{
    // Giảm trừ gia cảnh: bản thân 11tr + 4.4tr/người phụ thuộc
    $deduction = 11_000_000 + ($dependants * 4_400_000);
    $taxable   = max(0, $income - $deduction);

    // Biểu thuế lũy tiến 7 bậc (Luật thuế TNCN VN)
    $brackets = [
        [5_000_000,   0.05],
        [5_000_000,   0.10],
        [8_000_000,   0.15],
        [14_000_000,  0.20],
        [20_000_000,  0.25],
        [28_000_000,  0.30],
        [PHP_INT_MAX, 0.35],
    ];

    $tax = 0.0;
    foreach ($brackets as [$limit, $rate]) {
        $portion  = min($taxable, $limit);
        $tax     += $portion * $rate;
        $taxable -= $portion;
        if ($taxable <= 0) break;
    }

    return round($tax);
}
```

#### Workflow Bảng Lương

```
[HR] Generate (ngày 25) → status: draft
    ↓ Kiểm tra, chỉnh sửa nếu cần
[HR/Admin] Confirm → status: confirmed
    ↓
[Admin] Đánh dấu Paid + payment_method → status: paid + paid_at = now()
    ↓
[HR] Gửi phiếu lương PDF qua email (queue job)
```

---

### 4.5 📊 Đánh Giá KPI

#### Kiến Trúc Template-based

KPI không còn hardcode 4 tiêu chí cố định. HR tạo `kpi_templates` với các `kpi_criteria` linh hoạt theo phòng ban. Điểm được lưu dưới dạng JSON trong `criteria_scores`.

#### Tiêu Chí Mặc Định (Template chung)

| Tiêu chí | Trọng số | Thang điểm |
|---|---|---|
| Hoàn thành công việc | 40% | 0 – 100 |
| Thái độ & Kỷ luật | 20% | 0 – 100 |
| Sáng kiến & Cải tiến | 20% | 0 – 100 |
| Teamwork | 20% | 0 – 100 |

#### Xếp Loại

| Điểm tổng | Xếp loại | Ý nghĩa |
|---|---|---|
| 90 – 100 | A — Xuất sắc | Tăng lương / thưởng |
| 75 – 89 | B — Tốt | Đạt KPI |
| 60 – 74 | C — Đạt | Cần cải thiện |
| < 60 | D — Yếu | PIP (kế hoạch cải thiện) |

#### Workflow Đánh Giá KPI

```
[HR] Tạo kpi_review cho nhân viên → status: pending
    ↓
[NV] Tự đánh giá từng tiêu chí + self_review → status: self_reviewing → self_submitted_at = now()
    ↓ sau khi submit
status: manager_reviewing
    ↓
[Manager] Chấm điểm từng tiêu chí + manager_comment + development_plan
    → final_score = weighted average từ criteria_scores
    → grade = A/B/C/D theo final_score
    → status: completed + completed_at = now()
```

```php
// app/Models/KpiReview.php

// criteria_scores JSON format:
// {
//   "1": {"name": "Hoàn thành công việc", "weight": 40, "self_score": 85, "manager_score": 80},
//   "2": {"name": "Thái độ", "weight": 20, "self_score": 90, "manager_score": 85},
//   ...
// }

public function calculateFinalScore(): float
{
    $scores = $this->criteria_scores ?? [];
    $total  = 0;

    foreach ($scores as $criteria) {
        $score  = $criteria['manager_score'] ?? $criteria['self_score'] ?? 0;
        $total += ($score * $criteria['weight']) / 100;
    }

    return round($total, 2);
}

protected static function booted(): void
{
    static::saving(function (KpiReview $review) {
        if ($review->criteria_scores && $review->status === 'completed') {
            $final = $review->calculateFinalScore();
            $review->final_score = $final;
            $review->grade = match(true) {
                $final >= 90 => 'A',
                $final >= 75 => 'B',
                $final >= 60 => 'C',
                default      => 'D',
            };
        }
    });
}
```

---

### 4.6 🎯 Tuyển Dụng & Onboarding

#### Pipeline Ứng Viên (Kanban)

```
applied → screening → interview → offer → hired
                                        ↓ rejected
```

#### Lịch Phỏng Vấn (bảng `interviews`)

Mỗi ứng viên có thể có nhiều vòng phỏng vấn, mỗi vòng có lịch riêng:

```php
// Tạo lịch phỏng vấn
Interview::create([
    'candidate_id'     => $candidate->id,
    'round'            => 1,
    'title'            => 'Phỏng vấn HR vòng 1',
    'type'             => 'in_person',
    'scheduled_at'     => '2026-06-01 09:00:00',
    'duration_minutes' => 60,
    'location'         => 'Phòng họp A',
    'interviewer_id'   => auth()->id(),
]);
```

#### Chuyển Ứng Viên Thành Nhân Viên

```php
// app/Http/Controllers/CandidateController.php

public function hire(int $id)
{
    $candidate = Candidate::with('jobPosting.department')->findOrFail($id);

    $employee = DB::transaction(function () use ($candidate) {
        $employee = Employee::create([
            'full_name'     => $candidate->full_name,
            'company_email' => $candidate->email,
            'phone'         => $candidate->phone,
            'department_id' => $candidate->jobPosting->department_id,
            'base_salary'   => $candidate->offer_salary,
            'join_date'     => $candidate->expected_join_date ?? now()->toDateString(),
            'contract_type' => 'probation',
            'code'          => $this->generateCode(),
            'status'        => 'probation',
        ]);

        // Onboarding checklist theo category
        $tasks = [
            ['title' => 'Cấp tài khoản email công ty',      'category' => 'it'],
            ['title' => 'Cấp máy tính / thiết bị làm việc', 'category' => 'it'],
            ['title' => 'Đào tạo nội quy công ty',           'category' => 'hr'],
            ['title' => 'Giới thiệu team và quy trình',      'category' => 'manager'],
            ['title' => 'Ký hợp đồng lao động',              'category' => 'hr'],
            ['title' => 'Đăng ký BHXH',                      'category' => 'hr'],
            ['title' => 'Mở tài khoản ngân hàng lương',      'category' => 'finance'],
        ];

        foreach ($tasks as $task) {
            OnboardingTask::create([
                'employee_id' => $employee->id,
                'title'       => $task['title'],
                'category'    => $task['category'],
                'due_date'    => now()->addDays(7),
            ]);
        }

        // Liên kết ứng viên với nhân viên mới
        $candidate->update([
            'stage'                 => 'hired',
            'converted_employee_id' => $employee->id,
        ]);

        return $employee;
    });

    return redirect()->route('employees.show', $employee)
                     ->with('success', 'Đã chuyển ứng viên thành nhân viên!');
}
```

---

## 5. Blade Template Structure

### 5.1 Layout Chính

```blade
{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRMS') - Quản Lý Nhân Sự</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans" x-data>
    @include('layouts.sidebar')

    <div class="ml-64 min-h-screen">
        {{-- Top bar --}}
        <header class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-800">@yield('page-title')</h1>
            <div class="flex items-center gap-4">
                {{-- Notification bell --}}
                @include('components.notifications')
                {{-- User menu --}}
                @include('components.user-menu')
            </div>
        </header>

        <main class="p-6">
            @include('components.flash-message')
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
```

### 5.2 Danh Sách Views

| File | Mô tả |
|---|---|
| `layouts/app.blade.php` | Layout chính với sidebar cố định |
| `layouts/sidebar.blade.php` | Menu điều hướng, ẩn/hiện theo role |
| `layouts/auth.blade.php` | Layout trang đăng nhập / quên mật khẩu |
| `components/flash-message.blade.php` | Thông báo success / error |
| `components/stat-card.blade.php` | Card thống kê dashboard |
| `dashboard/index.blade.php` | Tổng quan: số nhân viên, công hôm nay, đơn chờ |
| `employees/index.blade.php` | Bảng danh sách + filter + phân trang |
| `employees/create.blade.php` | Form tạo mới nhiều bước (tab) |
| `employees/show.blade.php` | Hồ sơ chi tiết, documents, lịch sử lương |
| `employees/edit.blade.php` | Chỉnh sửa hồ sơ |
| `attendance/index.blade.php` | Bảng công tháng + nút check-in/out |
| `attendance/summary.blade.php` | Báo cáo tổng hợp công |
| `leave/index.blade.php` | Đơn nghỉ của nhân viên hiện tại |
| `leave/pending.blade.php` | Đơn chờ duyệt (Manager view) |
| `leave/create.blade.php` | Form nộp đơn xin nghỉ |
| `payroll/index.blade.php` | Bảng lương tháng, nút generate |
| `payroll/show.blade.php` | Chi tiết bảng lương từng nhân viên (bao gồm allowance details) |
| `payroll/slip.blade.php` | Phiếu lương (xuất PDF) |
| `kpi/index.blade.php` | Danh sách review kỳ |
| `kpi/review.blade.php` | Form đánh giá KPI (self/manager) |
| `recruitment/index.blade.php` | Danh sách tin tuyển dụng |
| `recruitment/board.blade.php` | Kanban board ứng viên (Alpine.js) |
| `recruitment/interviews.blade.php` | Lịch phỏng vấn |

### 5.3 Ví Dụ — Nút Check-in/out (Alpine.js)

```blade
{{-- resources/views/attendance/index.blade.php --}}

<div x-data="{ loading: false }">
    @if(!$todayLog?->check_in)
        <form method="POST" action="{{ route('attendance.check-in') }}"
              @submit="loading = true">
            @csrf
            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold"
                    :disabled="loading">
                <span x-show="!loading">Check-in</span>
                <span x-show="loading">Đang xử lý...</span>
            </button>
        </form>
    @elseif(!$todayLog?->check_out)
        <div class="text-sm text-gray-600 mb-2">
            Check-in lúc: <strong>{{ $todayLog->check_in }}</strong>
        </div>
        <form method="POST" action="{{ route('attendance.check-out') }}"
              @submit="loading = true">
            @csrf
            <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white px-6 py-3 rounded-lg font-semibold"
                    :disabled="loading">
                <span x-show="!loading">Check-out</span>
                <span x-show="loading">Đang xử lý...</span>
            </button>
        </form>
    @else
        <div class="bg-gray-100 p-4 rounded-lg text-center">
            <p class="text-green-600 font-semibold">Đã hoàn thành ca làm việc hôm nay</p>
            <p class="text-sm text-gray-500 mt-1">
                {{ $todayLog->check_in }} → {{ $todayLog->check_out }}
                ({{ $todayLog->work_hours }}h)
            </p>
        </div>
    @endif
</div>
```

---

## 6. Yêu Cầu Phi Chức Năng

| Tiêu chí | Yêu cầu | Cách triển khai |
|---|---|---|
| Bảo mật | HTTPS, CSRF, XSS Protection | Laravel built-in + HTTPS force |
| Mã hóa dữ liệu | Mã hóa CCCD, tài khoản NH, mã thuế | `Crypt::encryptString()` / `decryptString()` qua Mutators |
| Hiệu năng | Trang tải < 2s, query < 500ms | Eager loading, Redis cache |
| Audit Log | Ghi mọi thao tác CRUD nhạy cảm + snapshot user_name/role | Model Observer → `audit_logs` |
| Backup | Backup DB hàng ngày lúc 2:00 AM | `spatie/laravel-backup` |
| Responsive | Hỗ trợ mobile ≥ 768px | Tailwind CSS responsive |
| Export | Excel + PDF | Laravel Excel + DomPDF |
| Email / Queue | Thông báo async, gửi phiếu lương | Laravel Queue + Mail (Redis driver) |
| Uptime | 99.5% | Docker + queue/scheduler containers |
| Notifications | In-app (database channel) | Laravel `notifications` table |
| Settings | Cấu hình toàn cục không cần redeploy | `system_settings` table |

---

## 7. Cấu Hình & Packages

### 7.1 File `.env` Quan Trọng

```env
APP_NAME="Hệ Thống HRMS"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false
APP_URL=https://hrms.yourdomain.vn

DB_CONNECTION=mysql
DB_HOST=db                  # Tên service trong docker-compose
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@yourdomain.vn
MAIL_PASSWORD=
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@yourdomain.vn
MAIL_FROM_NAME="HRMS System"

QUEUE_CONNECTION=redis      # Dùng Redis (nhanh hơn database)
CACHE_DRIVER=redis
SESSION_DRIVER=database
SESSION_LIFETIME=120

REDIS_HOST=redis            # Tên service trong docker-compose
REDIS_PORT=6379

FILESYSTEM_DISK=local
```

### 7.2 Composer Packages

```bash
# Framework & Auth
composer require laravel/breeze
php artisan breeze:install blade

# Phân quyền
composer require spatie/laravel-permission

# Export Excel / PDF
composer require maatwebsite/excel
composer require barryvdh/laravel-dompdf

# Backup & Activity Log
composer require spatie/laravel-backup
composer require spatie/laravel-activitylog

# Dev Tools (không dùng trên production)
composer require --dev barryvdh/laravel-debugbar
composer require --dev laravel/telescope
```

### 7.3 NPM Packages

```bash
npm install alpinejs
npm install @alpinejs/mask
npm install chart.js          # Biểu đồ dashboard
npm install flatpickr          # Date picker
npm install tom-select         # Dropdown tìm kiếm
```

### 7.4 Scheduled Tasks

```php
// routes/console.php hoặc app/Console/Kernel.php (Laravel 11 dùng routes/console.php)

Schedule::command('backup:run')->dailyAt('02:00');

// Tính lương tháng (ngày 25 hàng tháng lúc 8:00)
Schedule::command('payroll:generate')->monthlyOn(25, '08:00');

// Nhắc nhở chưa check-in (9:00 sáng các ngày thường)
Schedule::command('attendance:remind')->weekdays()->at('09:00');

// Reset số dư phép đầu năm + kết chuyển carried_over
Schedule::command('leave:reset-balance')->yearlyOn(1, 1, '00:00');

// Cảnh báo tài liệu nhân viên sắp hết hạn (hàng tuần)
Schedule::command('documents:expiry-alert')->weekly()->mondays()->at('08:00');
```

---

## 8. Roadmap Phát Triển

| Giai đoạn | Thời gian | Nội dung | Deliverable |
|---|---|---|---|
| **Phase 1 — Core** | Tháng 1–2 | Auth, Phân quyền, CRUD Nhân viên, Dashboard, Docker setup | Staging deploy + seed data |
| **Phase 2 — HR Ops** | Tháng 3–4 | Chấm công (work_schedules, holidays), Nghỉ phép, Email thông báo | Luồng duyệt phép hoàn chỉnh |
| **Phase 3 — Finance** | Tháng 5–6 | Bảng lương (employer cost, allowance details), Phiếu lương PDF | Tính lương tháng đầu tiên |
| **Phase 4 — Growth** | Tháng 6–7 | KPI (template-based), Tuyển dụng (interviews), Onboarding | Full flow tuyển dụng→onboard |
| **Phase 5 — Polish** | Tháng 8 | Báo cáo, System Settings, Tối ưu hiệu năng, Mobile UX | Production release |

### Definition of Done ✅

- [ ] Unit test coverage ≥ 70% cho Service layer
- [ ] Mọi form có validation bằng `FormRequest`
- [ ] Dữ liệu nhạy cảm (CCCD, tài khoản NH, mã thuế) được `Crypt::encryptString()` qua mutators
- [ ] Audit log ghi nhận mọi thao tác CRUD (kèm snapshot `user_name`, `user_role`)
- [ ] Responsive hoạt động tốt trên mobile ≥ 768px
- [ ] Seeder dữ liệu demo đầy đủ (5 phòng ban, 20 nhân viên mẫu, work_schedules, leave_types)
- [ ] README.md hướng dẫn cài đặt Docker từng bước
- [ ] Tất cả queue jobs có retry và failed_jobs handling
- [ ] Rate limiting cho login và check-in/out API
- [ ] `system_settings` seed sẵn các cài đặt mặc định (payroll, attendance thresholds)
- [ ] `kpi_templates` seed mẫu đánh giá chung + mẫu theo phòng ban IT/Sales

---

*© 2026 — HRMS Project Specification v1.1.0 — Internal Use Only*
*Cập nhật từ source code thực tế ngày 22/05/2026*

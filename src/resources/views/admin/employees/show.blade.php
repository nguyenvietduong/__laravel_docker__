@extends('layouts.admin')

@section('title', $employee->full_name)
@section('nav-employees', 'active')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Hồ sơ nhân viên</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.employees.index') }}">Nhân viên</a></li>
                    <li class="breadcrumb-item active">{{ $employee->full_name }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@php
$statusConfig = [
    'active'      => ['label' => 'Đang làm',   'class' => 'bg-success'],
    'probation'   => ['label' => 'Thử việc',   'class' => 'bg-warning'],
    'on_leave'    => ['label' => 'Nghỉ phép',  'class' => 'bg-info'],
    'resigned'    => ['label' => 'Đã nghỉ',    'class' => 'bg-secondary'],
    'terminated'  => ['label' => 'Đã chấm dứt','class' => 'bg-danger'],
];
$contractLabels = [
    'full_time'  => 'Toàn thời gian',
    'part_time'  => 'Bán thời gian',
    'probation'  => 'Thử việc',
    'contract'   => 'Hợp đồng',
    'intern'     => 'Thực tập',
];
$genderLabels = ['male' => 'Nam', 'female' => 'Nữ', 'other' => 'Khác'];
$sc = $statusConfig[$employee->status] ?? ['label' => $employee->status, 'class' => 'bg-secondary'];
@endphp

<div class="row">
    {{-- Profile card --}}
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body pt-4 pb-3">
                <div class="mb-3">
                    @if($employee->avatar)
                        <img src="{{ Storage::url($employee->avatar) }}" alt="{{ $employee->full_name }}"
                             class="rounded-circle" style="width:90px;height:90px;object-fit:cover;">
                    @else
                        <div class="avatar-lg mx-auto d-flex align-items-center justify-content-center
                                    rounded-circle bg-primary text-white fw-bold fs-2">
                            {{ strtoupper(mb_substr($employee->full_name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <h5 class="mb-1">{{ $employee->full_name }}</h5>
                <code class="text-muted">{{ $employee->code }}</code>

                <div class="mt-2 d-flex justify-content-center gap-2 flex-wrap">
                    <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                    @if($employee->position)
                        <span class="badge bg-primary-subtle text-primary">{{ $employee->position->name }}</span>
                    @endif
                    @if($employee->department)
                        <span class="badge bg-secondary-subtle text-secondary">{{ $employee->department->name }}</span>
                    @endif
                </div>

                @if($employee->company_email)
                <p class="text-muted mt-3 mb-1"><i class="ri-mail-line me-1"></i>{{ $employee->company_email }}</p>
                @endif
                @if($employee->phone)
                <p class="text-muted mb-0"><i class="ri-phone-line me-1"></i>{{ $employee->phone }}</p>
                @endif

                <hr>
                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-primary btn-sm">
                        <i class="ri-edit-line me-1"></i> Chỉnh sửa
                    </a>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-soft-secondary btn-sm">
                        <i class="ri-arrow-left-line me-1"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail cards --}}
    <div class="col-lg-8">

        {{-- Personal info --}}
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0"><i class="ri-user-line me-2"></i>Thông tin cá nhân</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Ngày sinh</p>
                        <p class="fw-medium mb-0">{{ $employee->date_of_birth?->format('d/m/Y') ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Giới tính</p>
                        <p class="fw-medium mb-0">{{ $genderLabels[$employee->gender] ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">CCCD / CMND</p>
                        <p class="fw-medium mb-0">
                            @if($employee->id_card)
                                <span class="text-muted">●●●● ●●●● {{ substr($employee->id_card, -4) }}</span>
                            @else
                                —
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Email cá nhân</p>
                        <p class="fw-medium mb-0">{{ $employee->personal_email ?? '—' }}</p>
                    </div>
                    <div class="col-12">
                        <p class="text-muted mb-1 small">Địa chỉ thường trú</p>
                        <p class="fw-medium mb-0">{{ $employee->address ?? '—' }}</p>
                    </div>
                    @if($employee->temporary_address)
                    <div class="col-12">
                        <p class="text-muted mb-1 small">Địa chỉ tạm trú</p>
                        <p class="fw-medium mb-0">{{ $employee->temporary_address }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Work info --}}
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0"><i class="ri-briefcase-line me-2"></i>Thông tin công việc</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Phòng ban</p>
                        <p class="fw-medium mb-0">{{ $employee->department?->name ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Vị trí</p>
                        <p class="fw-medium mb-0">{{ $employee->position?->name ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Quản lý trực tiếp</p>
                        <p class="fw-medium mb-0">
                            @if($employee->manager)
                                <a href="{{ route('admin.employees.show', $employee->manager) }}">
                                    {{ $employee->manager->full_name }} ({{ $employee->manager->code }})
                                </a>
                            @else
                                —
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Loại hợp đồng</p>
                        <p class="fw-medium mb-0">{{ $contractLabels[$employee->contract_type] ?? '—' }}</p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Ngày vào làm</p>
                        <p class="fw-medium mb-0">{{ $employee->join_date?->format('d/m/Y') ?? '—' }}</p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Hết thử việc</p>
                        <p class="fw-medium mb-0">{{ $employee->probation_end_date?->format('d/m/Y') ?? '—' }}</p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Hết hợp đồng</p>
                        <p class="fw-medium mb-0">{{ $employee->contract_end_date?->format('d/m/Y') ?? '—' }}</p>
                    </div>
                    @if($employee->note)
                    <div class="col-12">
                        <p class="text-muted mb-1 small">Ghi chú</p>
                        <p class="mb-0">{{ $employee->note }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Finance info --}}
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0"><i class="ri-money-dollar-circle-line me-2"></i>Thông tin tài chính</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Lương cơ bản</p>
                        <p class="fw-medium mb-0">
                            {{ $employee->base_salary ? number_format($employee->base_salary, 0, ',', '.') . ' VNĐ' : '—' }}
                        </p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Phụ cấp</p>
                        <p class="fw-medium mb-0">
                            {{ $employee->allowances ? number_format($employee->allowances, 0, ',', '.') . ' VNĐ' : '—' }}
                        </p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Số người phụ thuộc</p>
                        <p class="fw-medium mb-0">{{ $employee->dependants ?? 0 }}</p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Tài khoản ngân hàng</p>
                        <p class="fw-medium mb-0">
                            @if($employee->bank_account)
                                <span class="text-muted">●●●● {{ substr($employee->bank_account, -4) }}</span>
                            @else
                                —
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Ngân hàng</p>
                        <p class="fw-medium mb-0">{{ $employee->bank_name ?? '—' }}</p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Chi nhánh</p>
                        <p class="fw-medium mb-0">{{ $employee->bank_branch ?? '—' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Mã số thuế</p>
                        <p class="fw-medium mb-0">
                            @if($employee->tax_code)
                                <span class="text-muted">●●●● {{ substr($employee->tax_code, -3) }}</span>
                            @else
                                —
                            @endif
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-muted mb-1 small">Mã BHXH</p>
                        <p class="fw-medium mb-0">{{ $employee->social_insurance_code ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Emergency contact --}}
        @if($employee->emergency_contact_name || $employee->emergency_contact_phone)
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0"><i class="ri-heart-pulse-line me-2"></i>Liên hệ khẩn cấp</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Tên</p>
                        <p class="fw-medium mb-0">{{ $employee->emergency_contact_name ?? '—' }}</p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Điện thoại</p>
                        <p class="fw-medium mb-0">{{ $employee->emergency_contact_phone ?? '—' }}</p>
                    </div>
                    <div class="col-sm-4">
                        <p class="text-muted mb-1 small">Quan hệ</p>
                        <p class="fw-medium mb-0">{{ $employee->emergency_contact_relation ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection

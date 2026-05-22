@extends('layouts.admin')

@section('title', 'Chi tiết bảng lương')
@section('nav-payroll', 'show')

@php
$statusConfig = [
    'draft'     => ['label' => 'Nháp',          'class' => 'bg-warning'],
    'confirmed' => ['label' => 'Đã xác nhận',   'class' => 'bg-info'],
    'paid'      => ['label' => 'Đã trả',         'class' => 'bg-success'],
];
$sc = $statusConfig[$payroll->status] ?? ['label' => $payroll->status, 'class' => 'bg-secondary'];

$totalDeductions = $payroll->bhxh_employee + $payroll->bhyt_employee + $payroll->bhtn_employee
    + $payroll->pit + ($payroll->other_deductions ?? 0);
@endphp

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chi tiết bảng lương</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.payroll.index') }}">Bảng lương</a></li>
                    <li class="breadcrumb-item active">{{ $payroll->employee->full_name }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Employee info card --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="avatar-lg flex-shrink-0 d-flex align-items-center justify-content-center
                        rounded-circle bg-primary text-white fw-bold fs-3">
                {{ strtoupper(mb_substr($payroll->employee->full_name, 0, 1)) }}
            </div>
            <div class="flex-grow-1">
                <h5 class="mb-1">{{ $payroll->employee->full_name }}</h5>
                <div class="d-flex flex-wrap gap-2">
                    <code class="text-muted">{{ $payroll->employee->code }}</code>
                    @if($payroll->employee->department)
                        <span class="badge bg-secondary-subtle text-secondary">
                            <i class="ri-building-line me-1"></i>{{ $payroll->employee->department->name }}
                        </span>
                    @endif
                    @if($payroll->employee->position)
                        <span class="badge bg-primary-subtle text-primary">
                            {{ $payroll->employee->position->name }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="text-end">
                <h6 class="text-muted mb-1">Tháng {{ $payroll->month }}/{{ $payroll->year }}</h6>
                <span class="badge {{ $sc['class'] }} fs-13">{{ $sc['label'] }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Left: Work days --}}
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-calendar-check-line me-2 text-primary"></i>Ngày công
                </h6>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted">Ngày công chuẩn</td>
                            <td class="text-end fw-medium">{{ $payroll->standard_work_days }} ngày</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Ngày công thực tế</td>
                            <td class="text-end fw-medium text-success">{{ $payroll->actual_work_days }} ngày</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Ngày nghỉ phép</td>
                            <td class="text-end fw-medium text-info">{{ $payroll->leave_days }} ngày</td>
                        </tr>
                        @if($payroll->unpaid_leave_days)
                        <tr>
                            <td class="text-muted">Nghỉ không lương</td>
                            <td class="text-end fw-medium text-danger">{{ $payroll->unpaid_leave_days }} ngày</td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <td class="text-muted">Giờ tăng ca (OT)</td>
                            <td class="text-end fw-medium text-warning">{{ $payroll->overtime_hours }}h</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Right: Income breakdown --}}
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="card-title mb-0">
                    <i class="ri-money-dollar-circle-line me-2 text-success"></i>Tính lương
                </h6>
            </div>
            <div class="card-body">
                {{-- Income --}}
                <h6 class="text-muted text-uppercase small mb-2">Thu nhập</h6>
                <table class="table table-sm table-borderless mb-3">
                    <tbody>
                        <tr>
                            <td class="text-muted">Lương cơ bản</td>
                            <td class="text-end">{{ number_format($payroll->base_salary, 0, ',', '.') }} đ</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Lương thực tế (theo ngày công)</td>
                            <td class="text-end">{{ number_format($payroll->actual_base, 0, ',', '.') }} đ</td>
                        </tr>
                        @if($payroll->allowances > 0)
                        <tr>
                            <td class="text-muted">Phụ cấp</td>
                            <td class="text-end">{{ number_format($payroll->allowances, 0, ',', '.') }} đ</td>
                        </tr>
                        @endif
                        @if($payroll->overtime_pay > 0)
                        <tr>
                            <td class="text-muted">Lương tăng ca</td>
                            <td class="text-end">{{ number_format($payroll->overtime_pay, 0, ',', '.') }} đ</td>
                        </tr>
                        @endif
                        @if($payroll->bonus > 0)
                        <tr>
                            <td class="text-muted">Thưởng</td>
                            <td class="text-end text-success">{{ number_format($payroll->bonus, 0, ',', '.') }} đ</td>
                        </tr>
                        @endif
                        @if($payroll->other_income > 0)
                        <tr>
                            <td class="text-muted">Thu nhập khác</td>
                            <td class="text-end">{{ number_format($payroll->other_income, 0, ',', '.') }} đ</td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <td class="fw-semibold">Thu nhập gộp (Gross)</td>
                            <td class="text-end fw-bold fs-6">{{ number_format($payroll->gross_salary, 0, ',', '.') }} đ</td>
                        </tr>
                    </tbody>
                </table>

                {{-- Deductions (NLD) --}}
                <h6 class="text-muted text-uppercase small mb-2">Khấu trừ (người lao động)</h6>
                <table class="table table-sm table-borderless mb-3">
                    <tbody>
                        <tr>
                            <td class="text-muted">BHXH (8%)</td>
                            <td class="text-end text-danger">— {{ number_format($payroll->bhxh_employee, 0, ',', '.') }} đ</td>
                        </tr>
                        <tr>
                            <td class="text-muted">BHYT (1.5%)</td>
                            <td class="text-end text-danger">— {{ number_format($payroll->bhyt_employee, 0, ',', '.') }} đ</td>
                        </tr>
                        <tr>
                            <td class="text-muted">BHTN (1%)</td>
                            <td class="text-end text-danger">— {{ number_format($payroll->bhtn_employee, 0, ',', '.') }} đ</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Thuế TNCN (PIT)</td>
                            <td class="text-end text-danger">— {{ number_format($payroll->pit, 0, ',', '.') }} đ</td>
                        </tr>
                        @if($payroll->other_deductions > 0)
                        <tr>
                            <td class="text-muted">Khấu trừ khác</td>
                            <td class="text-end text-danger">— {{ number_format($payroll->other_deductions, 0, ',', '.') }} đ</td>
                        </tr>
                        @endif
                        <tr class="border-top">
                            <td class="fw-medium">Tổng khấu trừ</td>
                            <td class="text-end fw-medium text-danger">— {{ number_format($totalDeductions, 0, ',', '.') }} đ</td>
                        </tr>
                    </tbody>
                </table>

                {{-- Net --}}
                <div class="p-3 bg-success-subtle rounded d-flex justify-content-between align-items-center">
                    <span class="fw-semibold text-success fs-6">Lương thực nhận (Net)</span>
                    <span class="fw-bold fs-5 text-success">{{ number_format($payroll->net_salary, 0, ',', '.') }} đ</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Employer contributions --}}
<div class="card mb-4">
    <div class="card-header">
        <a class="d-flex align-items-center justify-content-between text-decoration-none text-dark"
           data-bs-toggle="collapse" href="#employerSection">
            <h6 class="card-title mb-0">
                <i class="ri-building-line me-2 text-secondary"></i>Chi phí người sử dụng lao động (đóng thêm)
            </h6>
            <i class="ri-arrow-down-s-line"></i>
        </a>
    </div>
    <div class="collapse" id="employerSection">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted">BHXH chủ (17.5%)</td>
                                <td class="text-end">{{ number_format($payroll->bhxh_employer, 0, ',', '.') }} đ</td>
                            </tr>
                            <tr>
                                <td class="text-muted">BHYT chủ (3%)</td>
                                <td class="text-end">{{ number_format($payroll->bhyt_employer, 0, ',', '.') }} đ</td>
                            </tr>
                            <tr>
                                <td class="text-muted">BHTN chủ (1%)</td>
                                <td class="text-end">{{ number_format($payroll->bhtn_employer, 0, ',', '.') }} đ</td>
                            </tr>
                            <tr class="border-top">
                                <td class="fw-semibold">Tổng chi phí nhà tuyển dụng</td>
                                <td class="text-end fw-bold">{{ number_format($payroll->total_employer_cost, 0, ',', '.') }} đ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Payment info (if paid) --}}
@if($payroll->status === 'paid')
<div class="card mb-4 border-success">
    <div class="card-body">
        <div class="d-flex gap-2 align-items-center">
            <i class="ri-check-double-line text-success fs-4"></i>
            <div>
                <strong class="text-success">Đã thanh toán</strong>
                @if($payroll->paid_at)
                    — {{ \Carbon\Carbon::parse($payroll->paid_at)->format('d/m/Y H:i') }}
                @endif
                @if($payroll->payment_method)
                    —
                    @if($payroll->payment_method === 'bank_transfer')
                        <span class="badge bg-info">Chuyển khoản</span>
                    @else
                        <span class="badge bg-secondary">Tiền mặt</span>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endif

{{-- Action buttons --}}
<div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('admin.payroll.index', ['month' => $payroll->month, 'year' => $payroll->year]) }}"
       class="btn btn-light">
        <i class="ri-arrow-left-line me-1"></i>Quay lại
    </a>
    <a href="{{ route('admin.payroll.slip', $payroll) }}" class="btn btn-soft-secondary" target="_blank">
        <i class="ri-printer-line me-1"></i>In phiếu lương
    </a>

    @if($payroll->status === 'draft')
        <form method="POST" action="{{ route('admin.payroll.confirm', $payroll) }}"
              onsubmit="return confirm('Xác nhận bảng lương này? Sau khi xác nhận sẽ không tính lại tự động.')">
            @csrf
            <button type="submit" class="btn btn-info">
                <i class="ri-check-line me-1"></i>Xác nhận bảng lương
            </button>
        </form>
    @elseif($payroll->status === 'confirmed')
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paidModal">
            <i class="ri-money-dollar-circle-line me-1"></i>Đánh dấu đã trả lương
        </button>
    @endif
</div>

{{-- Mark Paid Modal --}}
@if($payroll->status === 'confirmed')
<div class="modal fade" id="paidModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Xác nhận thanh toán lương</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.payroll.paid', $payroll) }}">
                @csrf
                <div class="modal-body">
                    <p>Xác nhận đã thanh toán lương cho <strong>{{ $payroll->employee->full_name }}</strong>?</p>
                    <div class="p-3 bg-success-subtle rounded mb-3">
                        <strong class="text-success">Net: {{ number_format($payroll->net_salary, 0, ',', '.') }} đ</strong>
                    </div>
                    <div>
                        <label class="form-label">Hình thức thanh toán <span class="text-danger">*</span></label>
                        <select name="payment_method" class="form-select" required>
                            <option value="bank_transfer">Chuyển khoản ngân hàng</option>
                            <option value="cash">Tiền mặt</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-success">
                        <i class="ri-check-double-line me-1"></i>Xác nhận đã trả
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

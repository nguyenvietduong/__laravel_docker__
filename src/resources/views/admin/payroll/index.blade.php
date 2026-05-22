@extends('layouts.admin')

@section('title', 'Bảng lương')
@section('nav-payroll', 'show')

@php
$statusConfig = [
    'draft'     => ['label' => 'Nháp',          'class' => 'bg-warning'],
    'confirmed' => ['label' => 'Đã xác nhận',   'class' => 'bg-info'],
    'paid'      => ['label' => 'Đã trả',         'class' => 'bg-success'],
];

$months = [];
for ($m = 1; $m <= 12; $m++) $months[$m] = 'Tháng ' . $m;
$years = range(now()->year - 1, now()->year + 1);
@endphp

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Bảng lương</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Bảng lương</li>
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
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="ri-error-warning-line me-2"></i>{{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Summary cards --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title rounded bg-primary-subtle text-primary">
                        <i class="ri-money-dollar-circle-line fs-4"></i>
                    </span>
                </div>
                <div>
                    <p class="text-muted mb-1 small">Tổng thu nhập gộp</p>
                    <h5 class="mb-0">{{ number_format($totalGross, 0, ',', '.') }} đ</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title rounded bg-success-subtle text-success">
                        <i class="ri-hand-coin-line fs-4"></i>
                    </span>
                </div>
                <div>
                    <p class="text-muted mb-1 small">Tổng thực nhận (Net)</p>
                    <h5 class="mb-0 text-success">{{ number_format($totalNet, 0, ',', '.') }} đ</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="avatar-sm flex-shrink-0">
                    <span class="avatar-title rounded bg-info-subtle text-info">
                        <i class="ri-group-line fs-4"></i>
                    </span>
                </div>
                <div>
                    <p class="text-muted mb-1 small">Số nhân viên tháng {{ $month }}/{{ $year }}</p>
                    <h5 class="mb-0">{{ $payrolls->total() }} nhân viên</h5>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter + Generate --}}
<div class="card mb-3">
    <div class="card-body">
        <div class="d-flex flex-wrap gap-2 align-items-end justify-content-between">
            <form method="GET" action="{{ route('admin.payroll.index') }}" class="d-flex gap-2 align-items-end flex-wrap">
                <div>
                    <label class="form-label mb-1 small">Tháng</label>
                    <select name="month" class="form-select form-select-sm" style="width:130px;" onchange="this.form.submit()">
                        @foreach($months as $val => $label)
                            <option value="{{ $val }}" @selected($val == $month)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label mb-1 small">Năm</label>
                    <select name="year" class="form-select form-select-sm" style="width:100px;" onchange="this.form.submit()">
                        @foreach($years as $yr)
                            <option value="{{ $yr }}" @selected($yr == $year)>{{ $yr }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#generateModal">
                <i class="ri-calculator-line me-1"></i>Tính lương
            </button>
        </div>
    </div>
</div>

{{-- Payroll table --}}
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="ri-file-list-3-line me-2"></i>
            Bảng lương tháng {{ $month }}/{{ $year }}
        </h5>
    </div>
    <div class="card-body p-0">
        @if($payrolls->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="ri-file-list-3-line" style="font-size:3rem;"></i>
                <p class="mt-2">Chưa có dữ liệu bảng lương tháng {{ $month }}/{{ $year }}.</p>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#generateModal">
                    <i class="ri-calculator-line me-1"></i>Tính lương ngay
                </button>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width:200px;">Nhân viên</th>
                            <th>Phòng ban</th>
                            <th class="text-end">Lương CB</th>
                            <th class="text-end">Lương TT</th>
                            <th class="text-end">Phụ cấp</th>
                            <th class="text-end">Gross</th>
                            <th class="text-end">Khấu trừ</th>
                            <th class="text-end">Net</th>
                            <th class="text-center">Trạng thái</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($payrolls as $payroll)
                        @php
                            $sc = $statusConfig[$payroll->status] ?? ['label' => $payroll->status, 'class' => 'bg-secondary'];
                            $deductions = $payroll->bhxh_employee + $payroll->bhyt_employee + $payroll->bhtn_employee + $payroll->pit + $payroll->other_deductions;
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-xs flex-shrink-0">
                                        <span class="avatar-title rounded-circle bg-primary-subtle text-primary fw-semibold">
                                            {{ strtoupper(mb_substr($payroll->employee->full_name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="fw-medium">{{ $payroll->employee->full_name }}</span><br>
                                        <small class="text-muted">{{ $payroll->employee->code }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">
                                    {{ $payroll->employee->department?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="text-end small">{{ number_format($payroll->base_salary, 0, ',', '.') }}</td>
                            <td class="text-end small">{{ number_format($payroll->actual_base, 0, ',', '.') }}</td>
                            <td class="text-end small">{{ number_format($payroll->allowances, 0, ',', '.') }}</td>
                            <td class="text-end fw-medium">{{ number_format($payroll->gross_salary, 0, ',', '.') }}</td>
                            <td class="text-end text-danger small">{{ number_format($deductions, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold text-success">{{ number_format($payroll->net_salary, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('admin.payroll.show', $payroll) }}"
                                       class="btn btn-xs btn-soft-primary" title="Chi tiết">
                                        <i class="ri-eye-line"></i>
                                    </a>
                                    @if($payroll->status === 'draft')
                                        <form method="POST" action="{{ route('admin.payroll.confirm', $payroll) }}"
                                              onsubmit="return confirm('Xác nhận bảng lương này?')">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-soft-info" title="Xác nhận">
                                                <i class="ri-check-line"></i>
                                            </button>
                                        </form>
                                    @elseif($payroll->status === 'confirmed')
                                        <button type="button" class="btn btn-xs btn-soft-success"
                                                data-bs-toggle="modal"
                                                data-bs-target="#paidModal-{{ $payroll->id }}"
                                                title="Đánh dấu đã trả">
                                            <i class="ri-money-dollar-circle-line"></i>
                                        </button>
                                    @endif
                                    <a href="{{ route('admin.payroll.slip', $payroll) }}"
                                       class="btn btn-xs btn-soft-secondary" title="Phiếu lương" target="_blank">
                                        <i class="ri-printer-line"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($payrolls->hasPages())
                <div class="d-flex justify-content-center py-3">
                    {{ $payrolls->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

{{-- Generate Modal --}}
<div class="modal fade" id="generateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="ri-calculator-line me-2"></i>Tính lương tháng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.payroll.generate') }}">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
                        <i class="ri-alert-line fs-5"></i>
                        <div class="small">
                            Nếu đã tồn tại bảng lương ở trạng thái <strong>Nháp</strong>, dữ liệu sẽ được cập nhật lại.
                            Bảng lương đã <strong>Xác nhận</strong> hoặc <strong>Đã trả</strong> sẽ không bị ảnh hưởng.
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label">Tháng <span class="text-danger">*</span></label>
                            <select name="month" class="form-select" required>
                                @foreach($months as $val => $label)
                                    <option value="{{ $val }}" @selected($val == $month)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Năm <span class="text-danger">*</span></label>
                            <select name="year" class="form-select" required>
                                @foreach($years as $yr)
                                    <option value="{{ $yr }}" @selected($yr == $year)>{{ $yr }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="ri-calculator-line me-1"></i>Tính lương
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Mark Paid Modals --}}
@foreach($payrolls as $payroll)
    @if($payroll->status === 'confirmed')
    <div class="modal fade" id="paidModal-{{ $payroll->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Xác nhận đã thanh toán</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.payroll.paid', $payroll) }}">
                    @csrf
                    <div class="modal-body">
                        <p class="mb-3">
                            Đánh dấu đã thanh toán lương cho <strong>{{ $payroll->employee->full_name }}</strong>
                            tháng {{ $payroll->month }}/{{ $payroll->year }}?
                        </p>
                        <p class="text-success fw-semibold">
                            Net: {{ number_format($payroll->net_salary, 0, ',', '.') }} đ
                        </p>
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
@endforeach

@endsection

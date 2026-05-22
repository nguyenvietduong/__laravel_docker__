@extends('layouts.admin')

@section('title', 'Phiếu lương — ' . $payroll->employee->full_name)
@section('nav-payroll', 'show')

@php
$statusConfig = [
    'draft'     => ['label' => 'Nháp',          'class' => 'badge bg-warning'],
    'confirmed' => ['label' => 'Đã xác nhận',   'class' => 'badge bg-info'],
    'paid'      => ['label' => 'Đã trả',         'class' => 'badge bg-success'],
];
$sc = $statusConfig[$payroll->status] ?? ['label' => $payroll->status, 'class' => 'badge bg-secondary'];

$totalDeductions = $payroll->bhxh_employee + $payroll->bhyt_employee + $payroll->bhtn_employee
    + $payroll->pit + ($payroll->other_deductions ?? 0);
@endphp

@section('styles')
<style>
    @media print {
        .no-print { display: none !important; }
        .card { border: 1px solid #ddd !important; box-shadow: none !important; }
        body { background: white !important; }
        #layout-wrapper { padding: 0 !important; }
        .main-content { margin: 0 !important; padding: 0 !important; }
        .page-content { padding: 0 !important; }
        .slip-container { max-width: 100% !important; }
    }

    .slip-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .slip-header {
        background: linear-gradient(135deg, #405189, #0ab39c);
        color: white;
        border-radius: 0.5rem 0.5rem 0 0;
    }

    .net-box {
        background: linear-gradient(135deg, #0ab39c22, #0ab39c44);
        border: 2px solid #0ab39c;
        border-radius: 0.5rem;
    }

    .slip-table th {
        background-color: #f3f6f9;
        font-weight: 600;
        font-size: 0.85rem;
    }

    .slip-table td {
        font-size: 0.9rem;
    }

    .company-stamp {
        border: 2px dashed #adb5bd;
        border-radius: 50%;
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #6c757d;
        font-size: 0.7rem;
    }
</style>
@endsection

@section('content')

{{-- No-print controls --}}
<div class="no-print mb-3">
    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
        <h4 class="mb-sm-0">Phiếu lương</h4>
        <div class="page-title-right">
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.payroll.index') }}">Bảng lương</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.payroll.show', $payroll) }}">{{ $payroll->employee->full_name }}</a></li>
                <li class="breadcrumb-item active">Phiếu lương</li>
            </ol>
        </div>
    </div>
    <div class="d-flex gap-2 mb-4">
        <a href="{{ route('admin.payroll.show', $payroll) }}" class="btn btn-light btn-sm">
            <i class="ri-arrow-left-line me-1"></i>Quay lại
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="ri-printer-line me-1"></i>In phiếu lương
        </button>
    </div>
</div>

{{-- Payslip --}}
<div class="slip-container">
    <div class="card border-0 shadow">

        {{-- Header --}}
        <div class="slip-header p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h4 class="mb-1 text-white fw-bold">WON MEDIA</h4>
                    <p class="mb-0 opacity-75 small">Phòng Nhân sự — Human Resources</p>
                </div>
                <div class="text-end">
                    <h5 class="text-white mb-1">PHIẾU LƯƠNG</h5>
                    <p class="mb-0 opacity-75 small">
                        Tháng {{ str_pad($payroll->month, 2, '0', STR_PAD_LEFT) }}/{{ $payroll->year }}
                    </p>
                    <span class="{{ $sc['class'] }} mt-1 d-inline-block">{{ $sc['label'] }}</span>
                </div>
            </div>
        </div>

        <div class="card-body p-4">

            {{-- Employee Info --}}
            <div class="row mb-4">
                <div class="col-sm-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted ps-0" style="width:140px;">Họ và tên:</td>
                            <td class="fw-semibold">{{ $payroll->employee->full_name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Mã nhân viên:</td>
                            <td><code>{{ $payroll->employee->code }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Phòng ban:</td>
                            <td>{{ $payroll->employee->department?->name ?? '—' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Chức vụ:</td>
                            <td>{{ $payroll->employee->position?->name ?? '—' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col-sm-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr>
                            <td class="text-muted ps-0" style="width:140px;">Kỳ lương:</td>
                            <td class="fw-semibold">Tháng {{ $payroll->month }}/{{ $payroll->year }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Ngày công chuẩn:</td>
                            <td>{{ $payroll->standard_work_days }} ngày</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Ngày công thực tế:</td>
                            <td class="text-success fw-medium">{{ $payroll->actual_work_days }} ngày</td>
                        </tr>
                        <tr>
                            <td class="text-muted ps-0">Giờ tăng ca:</td>
                            <td>{{ $payroll->overtime_hours }}h</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>

            {{-- Income & Deductions Table --}}
            <div class="row g-4 mb-4">

                {{-- Income --}}
                <div class="col-md-6">
                    <h6 class="fw-bold text-uppercase small mb-3">
                        <i class="ri-add-circle-line text-success me-1"></i>Thu nhập
                    </h6>
                    <table class="table slip-table table-bordered table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Khoản mục</th>
                                <th class="text-end">Số tiền (đ)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Lương thực tế ({{ $payroll->actual_work_days }}/{{ $payroll->standard_work_days }} ngày)</td>
                                <td class="text-end">{{ number_format($payroll->actual_base, 0, ',', '.') }}</td>
                            </tr>
                            @if($payroll->allowances > 0)
                            <tr>
                                <td>Phụ cấp</td>
                                <td class="text-end">{{ number_format($payroll->allowances, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if($payroll->overtime_pay > 0)
                            <tr>
                                <td>Lương tăng ca ({{ $payroll->overtime_hours }}h × 1.5)</td>
                                <td class="text-end">{{ number_format($payroll->overtime_pay, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if($payroll->bonus > 0)
                            <tr>
                                <td>Thưởng</td>
                                <td class="text-end text-success">{{ number_format($payroll->bonus, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                            @if($payroll->other_income > 0)
                            <tr>
                                <td>Thu nhập khác</td>
                                <td class="text-end">{{ number_format($payroll->other_income, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td>Tổng thu nhập gộp</td>
                                <td class="text-end">{{ number_format($payroll->gross_salary, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Deductions --}}
                <div class="col-md-6">
                    <h6 class="fw-bold text-uppercase small mb-3">
                        <i class="ri-subtract-line text-danger me-1"></i>Khấu trừ
                    </h6>
                    <table class="table slip-table table-bordered table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Khoản mục</th>
                                <th class="text-end">Số tiền (đ)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>BHXH nhân viên (8%)</td>
                                <td class="text-end text-danger">{{ number_format($payroll->bhxh_employee, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>BHYT nhân viên (1.5%)</td>
                                <td class="text-end text-danger">{{ number_format($payroll->bhyt_employee, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>BHTN nhân viên (1%)</td>
                                <td class="text-end text-danger">{{ number_format($payroll->bhtn_employee, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Thuế Thu nhập cá nhân (PIT)</td>
                                <td class="text-end text-danger">{{ number_format($payroll->pit, 0, ',', '.') }}</td>
                            </tr>
                            @if($payroll->other_deductions > 0)
                            <tr>
                                <td>Khấu trừ khác</td>
                                <td class="text-end text-danger">{{ number_format($payroll->other_deductions, 0, ',', '.') }}</td>
                            </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="table-light fw-bold">
                                <td>Tổng khấu trừ</td>
                                <td class="text-end text-danger">{{ number_format($totalDeductions, 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Net Salary --}}
            <div class="net-box p-4 text-center mb-4">
                <p class="text-muted mb-1">Lương thực nhận (Net Salary)</p>
                <h2 class="text-success fw-bold mb-0">
                    {{ number_format($payroll->net_salary, 0, ',', '.') }} đồng
                </h2>
                @if($payroll->payment_method)
                <p class="text-muted mt-2 mb-0 small">
                    Hình thức: {{ $payroll->payment_method === 'bank_transfer' ? 'Chuyển khoản ngân hàng' : 'Tiền mặt' }}
                    @if($payroll->paid_at)
                        — Ngày trả: {{ \Carbon\Carbon::parse($payroll->paid_at)->format('d/m/Y') }}
                    @endif
                </p>
                @endif
            </div>

            {{-- Signatures --}}
            <div class="row text-center mt-4">
                <div class="col-4">
                    <p class="text-muted small mb-1">Ngày {{ now()->format('d') }} tháng {{ now()->format('m') }} năm {{ now()->format('Y') }}</p>
                    <p class="fw-semibold small mb-5">Người lập</p>
                    <div style="border-top: 1px dashed #adb5bd; padding-top: 8px;">
                        <small class="text-muted">Ký và ghi rõ họ tên</small>
                    </div>
                </div>
                <div class="col-4">
                    <p class="text-muted small mb-1">&nbsp;</p>
                    <p class="fw-semibold small mb-5">Trưởng phòng nhân sự</p>
                    <div style="border-top: 1px dashed #adb5bd; padding-top: 8px;">
                        <small class="text-muted">Ký và ghi rõ họ tên</small>
                    </div>
                </div>
                <div class="col-4">
                    <p class="text-muted small mb-1">&nbsp;</p>
                    <p class="fw-semibold small mb-5">Người nhận lương</p>
                    <div style="border-top: 1px dashed #adb5bd; padding-top: 8px;">
                        <small class="text-muted">Ký và ghi rõ họ tên</small>
                    </div>
                </div>
            </div>

            {{-- Footer note --}}
            <div class="mt-4 pt-3 border-top">
                <p class="text-muted small text-center mb-0">
                    Phiếu lương được tạo tự động bởi hệ thống Won Media HRM.
                    Mọi thắc mắc vui lòng liên hệ phòng nhân sự.
                </p>
            </div>

        </div>
    </div>
</div>

@endsection

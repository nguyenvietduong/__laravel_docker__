@extends('layouts.admin')

@section('title', 'Đánh giá KPI')
@section('nav-kpi', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Đánh giá KPI</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Đánh giá KPI</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@php
$statusConfig = [
    'pending'           => ['label' => 'Chờ tự đánh giá', 'class' => 'bg-secondary-subtle text-secondary'],
    'self_reviewing'    => ['label' => 'Đang tự đánh giá', 'class' => 'bg-info-subtle text-info'],
    'manager_reviewing' => ['label' => 'Manager đánh giá', 'class' => 'bg-warning-subtle text-warning'],
    'completed'         => ['label' => 'Hoàn thành', 'class' => 'bg-success-subtle text-success'],
];
$gradeConfig = [
    'A' => 'bg-success',
    'B' => 'bg-primary',
    'C' => 'bg-warning',
    'D' => 'bg-danger',
];
$periodLabels = [
    'monthly'   => 'Tháng',
    'quarterly' => 'Quý',
    'yearly'    => 'Năm',
];
@endphp

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Danh sách đánh giá KPI</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nhân viên</th>
                                <th>Mẫu KPI</th>
                                <th>Kỳ</th>
                                <th class="text-center">Điểm tự đánh giá</th>
                                <th class="text-center">Điểm Manager</th>
                                <th class="text-center">Điểm cuối</th>
                                <th class="text-center">Xếp loại</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reviews as $review)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $review->employee?->full_name ?? '—' }}</div>
                                    <small class="text-muted">{{ $review->employee?->department?->name }}</small>
                                </td>
                                <td>{{ $review->template?->name ?? '—' }}</td>
                                <td>
                                    <span class="badge bg-light text-dark">
                                        {{ $periodLabels[$review->period] ?? $review->period }}
                                    </span>
                                    <span class="ms-1">{{ $review->period_value }}</span>
                                </td>
                                <td class="text-center">
                                    {{ $review->self_total_score !== null ? number_format($review->self_total_score, 1) : '—' }}
                                </td>
                                <td class="text-center">
                                    {{ $review->manager_total_score !== null ? number_format($review->manager_total_score, 1) : '—' }}
                                </td>
                                <td class="text-center fw-semibold">
                                    {{ $review->final_score !== null ? number_format($review->final_score, 1) : '—' }}
                                </td>
                                <td class="text-center">
                                    @if($review->grade)
                                        <span class="badge {{ $gradeConfig[$review->grade] ?? 'bg-secondary' }}">
                                            {{ $review->grade }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php $sc = $statusConfig[$review->status] ?? ['label' => $review->status, 'class' => 'bg-secondary-subtle text-secondary']; @endphp
                                    <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.kpi.reviews.show', $review) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="ri-eye-line"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Chưa có đánh giá KPI nào</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($reviews->hasPages())
                <div class="mt-3">
                    {{ $reviews->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

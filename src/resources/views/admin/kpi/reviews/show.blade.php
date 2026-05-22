@extends('layouts.admin')

@section('title', 'Chi tiết đánh giá KPI')
@section('nav-kpi', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chi tiết đánh giá KPI</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.kpi.reviews.index') }}">Đánh giá KPI</a></li>
                    <li class="breadcrumb-item active">Chi tiết</li>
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
$gradeConfig = ['A' => 'success', 'B' => 'primary', 'C' => 'warning', 'D' => 'danger'];
$gradeColor  = $gradeConfig[$review->grade ?? ''] ?? 'secondary';

$statusLabels = [
    'pending'           => ['label' => 'Chờ tự đánh giá',   'color' => 'secondary'],
    'self_reviewing'    => ['label' => 'Đang tự đánh giá',  'color' => 'info'],
    'manager_reviewing' => ['label' => 'Manager đánh giá',  'color' => 'warning'],
    'completed'         => ['label' => 'Hoàn thành',        'color' => 'success'],
];
$sc = $statusLabels[$review->status] ?? ['label' => $review->status, 'color' => 'secondary'];

$authUser = Auth::user();
$authEmpId = $authUser->employee?->id;
$isOwnReview = ($review->employee_id === $authEmpId);
$canSelfReview = $isOwnReview && in_array($review->status, ['pending', 'self_reviewing']);
$canManagerReview = $authUser->isManagerOrAbove() && $review->status === 'manager_reviewing';
@endphp

<div class="row">
    {{-- Info card --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-shrink-0 rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;font-size:1.2rem;font-weight:700;">
                        {{ strtoupper(substr($review->employee?->full_name ?? 'N', 0, 1)) }}
                    </div>
                    <div class="ms-3">
                        <div class="fw-semibold fs-15">{{ $review->employee?->full_name ?? '—' }}</div>
                        <small class="text-muted">{{ $review->employee?->department?->name }}</small>
                    </div>
                </div>

                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted small">Mẫu KPI</td>
                        <td class="fw-semibold small">{{ $review->template?->name }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Kỳ đánh giá</td>
                        <td class="fw-semibold small">{{ $review->period_value }}
                            <span class="badge bg-light text-dark ms-1">
                                {{ ['monthly'=>'Tháng','quarterly'=>'Quý','yearly'=>'Năm'][$review->period] ?? $review->period }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted small">Trạng thái</td>
                        <td><span class="badge bg-{{ $sc['color'] }}-subtle text-{{ $sc['color'] }}">{{ $sc['label'] }}</span></td>
                    </tr>
                    @if($review->reviewer)
                    <tr>
                        <td class="text-muted small">Người đánh giá</td>
                        <td class="small">{{ $review->reviewer->name }}</td>
                    </tr>
                    @endif
                    @if($review->completed_at)
                    <tr>
                        <td class="text-muted small">Hoàn thành lúc</td>
                        <td class="small">{{ $review->completed_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    @endif
                </table>

                @if($review->status === 'completed')
                <hr>
                <div class="text-center">
                    <div class="fs-1 fw-bold text-{{ $gradeColor }}">{{ $review->grade }}</div>
                    <div class="fs-3 fw-semibold">{{ number_format($review->final_score, 1) }}<small class="fs-6 text-muted">/100</small></div>
                    <div class="text-muted small">Điểm cuối cùng</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Criteria table --}}
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Bảng tiêu chí</h5></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tiêu chí</th>
                                <th class="text-center">Trọng số</th>
                                <th class="text-center">Tự đánh giá</th>
                                <th class="text-center">Manager</th>
                                <th class="text-center">Điểm cuối</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($scores as $cId => $s)
                            <tr>
                                <td>{{ $s['name'] ?? '—' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info-subtle text-info">{{ $s['weight'] ?? 0 }}%</span>
                                </td>
                                <td class="text-center">{{ isset($s['self_score']) ? number_format($s['self_score'], 1) : '—' }}</td>
                                <td class="text-center">{{ isset($s['manager_score']) ? number_format($s['manager_score'], 1) : '—' }}</td>
                                <td class="text-center fw-semibold">
                                    @php
                                        $finalCScore = $s['manager_score'] ?? $s['self_score'] ?? null;
                                    @endphp
                                    {{ $finalCScore !== null ? number_format($finalCScore, 1) : '—' }}
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Chưa có tiêu chí</td></tr>
                            @endforelse
                        </tbody>
                        @if($review->status === 'completed')
                        <tfoot class="table-light fw-semibold">
                            <tr>
                                <td colspan="2">Tổng điểm</td>
                                <td class="text-center">{{ $review->self_total_score !== null ? number_format($review->self_total_score, 1) : '—' }}</td>
                                <td class="text-center">{{ $review->manager_total_score !== null ? number_format($review->manager_total_score, 1) : '—' }}</td>
                                <td class="text-center text-{{ $gradeColor }} fs-5">{{ number_format($review->final_score, 1) }}</td>
                            </tr>
                        </tfoot>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        {{-- Self review form --}}
        @if($canSelfReview)
        <div class="card border-info">
            <div class="card-header bg-info-subtle">
                <h5 class="card-title mb-0 text-info"><i class="ri-user-line me-2"></i>Tự đánh giá</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.kpi.reviews.self', $review) }}">
                    @csrf
                    @foreach($scores as $cId => $s)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            {{ $s['name'] ?? 'Tiêu chí' }}
                            <span class="badge bg-info-subtle text-info ms-1">{{ $s['weight'] ?? 0 }}%</span>
                        </label>
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <input type="number" name="scores[{{ $cId }}]" class="form-control"
                                       value="{{ $s['self_score'] ?? '' }}"
                                       min="0" max="100" step="0.1" required placeholder="0 - 100">
                            </div>
                            <div class="col-md-8 text-muted small">
                                {{ $s['description'] ?? '' }}
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="mb-3">
                        <label class="form-label">Nhận xét của bản thân</label>
                        <textarea name="self_review" class="form-control" rows="3"
                                  maxlength="1000">{{ old('self_review', $review->self_review) }}</textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-info text-white"
                                onclick="return confirm('Xác nhận nộp tự đánh giá? Sau khi nộp sẽ không thể chỉnh sửa.')">
                            <i class="ri-send-plane-line me-1"></i> Nộp tự đánh giá
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- Manager review form --}}
        @if($canManagerReview)
        <div class="card border-warning">
            <div class="card-header bg-warning-subtle">
                <h5 class="card-title mb-0 text-warning"><i class="ri-shield-user-line me-2"></i>Đánh giá của Manager</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.kpi.reviews.manager', $review) }}">
                    @csrf
                    @foreach($scores as $cId => $s)
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            {{ $s['name'] ?? 'Tiêu chí' }}
                            <span class="badge bg-info-subtle text-info ms-1">{{ $s['weight'] ?? 0 }}%</span>
                            @if(isset($s['self_score']))
                                <span class="text-muted small ms-2">Tự đánh giá: {{ $s['self_score'] }}</span>
                            @endif
                        </label>
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <input type="number" name="scores[{{ $cId }}]" class="form-control"
                                       value="{{ $s['manager_score'] ?? $s['self_score'] ?? '' }}"
                                       min="0" max="100" step="0.1" required placeholder="0 - 100">
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="mb-3">
                        <label class="form-label">Nhận xét của Manager</label>
                        <textarea name="manager_comment" class="form-control" rows="3"
                                  maxlength="1000">{{ old('manager_comment', $review->manager_comment) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kế hoạch phát triển</label>
                        <textarea name="development_plan" class="form-control" rows="3"
                                  maxlength="1000">{{ old('development_plan', $review->development_plan) }}</textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-warning"
                                onclick="return confirm('Xác nhận hoàn thành đánh giá KPI?')">
                            <i class="ri-check-double-line me-1"></i> Hoàn thành đánh giá
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        {{-- Completed result --}}
        @if($review->status === 'completed')
        <div class="card border-success">
            <div class="card-header bg-success-subtle">
                <h5 class="card-title mb-0 text-success"><i class="ri-award-line me-2"></i>Kết quả đánh giá</h5>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-3 text-center">
                        <div class="fs-1 fw-bold text-{{ $gradeConfig[$review->grade ?? ''] ?? 'secondary' }}">
                            {{ $review->grade }}
                        </div>
                        <div class="text-muted small">Xếp loại</div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="fs-2 fw-semibold">{{ number_format($review->final_score, 1) }}</div>
                        <div class="text-muted small">Điểm cuối</div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="fs-4">{{ $review->self_total_score !== null ? number_format($review->self_total_score, 1) : '—' }}</div>
                        <div class="text-muted small">Tự đánh giá</div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="fs-4">{{ $review->manager_total_score !== null ? number_format($review->manager_total_score, 1) : '—' }}</div>
                        <div class="text-muted small">Điểm manager</div>
                    </div>
                </div>

                @if($review->self_review)
                <div class="mb-3">
                    <div class="fw-semibold mb-1">Tự nhận xét của nhân viên:</div>
                    <div class="bg-light rounded p-3 text-muted">{{ $review->self_review }}</div>
                </div>
                @endif

                @if($review->manager_comment)
                <div class="mb-3">
                    <div class="fw-semibold mb-1">Nhận xét của Manager:</div>
                    <div class="bg-light rounded p-3 text-muted">{{ $review->manager_comment }}</div>
                </div>
                @endif

                @if($review->development_plan)
                <div class="mb-0">
                    <div class="fw-semibold mb-1">Kế hoạch phát triển:</div>
                    <div class="bg-light rounded p-3 text-muted">{{ $review->development_plan }}</div>
                </div>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<div class="mt-2">
    <a href="{{ route('admin.kpi.reviews.index') }}" class="btn btn-light">
        <i class="ri-arrow-left-line me-1"></i> Quay lại
    </a>
</div>
@endsection

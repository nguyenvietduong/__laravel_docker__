@extends('layouts.admin')

@section('title', 'Kanban ứng viên - ' . $job->title)
@section('nav-recruitment', 'show')

@section('styles')
<style>
.kanban-col {
    min-width: 240px;
    max-width: 280px;
    flex: 0 0 auto;
}
.kanban-col-inner {
    background: #f3f6f9;
    border-radius: 8px;
    min-height: 400px;
}
.candidate-card {
    background: #fff;
    border-radius: 6px;
    border: 1px solid #e9ebec;
    transition: box-shadow 0.15s;
}
.candidate-card:hover {
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Pipeline tuyển dụng</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.recruitment.jobs.index') }}">Tuyển dụng</a></li>
                    <li class="breadcrumb-item active">Pipeline</li>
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
$stageConfig = [
    'applied'   => ['label' => 'Đã nộp',    'color' => 'secondary', 'icon' => 'ri-mail-line'],
    'screening' => ['label' => 'Sàng lọc',  'color' => 'info',      'icon' => 'ri-file-search-line'],
    'interview' => ['label' => 'Phỏng vấn', 'color' => 'warning',   'icon' => 'ri-user-voice-line'],
    'offer'     => ['label' => 'Đề xuất',   'color' => 'primary',   'icon' => 'ri-gift-line'],
    'hired'     => ['label' => 'Đã tuyển',  'color' => 'success',   'icon' => 'ri-user-follow-line'],
    'rejected'  => ['label' => 'Từ chối',   'color' => 'danger',    'icon' => 'ri-user-unfollow-line'],
];

$stageOptions = array_filter($stageConfig, fn($k) => $k !== 'hired' && $k !== 'rejected', ARRAY_FILTER_USE_KEY);
@endphp

{{-- Job info card --}}
<div class="card mb-3">
    <div class="card-body py-3">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div>
                <div class="fw-semibold fs-15">{{ $job->title }}</div>
                <small class="text-muted">
                    {{ $job->code }} &bull; {{ $job->department?->name ?? 'Chưa xác định phòng ban' }}
                    @if($job->deadline)
                        &bull; Hạn: <span class="{{ \Carbon\Carbon::parse($job->deadline)->isPast() ? 'text-danger' : '' }}">
                            {{ \Carbon\Carbon::parse($job->deadline)->format('d/m/Y') }}
                        </span>
                    @endif
                </small>
            </div>
            <div class="ms-auto d-flex gap-2">
                @php
                $totalCandidates = collect($candidates)->flatten()->count();
                @endphp
                <span class="badge bg-light text-dark fs-12 px-3 py-2">
                    Tổng: {{ $totalCandidates }} ứng viên
                </span>
                <a href="{{ route('admin.recruitment.candidates.create') }}?job_id={{ $job->id }}"
                   class="btn btn-sm btn-success">
                    <i class="ri-add-line me-1"></i> Thêm ứng viên
                </a>
                <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-sm btn-light">
                    <i class="ri-arrow-left-line me-1"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Kanban board --}}
<div class="d-flex gap-3 overflow-auto pb-3" style="align-items: flex-start;">
    @foreach($stages as $stage)
    @php
        $sc = $stageConfig[$stage];
        $cols = $candidates[$stage] ?? collect();
    @endphp
    <div class="kanban-col">
        <div class="kanban-col-inner p-2">
            {{-- Column header --}}
            <div class="d-flex align-items-center justify-content-between mb-2 px-1 py-1">
                <div class="d-flex align-items-center gap-2">
                    <i class="{{ $sc['icon'] }} text-{{ $sc['color'] }}"></i>
                    <span class="fw-semibold small">{{ $sc['label'] }}</span>
                </div>
                <span class="badge bg-{{ $sc['color'] }}">{{ $cols->count() }}</span>
            </div>

            {{-- Candidate cards --}}
            @foreach($cols as $candidate)
            <div class="candidate-card p-3 mb-2">
                <div class="fw-semibold text-truncate mb-1">{{ $candidate->full_name }}</div>
                @if($candidate->phone)
                    <div class="small text-muted mb-1">
                        <i class="ri-phone-line me-1"></i>{{ $candidate->phone }}
                    </div>
                @endif
                @if($candidate->current_company)
                    <div class="small text-muted mb-2 text-truncate">
                        <i class="ri-building-line me-1"></i>{{ $candidate->current_company }}
                    </div>
                @endif
                @if($candidate->expected_salary)
                    <div class="small text-muted mb-2">
                        <i class="ri-money-dollar-circle-line me-1"></i>{{ number_format($candidate->expected_salary, 0, ',', '.') }} ₫
                    </div>
                @endif

                {{-- Quick stage actions --}}
                <div class="d-flex gap-1 flex-wrap mt-2 pt-2 border-top">
                    @foreach($stageOptions as $nextStage => $nsc)
                        @if($nextStage !== $stage)
                        <form method="POST" action="{{ route('admin.recruitment.candidates.stage', $candidate) }}" class="d-inline">
                            @csrf @method('PATCH')
                            <input type="hidden" name="stage" value="{{ $nextStage }}">
                            <button type="submit" class="btn btn-xs btn-outline-{{ $nsc['color'] }} py-0 px-1"
                                    style="font-size:0.7rem;"
                                    title="Chuyển sang: {{ $nsc['label'] }}">
                                {{ $nsc['label'] }}
                            </button>
                        </form>
                        @endif
                    @endforeach

                    <a href="{{ route('admin.recruitment.candidates.edit', $candidate) }}"
                       class="btn btn-xs btn-outline-secondary py-0 px-1" style="font-size:0.7rem;">
                        <i class="ri-pencil-line"></i>
                    </a>

                    @if($stage === 'offer')
                    <form method="POST" action="{{ route('admin.recruitment.candidates.hire', $candidate) }}"
                          class="d-inline" onsubmit="return confirm('Tuyển dụng {{ $candidate->full_name }}?')">
                        @csrf
                        <button type="submit" class="btn btn-xs btn-success py-0 px-1" style="font-size:0.7rem;">
                            <i class="ri-user-add-line"></i> Tuyển
                        </button>
                    </form>
                    @endif

                    @if($stage !== 'rejected')
                    <form method="POST" action="{{ route('admin.recruitment.candidates.stage', $candidate) }}"
                          class="d-inline" onsubmit="return confirm('Từ chối ứng viên này?')">
                        @csrf @method('PATCH')
                        <input type="hidden" name="stage" value="rejected">
                        <button type="submit" class="btn btn-xs btn-outline-danger py-0 px-1" style="font-size:0.7rem;">
                            Từ chối
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach

            @if($cols->isEmpty())
            <div class="text-center text-muted py-4 small">Không có ứng viên</div>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection

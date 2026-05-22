@extends('layouts.admin')

@section('title', 'Tin tuyển dụng')
@section('nav-recruitment', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Tin tuyển dụng</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Tuyển dụng</li>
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
    'draft'  => ['label' => 'Bản nháp', 'class' => 'bg-secondary-subtle text-secondary'],
    'open'   => ['label' => 'Đang mở',  'class' => 'bg-success-subtle text-success'],
    'paused' => ['label' => 'Tạm dừng', 'class' => 'bg-warning-subtle text-warning'],
    'closed' => ['label' => 'Đã đóng',  'class' => 'bg-danger-subtle text-danger'],
];
$typeLabels = [
    'full_time' => 'Toàn thời gian',
    'part_time' => 'Bán thời gian',
    'contract'  => 'Hợp đồng',
    'intern'    => 'Thực tập',
];
@endphp

<div class="row">
    <div class="col-12">
        {{-- Filter --}}
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.recruitment.jobs.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1">Trạng thái</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Tất cả trạng thái</option>
                            @foreach($statusConfig as $val => $cfg)
                                <option value="{{ $val }}" @selected(request('status') === $val)>{{ $cfg['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Phòng ban</label>
                        <select name="department_id" class="form-select form-select-sm">
                            <option value="">Tất cả phòng ban</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">
                            <i class="ri-search-line me-1"></i> Lọc
                        </button>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('admin.recruitment.jobs.create') }}" class="btn btn-sm btn-success">
                            <i class="ri-add-line me-1"></i> Tạo tin tuyển dụng
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Table --}}
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Mã</th>
                                <th>Tiêu đề</th>
                                <th>Phòng ban</th>
                                <th>Loại</th>
                                <th class="text-center">Chỉ tiêu</th>
                                <th class="text-center">Ứng viên</th>
                                <th>Deadline</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($postings as $job)
                            <tr>
                                <td><code>{{ $job->code }}</code></td>
                                <td>
                                    <div class="fw-semibold">{{ $job->title }}</div>
                                </td>
                                <td>{{ $job->department?->name ?? '—' }}</td>
                                <td>{{ $typeLabels[$job->employment_type] ?? $job->employment_type }}</td>
                                <td class="text-center">{{ $job->vacancies }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info-subtle text-info">{{ $job->candidates_count }}</span>
                                </td>
                                <td>
                                    @if($job->deadline)
                                        @php
                                            $isExpired = \Carbon\Carbon::parse($job->deadline)->isPast();
                                        @endphp
                                        <span class="{{ $isExpired ? 'text-danger' : 'text-muted' }}">
                                            {{ \Carbon\Carbon::parse($job->deadline)->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @php $sc = $statusConfig[$job->status] ?? ['label' => $job->status, 'class' => 'bg-secondary-subtle text-secondary']; @endphp
                                    <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.recruitment.candidates.board', $job) }}"
                                       class="btn btn-sm btn-outline-info" title="Xem ứng viên">
                                        <i class="ri-kanban-view"></i>
                                    </a>
                                    <a href="{{ route('admin.recruitment.jobs.edit', $job) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="ri-pencil-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.recruitment.jobs.destroy', $job) }}"
                                          class="d-inline" onsubmit="return confirm('Xác nhận xóa tin tuyển dụng này?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">Chưa có tin tuyển dụng nào</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($postings->hasPages())
                <div class="mt-3">
                    {{ $postings->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

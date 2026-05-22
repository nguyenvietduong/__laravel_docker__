@extends('layouts.admin')

@section('title', 'Ứng viên')
@section('nav-recruitment', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Ứng viên</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ứng viên</li>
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
    'applied'    => ['label' => 'Đã nộp',     'class' => 'bg-secondary-subtle text-secondary'],
    'screening'  => ['label' => 'Sàng lọc',   'class' => 'bg-info-subtle text-info'],
    'interview'  => ['label' => 'Phỏng vấn',  'class' => 'bg-warning-subtle text-warning'],
    'offer'      => ['label' => 'Đề xuất',    'class' => 'bg-primary-subtle text-primary'],
    'hired'      => ['label' => 'Đã tuyển',   'class' => 'bg-success-subtle text-success'],
    'rejected'   => ['label' => 'Từ chối',    'class' => 'bg-danger-subtle text-danger'],
];
@endphp

<div class="row">
    <div class="col-12">
        {{-- Filter --}}
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.recruitment.candidates.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1">Giai đoạn</label>
                        <select name="stage" class="form-select form-select-sm">
                            <option value="">Tất cả giai đoạn</option>
                            @foreach($stageConfig as $val => $cfg)
                                <option value="{{ $val }}" @selected(request('stage') === $val)>{{ $cfg['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label mb-1">Vị trí tuyển dụng</label>
                        <select name="job_posting_id" class="form-select form-select-sm">
                            <option value="">Tất cả vị trí</option>
                            @foreach($postings as $posting)
                                <option value="{{ $posting->id }}" @selected(request('job_posting_id') == $posting->id)>
                                    {{ $posting->title }} ({{ $posting->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100">
                            <i class="ri-search-line me-1"></i> Lọc
                        </button>
                    </div>
                    <div class="col-md-3 text-end">
                        <a href="{{ route('admin.recruitment.candidates.create') }}" class="btn btn-sm btn-success">
                            <i class="ri-add-line me-1"></i> Thêm ứng viên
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
                                <th>Họ tên</th>
                                <th>Email</th>
                                <th>SĐT</th>
                                <th>Vị trí ứng tuyển</th>
                                <th class="text-center">Kinh nghiệm</th>
                                <th class="text-end">Lương kỳ vọng</th>
                                <th class="text-center">Giai đoạn</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($candidates as $candidate)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $candidate->full_name }}</div>
                                    @if($candidate->current_company)
                                        <small class="text-muted">{{ $candidate->current_position }} @ {{ $candidate->current_company }}</small>
                                    @endif
                                </td>
                                <td>{{ $candidate->email ?? '—' }}</td>
                                <td>{{ $candidate->phone ?? '—' }}</td>
                                <td>
                                    <div class="small">{{ $candidate->jobPosting?->title ?? '—' }}</div>
                                    @if($candidate->jobPosting)
                                        <small class="text-muted">{{ $candidate->jobPosting->code }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $candidate->years_of_experience !== null ? $candidate->years_of_experience . ' năm' : '—' }}
                                </td>
                                <td class="text-end">
                                    {{ $candidate->expected_salary ? number_format($candidate->expected_salary, 0, ',', '.') . ' ₫' : '—' }}
                                </td>
                                <td class="text-center">
                                    @php $sc = $stageConfig[$candidate->stage] ?? ['label' => $candidate->stage, 'class' => 'bg-secondary-subtle text-secondary']; @endphp
                                    <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="d-flex gap-1 justify-content-end">
                                        <a href="{{ route('admin.recruitment.candidates.edit', $candidate) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="ri-pencil-line"></i>
                                        </a>

                                        @if($candidate->stage === 'offer')
                                        <form method="POST" action="{{ route('admin.recruitment.candidates.hire', $candidate) }}"
                                              class="d-inline" onsubmit="return confirm('Chuyển ứng viên này thành nhân viên chính thức?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success" title="Tuyển dụng">
                                                <i class="ri-user-add-line"></i>
                                            </button>
                                        </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.recruitment.candidates.destroy', $candidate) }}"
                                              class="d-inline" onsubmit="return confirm('Xác nhận xóa ứng viên này?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="ri-delete-bin-line"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Chưa có ứng viên nào</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($candidates->hasPages())
                <div class="mt-3">
                    {{ $candidates->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

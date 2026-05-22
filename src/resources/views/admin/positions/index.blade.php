@extends('layouts.admin')

@section('title', 'Vị trí công việc')
@section('nav-positions', 'active')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Vị trí công việc</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Vị trí công việc</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@php
$levelLabels = [
    1 => ['label' => 'Nhân viên', 'class' => 'bg-secondary-subtle text-secondary'],
    2 => ['label' => 'Senior',    'class' => 'bg-info-subtle text-info'],
    3 => ['label' => 'Lead',      'class' => 'bg-primary-subtle text-primary'],
    4 => ['label' => 'Manager',   'class' => 'bg-warning-subtle text-warning'],
    5 => ['label' => 'Director',  'class' => 'bg-danger-subtle text-danger'],
];
@endphp

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Danh sách vị trí</h5>
                <a href="{{ route('admin.positions.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Thêm vị trí
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Tên vị trí</th>
                                <th>Mã</th>
                                <th>Phòng ban</th>
                                <th class="text-center">Cấp độ</th>
                                <th class="text-center">Số NV</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center" style="width:120px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($positions as $position)
                            <tr>
                                <td>{{ $loop->iteration + ($positions->currentPage() - 1) * $positions->perPage() }}</td>
                                <td class="fw-medium">{{ $position->name }}</td>
                                <td>{{ $position->code ? '<code>' . $position->code . '</code>' : '—' }}</td>
                                <td>{{ $position->department?->name ?? '—' }}</td>
                                <td class="text-center">
                                    @if(isset($levelLabels[$position->level]))
                                        <span class="badge {{ $levelLabels[$position->level]['class'] }}">
                                            {{ $levelLabels[$position->level]['label'] }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Level {{ $position->level }}</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info-subtle text-info">{{ $position->employees_count }}</span>
                                </td>
                                <td class="text-center">
                                    @if($position->is_active)
                                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Tạm dừng</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.positions.edit', $position) }}" class="btn btn-sm btn-soft-primary">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.positions.destroy', $position) }}" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa vị trí &quot;{{ $position->name }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    <i class="ri-briefcase-line fs-3 d-block mb-2"></i>
                                    Chưa có vị trí nào. <a href="{{ route('admin.positions.create') }}">Thêm ngay</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($positions->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $positions->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

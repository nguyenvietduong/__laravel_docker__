@extends('layouts.admin')

@section('title', 'Phòng ban')
@section('nav-departments', 'active')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Phòng ban</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Phòng ban</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Danh sách phòng ban</h5>
                <a href="{{ route('admin.departments.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Thêm phòng ban
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Tên phòng ban</th>
                                <th>Mã</th>
                                <th>Phòng ban cha</th>
                                <th class="text-center">Nhân viên</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center" style="width:120px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $department)
                            <tr>
                                <td>{{ $loop->iteration + ($departments->currentPage() - 1) * $departments->perPage() }}</td>
                                <td>
                                    <span class="fw-medium">{{ $department->name }}</span>
                                    @if($department->description)
                                        <div class="text-muted small">{{ Str::limit($department->description, 60) }}</div>
                                    @endif
                                </td>
                                <td><code>{{ $department->code }}</code></td>
                                <td>{{ $department->parent?->name ?? '—' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-info-subtle text-info">{{ $department->employees_count }}</span>
                                </td>
                                <td class="text-center">
                                    @if($department->is_active)
                                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger">Tạm dừng</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-sm btn-soft-primary">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa phòng ban &quot;{{ $department->name }}&quot;?')">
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
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="ri-building-line fs-3 d-block mb-2"></i>
                                    Chưa có phòng ban nào. <a href="{{ route('admin.departments.create') }}">Thêm ngay</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($departments->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $departments->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

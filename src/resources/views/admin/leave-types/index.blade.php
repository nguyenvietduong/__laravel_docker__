@extends('layouts.admin')

@section('title', 'Loại nghỉ phép')
@section('nav-leave', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Loại nghỉ phép</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Loại nghỉ phép</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Danh sách loại nghỉ phép</h5>
                <a href="{{ route('admin.leave-types.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Thêm loại nghỉ phép
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:40px">#</th>
                                <th>Tên</th>
                                <th>Mã</th>
                                <th class="text-center">Ngày/năm</th>
                                <th class="text-center">Có lương</th>
                                <th class="text-center">Cần duyệt</th>
                                <th class="text-center">Nửa ngày</th>
                                <th class="text-center">Màu</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center" style="width:120px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaveTypes as $leaveType)
                            <tr>
                                <td>{{ $leaveType->sort_order ?? $loop->iteration }}</td>
                                <td>
                                    <span class="fw-medium">{{ $leaveType->name }}</span>
                                    @if($leaveType->description)
                                        <div class="text-muted small">{{ Str::limit($leaveType->description, 50) }}</div>
                                    @endif
                                </td>
                                <td><code>{{ $leaveType->code }}</code></td>
                                <td class="text-center">{{ $leaveType->days_per_year }} ngày</td>
                                <td class="text-center">
                                    @if($leaveType->is_paid)
                                        <span class="badge bg-success-subtle text-success">Có lương</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Không lương</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($leaveType->requires_approval)
                                        <i class="ri-check-line text-success fs-5"></i>
                                    @else
                                        <i class="ri-close-line text-muted fs-5"></i>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($leaveType->allow_half_day)
                                        <i class="ri-check-line text-success fs-5"></i>
                                    @else
                                        <i class="ri-close-line text-muted fs-5"></i>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($leaveType->color)
                                        <span class="d-inline-block rounded border" style="width:28px;height:28px;background-color:{{ $leaveType->color }}" title="{{ $leaveType->color }}"></span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($leaveType->is_active)
                                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Tạm dừng</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.leave-types.edit', $leaveType) }}" class="btn btn-sm btn-soft-primary" title="Chỉnh sửa">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.leave-types.destroy', $leaveType) }}" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa loại nghỉ phép &quot;{{ $leaveType->name }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger" title="Xóa">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    <i class="ri-calendar-check-line fs-3 d-block mb-2"></i>
                                    Chưa có loại nghỉ phép nào. <a href="{{ route('admin.leave-types.create') }}">Thêm ngay</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

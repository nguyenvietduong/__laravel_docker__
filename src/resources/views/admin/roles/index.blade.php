@extends('layouts.admin')
@section('title', 'Quản lý Role')
@section('nav-users', 'active')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Quản lý Role & Phân quyền</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Roles</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="card-title mb-0 flex-grow-1">
                        <i class="ri-shield-keyhole-line me-2 text-primary"></i>Danh sách Role
                    </h5>
                    <a href="{{ route('admin.roles.create') }}" class="btn btn-sm btn-primary">
                        <i class="ri-add-line me-1"></i> Thêm Role mới
                    </a>
                </div>

                <div class="card-body">
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="ri-information-line me-2"></i>
                        <strong>Lưu ý:</strong> Role hệ thống <span class="badge bg-danger">system</span> không thể xóa.
                        Khi tạo role mới, cần cập nhật thêm ENUM trong database migration tương ứng.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-nowrap table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th>Tên Role</th>
                                    <th>Hiển thị</th>
                                    <th>Mô tả</th>
                                    <th style="width:80px" class="text-center">Cấp bậc</th>
                                    <th style="width:100px" class="text-center">Số người dùng</th>
                                    <th style="width:80px" class="text-center">Loại</th>
                                    <th style="width:120px" class="text-center">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                <tr>
                                    <td class="text-muted">{{ $loop->iteration }}</td>
                                    <td>
                                        <code class="text-{{ $role->color }}">{{ $role->name }}</code>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $role->color }}-subtle text-{{ $role->color }} fs-12 fw-medium">
                                            {{ $role->display_name }}
                                        </span>
                                    </td>
                                    <td class="text-muted fs-13">{{ $role->description ?? '—' }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-body border">Cấp {{ $role->level }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="fw-semibold">{{ $role->user_count }}</span>
                                        <span class="text-muted fs-12"> người</span>
                                    </td>
                                    <td class="text-center">
                                        @if($role->is_system)
                                            <span class="badge bg-danger-subtle text-danger">System</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Custom</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="{{ route('admin.roles.edit', $role) }}"
                                               class="btn btn-sm btn-soft-primary" title="Chỉnh sửa">
                                                <i class="ri-edit-line"></i>
                                            </a>
                                            @if(!$role->is_system)
                                            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                                  onsubmit="return confirm('Xóa role \"{{ $role->display_name }}\"?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-soft-danger" title="Xóa">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
                                            @else
                                            <button class="btn btn-sm btn-soft-secondary" disabled title="Không thể xóa role hệ thống">
                                                <i class="ri-lock-line"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Chưa có role nào. <a href="{{ route('admin.roles.create') }}">Tạo role đầu tiên</a>.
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

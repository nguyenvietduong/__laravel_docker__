@extends('layouts.admin')

@section('title', 'Ca làm việc')
@section('nav-attendance', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Ca làm việc</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ca làm việc</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Danh sách ca làm việc</h5>
                <a href="{{ route('admin.work-schedules.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Thêm ca làm việc
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tên ca</th>
                                <th>Mã</th>
                                <th class="text-center">Giờ vào</th>
                                <th class="text-center">Giờ ra</th>
                                <th class="text-center">Ngưỡng muộn</th>
                                <th>Ngày làm việc</th>
                                <th class="text-center">Mặc định</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center" style="width:120px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($workSchedules as $schedule)
                            @php
                                $dayLabels = [1 => 'T2', 2 => 'T3', 3 => 'T4', 4 => 'T5', 5 => 'T6', 6 => 'T7', 7 => 'CN'];
                                $workDays  = $schedule->work_days ?? [];
                                $dayStr    = collect($workDays)->map(fn($d) => $dayLabels[$d] ?? $d)->implode(', ');
                            @endphp
                            <tr>
                                <td>
                                    <span class="fw-medium">{{ $schedule->name }}</span>
                                    @if($schedule->description)
                                        <div class="text-muted small">{{ Str::limit($schedule->description, 50) }}</div>
                                    @endif
                                </td>
                                <td><code>{{ $schedule->code }}</code></td>
                                <td class="text-center">{{ $schedule->check_in_time }}</td>
                                <td class="text-center">{{ $schedule->check_out_time }}</td>
                                <td class="text-center">{{ $schedule->late_threshold_minutes ?? 0 }} phút</td>
                                <td>{{ $dayStr ?: '—' }}</td>
                                <td class="text-center">
                                    @if($schedule->is_default)
                                        <span class="badge bg-warning text-dark">Mặc định</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($schedule->is_active)
                                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Tạm dừng</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.work-schedules.edit', $schedule) }}" class="btn btn-sm btn-soft-primary" title="Chỉnh sửa">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.work-schedules.destroy', $schedule) }}" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa ca &quot;{{ $schedule->name }}&quot;?')">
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
                                <td colspan="9" class="text-center py-4 text-muted">
                                    <i class="ri-time-line fs-3 d-block mb-2"></i>
                                    Chưa có ca làm việc nào. <a href="{{ route('admin.work-schedules.create') }}">Thêm ngay</a>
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

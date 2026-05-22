@extends('layouts.admin')

@section('title', 'Đơn xin nghỉ phép')
@section('nav-leave', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Đơn xin nghỉ phép</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Đơn xin nghỉ</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">
                    @if(auth()->user()->isManagerOrAbove())
                        Tất cả đơn xin nghỉ
                    @else
                        Đơn xin nghỉ của tôi
                    @endif
                </h5>
                <a href="{{ route('admin.leave-requests.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Nộp đơn
                </a>
            </div>

            @if(auth()->user()->isManagerOrAbove())
            <div class="card-body border-bottom pb-3">
                <form method="GET" action="{{ route('admin.leave-requests.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1">Trạng thái</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">-- Tất cả --</option>
                            <option value="pending" @selected(request('status') === 'pending')>Chờ duyệt</option>
                            <option value="approved" @selected(request('status') === 'approved')>Đã duyệt</option>
                            <option value="rejected" @selected(request('status') === 'rejected')>Từ chối</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Đã hủy</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Loại nghỉ phép</label>
                        <select name="leave_type_id" class="form-select form-select-sm">
                            <option value="">-- Tất cả --</option>
                            @foreach($leaveTypes as $lt)
                                <option value="{{ $lt->id }}" @selected(request('leave_type_id') == $lt->id)>{{ $lt->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Từ ngày</label>
                        <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Đến ngày</label>
                        <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-secondary btn-sm w-100">
                            <i class="ri-search-line me-1"></i> Lọc
                        </button>
                    </div>
                </form>
            </div>
            @endif

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                @if(auth()->user()->isManagerOrAbove())
                                    <th>Nhân viên</th>
                                @endif
                                <th>Loại phép</th>
                                <th class="text-center">Từ ngày</th>
                                <th class="text-center">Đến ngày</th>
                                <th class="text-center">Số ngày</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-center">Ngày nộp</th>
                                <th class="text-center" style="width:80px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($leaveRequests as $lr)
                            @php
                                $statusColors = [
                                    'pending'   => 'warning',
                                    'approved'  => 'success',
                                    'rejected'  => 'danger',
                                    'cancelled' => 'secondary',
                                ];
                                $statusLabels = [
                                    'pending'   => 'Chờ duyệt',
                                    'approved'  => 'Đã duyệt',
                                    'rejected'  => 'Từ chối',
                                    'cancelled' => 'Đã hủy',
                                ];
                                $myEmployee = auth()->user()->employee;
                                $isOwn      = $myEmployee && $lr->employee_id === $myEmployee->id;
                            @endphp
                            <tr>
                                @if(auth()->user()->isManagerOrAbove())
                                    <td>
                                        <span class="fw-medium">{{ $lr->employee->full_name ?? '—' }}</span>
                                        @if($lr->employee->department)
                                            <div class="text-muted small">{{ $lr->employee->department->name }}</div>
                                        @endif
                                    </td>
                                @endif
                                <td>{{ $lr->leaveType->name ?? '—' }}</td>
                                <td class="text-center">{{ $lr->start_date->format('d/m/Y') }}</td>
                                <td class="text-center">{{ $lr->end_date->format('d/m/Y') }}</td>
                                <td class="text-center">{{ $lr->total_days }}</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $statusColors[$lr->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$lr->status] ?? $lr->status }}
                                    </span>
                                </td>
                                <td class="text-center text-muted small">{{ $lr->created_at->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    @if($isOwn && $lr->status === 'pending')
                                        <form method="POST" action="{{ route('admin.leave-requests.destroy', $lr) }}" class="d-inline"
                                              onsubmit="return confirm('Bạn có chắc muốn hủy đơn xin nghỉ này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-soft-danger" title="Hủy đơn">
                                                <i class="ri-close-circle-line"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ auth()->user()->isManagerOrAbove() ? 8 : 7 }}" class="text-center py-4 text-muted">
                                    <i class="ri-calendar-check-line fs-3 d-block mb-2"></i>
                                    Không có đơn xin nghỉ nào.
                                    <a href="{{ route('admin.leave-requests.create') }}">Nộp đơn ngay</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($leaveRequests->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $leaveRequests->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

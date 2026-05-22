@extends('layouts.admin')

@section('title', 'Nhân viên')
@section('nav-employees', 'active')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Nhân viên</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Nhân viên</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@php
$statusConfig = [
    'active'      => ['label' => 'Đang làm',  'class' => 'bg-success-subtle text-success'],
    'probation'   => ['label' => 'Thử việc',  'class' => 'bg-warning-subtle text-warning'],
    'on_leave'    => ['label' => 'Nghỉ phép', 'class' => 'bg-info-subtle text-info'],
    'resigned'    => ['label' => 'Đã nghỉ',   'class' => 'bg-secondary-subtle text-secondary'],
    'terminated'  => ['label' => 'Đã chấm dứt','class' => 'bg-danger-subtle text-danger'],
];
$contractLabels = [
    'full_time'  => 'Toàn thời gian',
    'part_time'  => 'Bán thời gian',
    'probation'  => 'Thử việc',
    'contract'   => 'Hợp đồng',
    'intern'     => 'Thực tập',
];
@endphp

<div class="row">
    <div class="col-12">
        {{-- Filter bar --}}
        <div class="card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.employees.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1">Tìm kiếm</label>
                        <input type="text" name="search" class="form-control form-control-sm"
                               placeholder="Tên, mã, email..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Phòng ban</label>
                        <select name="department_id" class="form-select form-select-sm">
                            <option value="">Tất cả phòng ban</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Trạng thái</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Tất cả</option>
                            @foreach($statusConfig as $val => $cfg)
                                <option value="{{ $val }}" @selected(request('status') == $val)>{{ $cfg['label'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label mb-1">Loại hợp đồng</label>
                        <select name="contract_type" class="form-select form-select-sm">
                            <option value="">Tất cả</option>
                            @foreach($contractLabels as $val => $label)
                                <option value="{{ $val }}" @selected(request('contract_type') == $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm w-100">
                            <i class="ri-search-line"></i> Lọc
                        </button>
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-soft-secondary btn-sm">
                            <i class="ri-refresh-line"></i>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Employee table --}}
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">
                    Danh sách nhân viên
                    <span class="badge bg-secondary-subtle text-secondary ms-1">{{ $employees->total() }}</span>
                </h5>
                <a href="{{ route('admin.employees.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Thêm nhân viên
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Mã</th>
                                <th>Họ tên</th>
                                <th>Phòng ban</th>
                                <th>Vị trí</th>
                                <th>Loại HĐ</th>
                                <th class="text-center">Trạng thái</th>
                                <th>Ngày vào</th>
                                <th class="text-center" style="width:130px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($employees as $employee)
                            <tr>
                                <td>{{ $loop->iteration + ($employees->currentPage() - 1) * $employees->perPage() }}</td>
                                <td><code class="text-primary fw-medium">{{ $employee->code }}</code></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm flex-shrink-0">
                                            <span class="avatar-title rounded-circle bg-primary-subtle text-primary fw-semibold">
                                                {{ strtoupper(mb_substr($employee->full_name, 0, 1)) }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="fw-medium">{{ $employee->full_name }}</span>
                                            @if($employee->company_email)
                                                <div class="text-muted small">{{ $employee->company_email }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $employee->department?->name ?? '—' }}</td>
                                <td>{{ $employee->position?->name ?? '—' }}</td>
                                <td>{{ $contractLabels[$employee->contract_type] ?? '—' }}</td>
                                <td class="text-center">
                                    @php $sc = $statusConfig[$employee->status] ?? ['label' => $employee->status, 'class' => 'bg-secondary-subtle text-secondary']; @endphp
                                    <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                                </td>
                                <td>{{ $employee->join_date?->format('d/m/Y') ?? '—' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-sm btn-soft-info" title="Xem">
                                        <i class="ri-eye-line"></i>
                                    </a>
                                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-sm btn-soft-primary" title="Sửa">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.employees.destroy', $employee) }}" class="d-inline"
                                          onsubmit="return confirm('Xóa nhân viên &quot;{{ $employee->full_name }}&quot;?')">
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
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="ri-team-line fs-2 d-block mb-2"></i>
                                    Không tìm thấy nhân viên nào.
                                    @if(!request()->hasAny(['search','department_id','status','contract_type']))
                                        <a href="{{ route('admin.employees.create') }}">Thêm nhân viên đầu tiên</a>
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($employees->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $employees->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

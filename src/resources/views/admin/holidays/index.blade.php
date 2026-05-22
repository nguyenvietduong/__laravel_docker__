@extends('layouts.admin')

@section('title', 'Ngày nghỉ lễ')
@section('nav-attendance', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Ngày nghỉ lễ</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Ngày nghỉ lễ</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Danh sách ngày nghỉ</h5>
                <a href="{{ route('admin.holidays.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Thêm ngày nghỉ
                </a>
            </div>

            <div class="card-body border-bottom pb-3">
                <form method="GET" action="{{ route('admin.holidays.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label mb-1">Năm</label>
                        <select name="year" class="form-select form-select-sm">
                            @for($y = now()->year + 1; $y >= now()->year - 2; $y--)
                                <option value="{{ $y }}" @selected(request('year', now()->year) == $y)>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-secondary btn-sm w-100">
                            <i class="ri-search-line me-1"></i> Lọc
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tên ngày nghỉ</th>
                                <th>Ngày</th>
                                <th class="text-center">Loại</th>
                                <th class="text-center">Hàng năm</th>
                                <th>Ghi chú</th>
                                <th class="text-center" style="width:120px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($holidays as $holiday)
                            <tr>
                                <td class="fw-medium">{{ $holiday->name }}</td>
                                <td>{{ $holiday->date->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    @if($holiday->type === 'national')
                                        <span class="badge bg-danger-subtle text-danger">Quốc gia</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info">Công ty</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($holiday->is_recurring)
                                        <i class="ri-check-line text-success fs-5"></i>
                                    @else
                                        <i class="ri-close-line text-muted fs-5"></i>
                                    @endif
                                </td>
                                <td class="text-muted small">{{ $holiday->note ?? '—' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.holidays.edit', $holiday) }}" class="btn btn-sm btn-soft-primary" title="Chỉnh sửa">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.holidays.destroy', $holiday) }}" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa ngày nghỉ &quot;{{ $holiday->name }}&quot;?')">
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
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="ri-calendar-line fs-3 d-block mb-2"></i>
                                    Chưa có ngày nghỉ nào. <a href="{{ route('admin.holidays.create') }}">Thêm ngay</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($holidays->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $holidays->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

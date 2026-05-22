@extends('layouts.admin')

@section('title', 'Mẫu đánh giá KPI')
@section('nav-kpi', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Mẫu đánh giá KPI</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Mẫu KPI</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Danh sách mẫu KPI</h5>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreateReview">
                        <i class="ri-add-circle-line me-1"></i> Tạo đánh giá
                    </button>
                    <a href="{{ route('admin.kpi.templates.create') }}" class="btn btn-primary btn-sm">
                        <i class="ri-add-line me-1"></i> Tạo mẫu KPI
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-nowrap align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tên mẫu</th>
                                <th>Phòng ban</th>
                                <th class="text-center">Số tiêu chí</th>
                                <th class="text-center">Mặc định</th>
                                <th class="text-center">Trạng thái</th>
                                <th class="text-end">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($templates as $template)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $template->name }}</div>
                                    @if($template->description)
                                        <small class="text-muted">{{ Str::limit($template->description, 60) }}</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $template->department?->name ?? '<span class="text-muted fst-italic">Tất cả</span>' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info-subtle text-info">{{ $template->criteria->count() }}</span>
                                </td>
                                <td class="text-center">
                                    @if($template->is_default)
                                        <span class="badge bg-primary">Mặc định</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($template->is_active)
                                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Tắt</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.kpi.templates.edit', $template) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="ri-pencil-line"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.kpi.templates.destroy', $template) }}" class="d-inline"
                                          onsubmit="return confirm('Xác nhận xóa mẫu KPI này?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Chưa có mẫu KPI nào</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal tạo đánh giá --}}
<div class="modal fade" id="modalCreateReview" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.kpi.reviews.create') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tạo đánh giá KPI</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nhân viên <span class="text-danger">*</span></label>
                        <select name="employee_id" class="form-select" required>
                            <option value="">-- Chọn nhân viên --</option>
                            @foreach(\App\Models\Employee::where('status', 'active')->orWhere('status', 'probation')->orderBy('full_name')->get() as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->full_name }} ({{ $emp->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mẫu KPI <span class="text-danger">*</span></label>
                        <select name="kpi_template_id" class="form-select" required>
                            <option value="">-- Chọn mẫu --</option>
                            @foreach($templates->where('is_active', true) as $tpl)
                                <option value="{{ $tpl->id }}">{{ $tpl->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kỳ đánh giá <span class="text-danger">*</span></label>
                        <select name="period" class="form-select" required>
                            <option value="monthly">Hàng tháng</option>
                            <option value="quarterly" selected>Hàng quý</option>
                            <option value="yearly">Hàng năm</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Giá trị kỳ <span class="text-danger">*</span></label>
                        <input type="text" name="period_value" class="form-control" placeholder="VD: 2026-Q1, 2026-01, 2026" required>
                        <div class="form-text">Ví dụ: 2026-Q1 (quý), 2026-05 (tháng), 2026 (năm)</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary">Tạo đánh giá</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

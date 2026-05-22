@extends('layouts.admin')

@section('title', 'Tạo mẫu KPI')
@section('nav-kpi', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Tạo mẫu KPI</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.kpi.templates.index') }}">Mẫu KPI</a></li>
                    <li class="breadcrumb-item active">Tạo mới</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('admin.kpi.templates.store') }}">
@csrf

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Thông tin chung</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Tên mẫu <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Phòng ban áp dụng</label>
                    <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                        <option value="">— Tất cả phòng ban —</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" @selected(old('department_id') == $dept->id)>
                                {{ $dept->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="mb-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_default" value="1"
                               id="is_default" @checked(old('is_default'))>
                        <label class="form-check-label" for="is_default">Đặt làm mẫu mặc định</label>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                               id="is_active" @checked(old('is_active', true))>
                        <label class="form-check-label" for="is_active">Kích hoạt</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Tiêu chí đánh giá</h5>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted small">Tổng trọng số: <strong id="total-weight">100</strong>%</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="addCriteriaRow()">
                        <i class="ri-add-line"></i> Thêm tiêu chí
                    </button>
                </div>
            </div>
            <div class="card-body">
                @error('criteria')
                    <div class="alert alert-danger py-2">{{ $message }}</div>
                @enderror

                <div id="criteria-container">
                    @php
                        $defaultCriteria = old('criteria', [
                            ['name' => 'Hoàn thành công việc', 'weight' => 40, 'description' => ''],
                            ['name' => 'Thái độ & Kỷ luật',   'weight' => 20, 'description' => ''],
                            ['name' => 'Sáng kiến & Cải tiến', 'weight' => 20, 'description' => ''],
                            ['name' => 'Teamwork',              'weight' => 20, 'description' => ''],
                        ]);
                    @endphp

                    @foreach($defaultCriteria as $i => $c)
                    <div class="criteria-row border rounded p-3 mb-3" id="row-{{ $i }}">
                        <div class="row g-2 align-items-start">
                            <div class="col-md-5">
                                <label class="form-label small fw-semibold">Tên tiêu chí <span class="text-danger">*</span></label>
                                <input type="text" name="criteria[{{ $i }}][name]" class="form-control form-control-sm"
                                       value="{{ $c['name'] ?? '' }}" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small fw-semibold">Trọng số (%) <span class="text-danger">*</span></label>
                                <input type="number" name="criteria[{{ $i }}][weight]" class="form-control form-control-sm weight-input"
                                       value="{{ $c['weight'] ?? 0 }}" min="1" max="100" required onchange="updateTotal()">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold">Mô tả</label>
                                <input type="text" name="criteria[{{ $i }}][description]" class="form-control form-control-sm"
                                       value="{{ $c['description'] ?? '' }}">
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeCriteriaRow('row-{{ $i }}')">
                                    <i class="ri-delete-bin-line"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div id="total-weight-alert" class="alert alert-warning py-2 d-none">
                    Tổng trọng số chưa bằng 100%. Vui lòng điều chỉnh lại.
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('admin.kpi.templates.index') }}" class="btn btn-light">Hủy</a>
            <button type="submit" class="btn btn-primary">
                <i class="ri-save-line me-1"></i> Tạo mẫu KPI
            </button>
        </div>
    </div>
</div>

</form>
@endsection

@section('scripts')
<script>
let rowCount = {{ count($defaultCriteria) }};

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.weight-input').forEach(input => {
        total += parseFloat(input.value) || 0;
    });
    document.getElementById('total-weight').textContent = total;
    const alert = document.getElementById('total-weight-alert');
    if (Math.abs(total - 100) > 0.01) {
        alert.classList.remove('d-none');
        document.getElementById('total-weight').classList.add('text-danger');
    } else {
        alert.classList.add('d-none');
        document.getElementById('total-weight').classList.remove('text-danger');
    }
}

function addCriteriaRow() {
    const idx = rowCount++;
    const container = document.getElementById('criteria-container');
    const div = document.createElement('div');
    div.className = 'criteria-row border rounded p-3 mb-3';
    div.id = 'row-' + idx;
    div.innerHTML = `
        <div class="row g-2 align-items-start">
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Tên tiêu chí <span class="text-danger">*</span></label>
                <input type="text" name="criteria[${idx}][name]" class="form-control form-control-sm" required>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold">Trọng số (%) <span class="text-danger">*</span></label>
                <input type="number" name="criteria[${idx}][weight]" class="form-control form-control-sm weight-input"
                       value="0" min="1" max="100" required onchange="updateTotal()">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Mô tả</label>
                <input type="text" name="criteria[${idx}][description]" class="form-control form-control-sm">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeCriteriaRow('row-${idx}')">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(div);
}

function removeCriteriaRow(id) {
    const row = document.getElementById(id);
    if (document.querySelectorAll('.criteria-row').length <= 1) {
        alert('Phải có ít nhất 1 tiêu chí.');
        return;
    }
    row.remove();
    updateTotal();
}

updateTotal();
</script>
@endsection

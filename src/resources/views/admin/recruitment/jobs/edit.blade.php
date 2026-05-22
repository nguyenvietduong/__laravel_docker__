@extends('layouts.admin')

@section('title', 'Chỉnh sửa tin tuyển dụng')
@section('nav-recruitment', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chỉnh sửa tin tuyển dụng</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.recruitment.jobs.index') }}">Tuyển dụng</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa</li>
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

<form method="POST" action="{{ route('admin.recruitment.jobs.update', $job) }}">
@csrf @method('PUT')

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Thông tin tuyển dụng</h5>
                <code class="text-muted">{{ $job->code }}</code>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Tiêu đề vị trí <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $job->title) }}" required>
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Phòng ban</label>
                        <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                            <option value="">— Không xác định —</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" @selected(old('department_id', $job->department_id) == $dept->id)>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                        @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Loại hình <span class="text-danger">*</span></label>
                        <select name="employment_type" class="form-select @error('employment_type') is-invalid @enderror" required>
                            <option value="full_time" @selected(old('employment_type',$job->employment_type)==='full_time')>Toàn thời gian</option>
                            <option value="part_time" @selected(old('employment_type',$job->employment_type)==='part_time')>Bán thời gian</option>
                            <option value="contract"  @selected(old('employment_type',$job->employment_type)==='contract')>Hợp đồng</option>
                            <option value="intern"    @selected(old('employment_type',$job->employment_type)==='intern')>Thực tập</option>
                        </select>
                        @error('employment_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Số lượng tuyển <span class="text-danger">*</span></label>
                        <input type="number" name="vacancies" class="form-control @error('vacancies') is-invalid @enderror"
                               value="{{ old('vacancies', $job->vacancies) }}" min="1" required>
                        @error('vacancies')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Mô tả công việc</label>
                    <textarea name="description" class="form-control" rows="5">{{ old('description', $job->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Yêu cầu ứng viên</label>
                    <textarea name="requirements" class="form-control" rows="4">{{ old('requirements', $job->requirements) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Quyền lợi</label>
                    <textarea name="benefits" class="form-control" rows="4">{{ old('benefits', $job->benefits) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Lương & Thời gian</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Lương tối thiểu (VNĐ)</label>
                    <input type="number" name="salary_min" class="form-control"
                           value="{{ old('salary_min', $job->salary_min) }}" min="0" step="100000">
                </div>
                <div class="mb-3">
                    <label class="form-label">Lương tối đa (VNĐ)</label>
                    <input type="number" name="salary_max" class="form-control"
                           value="{{ old('salary_max', $job->salary_max) }}" min="0" step="100000">
                </div>
                <div class="mb-3">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="salary_negotiable" value="1"
                               id="salary_negotiable" @checked(old('salary_negotiable', $job->salary_negotiable))>
                        <label class="form-check-label" for="salary_negotiable">Lương thỏa thuận</label>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Ngày mở tuyển</label>
                    <input type="date" name="open_date" class="form-control"
                           value="{{ old('open_date', $job->open_date?->format('Y-m-d')) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Hạn nộp hồ sơ</label>
                    <input type="date" name="deadline" class="form-control"
                           value="{{ old('deadline', $job->deadline?->format('Y-m-d')) }}">
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="draft"  @selected(old('status',$job->status)==='draft')>Bản nháp</option>
                        <option value="open"   @selected(old('status',$job->status)==='open')>Đang mở</option>
                        <option value="paused" @selected(old('status',$job->status)==='paused')>Tạm dừng</option>
                        <option value="closed" @selected(old('status',$job->status)==='closed')>Đã đóng</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.recruitment.jobs.index') }}" class="btn btn-light flex-grow-1">Hủy</a>
            <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="ri-save-line me-1"></i> Cập nhật
            </button>
        </div>
    </div>
</div>

</form>
@endsection

@extends('layouts.admin')

@section('title', 'Thêm ứng viên')
@section('nav-recruitment', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Thêm ứng viên</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.recruitment.candidates.index') }}">Ứng viên</a></li>
                    <li class="breadcrumb-item active">Thêm mới</li>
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

<form method="POST" action="{{ route('admin.recruitment.candidates.store') }}" enctype="multipart/form-data">
@csrf

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Thông tin ứng viên</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Vị trí ứng tuyển <span class="text-danger">*</span></label>
                    <select name="job_posting_id" class="form-select @error('job_posting_id') is-invalid @enderror" required>
                        <option value="">— Chọn vị trí —</option>
                        @foreach($postings as $posting)
                            <option value="{{ $posting->id }}"
                                    @selected(old('job_posting_id', request('job_id')) == $posting->id)>
                                {{ $posting->title }} ({{ $posting->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('job_posting_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                               value="{{ old('full_name') }}" required>
                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lương kỳ vọng (VNĐ)</label>
                        <input type="number" name="expected_salary" class="form-control"
                               value="{{ old('expected_salary') }}" min="0" step="100000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vị trí hiện tại</label>
                        <input type="text" name="current_position" class="form-control" value="{{ old('current_position') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Công ty hiện tại</label>
                        <input type="text" name="current_company" class="form-control" value="{{ old('current_company') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Số năm kinh nghiệm</label>
                        <input type="number" name="years_of_experience" class="form-control"
                               value="{{ old('years_of_experience') }}" min="0">
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Ghi chú</label>
                    <textarea name="note" class="form-control" rows="3">{{ old('note') }}</textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">CV / Hồ sơ</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Tải lên CV</label>
                    <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
                    <div class="form-text">Chấp nhận: PDF, DOC, DOCX. Tối đa 10MB.</div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.recruitment.candidates.index') }}" class="btn btn-light flex-grow-1">Hủy</a>
            <button type="submit" class="btn btn-primary flex-grow-1">
                <i class="ri-save-line me-1"></i> Thêm ứng viên
            </button>
        </div>
    </div>
</div>

</form>
@endsection

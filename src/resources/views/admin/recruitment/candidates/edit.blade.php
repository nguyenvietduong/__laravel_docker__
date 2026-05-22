@extends('layouts.admin')

@section('title', 'Chỉnh sửa ứng viên')
@section('nav-recruitment', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chỉnh sửa ứng viên</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.recruitment.candidates.index') }}">Ứng viên</a></li>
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

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('admin.recruitment.candidates.update', $candidate) }}">
@csrf @method('PUT')

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Thông tin ứng viên</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Vị trí ứng tuyển</label>
                    <input type="text" class="form-control" readonly
                           value="{{ $candidate->jobPosting?->title }} ({{ $candidate->jobPosting?->code }})">
                    <div class="form-text">Không thể thay đổi vị trí ứng tuyển sau khi tạo.</div>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                               value="{{ old('full_name', $candidate->full_name) }}" required>
                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $candidate->email) }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $candidate->phone) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lương kỳ vọng (VNĐ)</label>
                        <input type="number" name="expected_salary" class="form-control"
                               value="{{ old('expected_salary', $candidate->expected_salary) }}" min="0" step="100000">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Vị trí hiện tại</label>
                        <input type="text" name="current_position" class="form-control"
                               value="{{ old('current_position', $candidate->current_position) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Công ty hiện tại</label>
                        <input type="text" name="current_company" class="form-control"
                               value="{{ old('current_company', $candidate->current_company) }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Số năm kinh nghiệm</label>
                        <input type="number" name="years_of_experience" class="form-control"
                               value="{{ old('years_of_experience', $candidate->years_of_experience) }}" min="0">
                    </div>
                </div>

                <div class="mb-3 mt-3">
                    <label class="form-label">Ghi chú</label>
                    <textarea name="note" class="form-control" rows="3">{{ old('note', $candidate->note) }}</textarea>
                </div>

                @if($candidate->cv_filename)
                <div class="mb-3">
                    <label class="form-label">CV hiện tại</label>
                    <div class="d-flex align-items-center gap-2 p-2 bg-light rounded">
                        <i class="ri-file-pdf-line text-danger fs-18"></i>
                        <span class="small">{{ $candidate->cv_filename }}</span>
                        <a href="{{ Storage::url($candidate->cv_path) }}" target="_blank"
                           class="btn btn-xs btn-outline-primary ms-auto">
                            <i class="ri-download-line"></i> Tải xuống
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Trạng thái & Offer</h5></div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Giai đoạn <span class="text-danger">*</span></label>
                    <select name="stage" class="form-select @error('stage') is-invalid @enderror" required>
                        <option value="applied"   @selected(old('stage',$candidate->stage)==='applied')>Đã nộp</option>
                        <option value="screening" @selected(old('stage',$candidate->stage)==='screening')>Sàng lọc</option>
                        <option value="interview" @selected(old('stage',$candidate->stage)==='interview')>Phỏng vấn</option>
                        <option value="offer"     @selected(old('stage',$candidate->stage)==='offer')>Đề xuất</option>
                        <option value="hired"     @selected(old('stage',$candidate->stage)==='hired')>Đã tuyển</option>
                        <option value="rejected"  @selected(old('stage',$candidate->stage)==='rejected')>Từ chối</option>
                    </select>
                    @error('stage')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lương đề xuất (VNĐ)</label>
                    <input type="number" name="offer_salary" class="form-control"
                           value="{{ old('offer_salary', $candidate->offer_salary) }}" min="0" step="100000">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngày dự kiến vào làm</label>
                    <input type="date" name="expected_join_date" class="form-control"
                           value="{{ old('expected_join_date', $candidate->expected_join_date?->format('Y-m-d')) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Lý do từ chối</label>
                    <textarea name="rejection_reason" class="form-control" rows="3"
                              maxlength="500">{{ old('rejection_reason', $candidate->rejection_reason) }}</textarea>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 flex-column">
            <button type="submit" class="btn btn-primary">
                <i class="ri-save-line me-1"></i> Cập nhật
            </button>

            @if($candidate->stage === 'offer')
            <form method="POST" action="{{ route('admin.recruitment.candidates.hire', $candidate) }}"
                  onsubmit="return confirm('Chuyển {{ $candidate->full_name }} thành nhân viên chính thức?')">
                @csrf
                <button type="submit" class="btn btn-success w-100">
                    <i class="ri-user-add-line me-1"></i> Chuyển thành nhân viên
                </button>
            </form>
            @endif

            <a href="{{ route('admin.recruitment.candidates.index') }}" class="btn btn-light">
                <i class="ri-arrow-left-line me-1"></i> Quay lại
            </a>
        </div>
    </div>
</div>

</form>
@endsection

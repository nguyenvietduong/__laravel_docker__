@extends('layouts.admin')

@section('title', 'Sửa nhân viên')
@section('nav-employees', 'active')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Sửa nhân viên</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.employees.index') }}">Nhân viên</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.employees.show', $employee) }}">{{ $employee->code }}</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.employees.update', $employee) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Chỉnh sửa:
                    <span class="text-primary">{{ $employee->full_name }}</span>
                    <code class="ms-2 text-secondary">{{ $employee->code }}</code>
                </h5>
            </div>
            <div class="card-body">

                {{-- Tabs nav --}}
                <ul class="nav nav-tabs nav-tabs-custom mb-4" id="employeeTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active @if($errors->hasAny(['full_name','date_of_birth','gender','phone','personal_email','company_email','address','temporary_address','id_card','avatar'])) text-danger @endif"
                           id="tab-personal" data-bs-toggle="tab" href="#pane-personal" role="tab">
                            <i class="ri-user-line me-1"></i> Thông tin cá nhân
                            @if($errors->hasAny(['full_name','date_of_birth','gender','phone','personal_email','company_email','address','temporary_address','id_card','avatar']))
                                <span class="badge bg-danger rounded-pill ms-1">!</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if($errors->hasAny(['department_id','position_id','manager_id','join_date','probation_end_date','contract_end_date','contract_type','status','note'])) text-danger @endif"
                           id="tab-work" data-bs-toggle="tab" href="#pane-work" role="tab">
                            <i class="ri-briefcase-line me-1"></i> Công việc
                            @if($errors->hasAny(['department_id','position_id','manager_id','join_date','probation_end_date','contract_end_date','contract_type','status','note']))
                                <span class="badge bg-danger rounded-pill ms-1">!</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if($errors->hasAny(['base_salary','allowances','bank_account','bank_name','bank_branch','tax_code','social_insurance_code','dependants'])) text-danger @endif"
                           id="tab-finance" data-bs-toggle="tab" href="#pane-finance" role="tab">
                            <i class="ri-money-dollar-circle-line me-1"></i> Tài chính
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if($errors->hasAny(['emergency_contact_name','emergency_contact_phone','emergency_contact_relation'])) text-danger @endif"
                           id="tab-emergency" data-bs-toggle="tab" href="#pane-emergency" role="tab">
                            <i class="ri-heart-pulse-line me-1"></i> Khẩn cấp
                        </a>
                    </li>
                </ul>

                <div class="tab-content">

                    {{-- Tab 1: Personal --}}
                    <div class="tab-pane fade show active" id="pane-personal" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name', $employee->full_name) }}" required>
                                @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Ngày sinh</label>
                                <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror"
                                       value="{{ old('date_of_birth', $employee->date_of_birth?->format('Y-m-d')) }}">
                                @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Giới tính</label>
                                <select name="gender" class="form-select @error('gender') is-invalid @enderror">
                                    <option value="">— Chọn —</option>
                                    <option value="male"   @selected(old('gender', $employee->gender) == 'male')>Nam</option>
                                    <option value="female" @selected(old('gender', $employee->gender) == 'female')>Nữ</option>
                                    <option value="other"  @selected(old('gender', $employee->gender) == 'other')>Khác</option>
                                </select>
                                @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $employee->phone) }}">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Email cá nhân</label>
                                <input type="email" name="personal_email" class="form-control @error('personal_email') is-invalid @enderror"
                                       value="{{ old('personal_email', $employee->personal_email) }}">
                                @error('personal_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Email công ty</label>
                                <input type="email" name="company_email" class="form-control @error('company_email') is-invalid @enderror"
                                       value="{{ old('company_email', $employee->company_email) }}">
                                @error('company_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CCCD / CMND</label>
                                <input type="text" name="id_card" class="form-control @error('id_card') is-invalid @enderror"
                                       value="{{ old('id_card', $employee->id_card) }}">
                                <div class="form-text"><i class="ri-lock-line"></i> Dữ liệu được mã hóa tự động</div>
                                @error('id_card')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Ảnh đại diện</label>
                                @if($employee->avatar)
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($employee->avatar) }}" alt="Avatar" class="rounded" style="height:60px;">
                                        <span class="text-muted small ms-2">Ảnh hiện tại</span>
                                    </div>
                                @endif
                                <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror"
                                       accept="image/*">
                                <div class="form-text">JPG, PNG, GIF — tối đa 2MB. Để trống nếu không muốn thay đổi.</div>
                                @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Địa chỉ thường trú</label>
                                <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                                          rows="2">{{ old('address', $employee->address) }}</textarea>
                                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Địa chỉ tạm trú</label>
                                <textarea name="temporary_address" class="form-control @error('temporary_address') is-invalid @enderror"
                                          rows="2">{{ old('temporary_address', $employee->temporary_address) }}</textarea>
                                @error('temporary_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Tab 2: Work --}}
                    <div class="tab-pane fade" id="pane-work" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Phòng ban</label>
                                <select name="department_id" class="form-select @error('department_id') is-invalid @enderror">
                                    <option value="">— Chọn phòng ban —</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}" @selected(old('department_id', $employee->department_id) == $dept->id)>
                                            {{ $dept->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Vị trí</label>
                                <select name="position_id" class="form-select @error('position_id') is-invalid @enderror">
                                    <option value="">— Chọn vị trí —</option>
                                    @foreach($positions as $pos)
                                        <option value="{{ $pos->id }}" @selected(old('position_id', $employee->position_id) == $pos->id)>
                                            {{ $pos->name }} {{ $pos->department ? '(' . $pos->department->name . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('position_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Quản lý trực tiếp</label>
                                <select name="manager_id" class="form-select @error('manager_id') is-invalid @enderror">
                                    <option value="">— Không có —</option>
                                    @foreach($managers as $mgr)
                                        <option value="{{ $mgr->id }}" @selected(old('manager_id', $employee->manager_id) == $mgr->id)>
                                            {{ $mgr->full_name }} ({{ $mgr->code }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('manager_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Ngày vào làm</label>
                                <input type="date" name="join_date" class="form-control @error('join_date') is-invalid @enderror"
                                       value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}">
                                @error('join_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kết thúc thử việc</label>
                                <input type="date" name="probation_end_date" class="form-control @error('probation_end_date') is-invalid @enderror"
                                       value="{{ old('probation_end_date', $employee->probation_end_date?->format('Y-m-d')) }}">
                                @error('probation_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Kết thúc hợp đồng</label>
                                <input type="date" name="contract_end_date" class="form-control @error('contract_end_date') is-invalid @enderror"
                                       value="{{ old('contract_end_date', $employee->contract_end_date?->format('Y-m-d')) }}">
                                @error('contract_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Loại hợp đồng</label>
                                <select name="contract_type" class="form-select @error('contract_type') is-invalid @enderror">
                                    <option value="">— Chọn —</option>
                                    <option value="full_time"  @selected(old('contract_type', $employee->contract_type) == 'full_time')>Toàn thời gian</option>
                                    <option value="part_time"  @selected(old('contract_type', $employee->contract_type) == 'part_time')>Bán thời gian</option>
                                    <option value="probation"  @selected(old('contract_type', $employee->contract_type) == 'probation')>Thử việc</option>
                                    <option value="contract"   @selected(old('contract_type', $employee->contract_type) == 'contract')>Hợp đồng</option>
                                    <option value="intern"     @selected(old('contract_type', $employee->contract_type) == 'intern')>Thực tập</option>
                                </select>
                                @error('contract_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Trạng thái</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror">
                                    <option value="active"     @selected(old('status', $employee->status) == 'active')>Đang làm</option>
                                    <option value="probation"  @selected(old('status', $employee->status) == 'probation')>Thử việc</option>
                                    <option value="on_leave"   @selected(old('status', $employee->status) == 'on_leave')>Nghỉ phép</option>
                                    <option value="resigned"   @selected(old('status', $employee->status) == 'resigned')>Đã nghỉ</option>
                                    <option value="terminated" @selected(old('status', $employee->status) == 'terminated')>Đã chấm dứt</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ghi chú</label>
                                <textarea name="note" class="form-control @error('note') is-invalid @enderror"
                                          rows="3">{{ old('note', $employee->note) }}</textarea>
                                @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Tab 3: Finance --}}
                    <div class="tab-pane fade" id="pane-finance" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Lương cơ bản</label>
                                <div class="input-group">
                                    <input type="number" name="base_salary" class="form-control @error('base_salary') is-invalid @enderror"
                                           value="{{ old('base_salary', $employee->base_salary) }}" min="0" step="1000">
                                    <span class="input-group-text">VNĐ</span>
                                    @error('base_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phụ cấp</label>
                                <div class="input-group">
                                    <input type="number" name="allowances" class="form-control @error('allowances') is-invalid @enderror"
                                           value="{{ old('allowances', $employee->allowances) }}" min="0" step="1000">
                                    <span class="input-group-text">VNĐ</span>
                                    @error('allowances')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số người phụ thuộc</label>
                                <input type="number" name="dependants" class="form-control @error('dependants') is-invalid @enderror"
                                       value="{{ old('dependants', $employee->dependants) }}" min="0">
                                @error('dependants')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số tài khoản ngân hàng</label>
                                <input type="text" name="bank_account" class="form-control @error('bank_account') is-invalid @enderror"
                                       value="{{ old('bank_account', $employee->bank_account) }}">
                                <div class="form-text"><i class="ri-lock-line"></i> Được mã hóa tự động</div>
                                @error('bank_account')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tên ngân hàng</label>
                                <input type="text" name="bank_name" class="form-control @error('bank_name') is-invalid @enderror"
                                       value="{{ old('bank_name', $employee->bank_name) }}">
                                @error('bank_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Chi nhánh</label>
                                <input type="text" name="bank_branch" class="form-control @error('bank_branch') is-invalid @enderror"
                                       value="{{ old('bank_branch', $employee->bank_branch) }}">
                                @error('bank_branch')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mã số thuế</label>
                                <input type="text" name="tax_code" class="form-control @error('tax_code') is-invalid @enderror"
                                       value="{{ old('tax_code', $employee->tax_code) }}">
                                <div class="form-text"><i class="ri-lock-line"></i> Được mã hóa tự động</div>
                                @error('tax_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mã BHXH</label>
                                <input type="text" name="social_insurance_code" class="form-control @error('social_insurance_code') is-invalid @enderror"
                                       value="{{ old('social_insurance_code', $employee->social_insurance_code) }}">
                                @error('social_insurance_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Tab 4: Emergency --}}
                    <div class="tab-pane fade" id="pane-emergency" role="tabpanel">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">Tên người liên hệ</label>
                                <input type="text" name="emergency_contact_name" class="form-control @error('emergency_contact_name') is-invalid @enderror"
                                       value="{{ old('emergency_contact_name', $employee->emergency_contact_name) }}">
                                @error('emergency_contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Số điện thoại</label>
                                <input type="text" name="emergency_contact_phone" class="form-control @error('emergency_contact_phone') is-invalid @enderror"
                                       value="{{ old('emergency_contact_phone', $employee->emergency_contact_phone) }}">
                                @error('emergency_contact_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Mối quan hệ</label>
                                <input type="text" name="emergency_contact_relation" class="form-control @error('emergency_contact_relation') is-invalid @enderror"
                                       value="{{ old('emergency_contact_relation', $employee->emergency_contact_relation) }}">
                                @error('emergency_contact_relation')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                </div>{{-- end tab-content --}}
            </div>
            <div class="card-footer d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="ri-save-line me-1"></i> Cập nhật
                </button>
                <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-soft-secondary">
                    <i class="ri-arrow-left-line me-1"></i> Hủy
                </a>
            </div>
        </div>
    </div>
</div>

</form>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabWithError = document.querySelector('.nav-tabs .nav-link .badge.bg-danger');
    if (tabWithError) {
        tabWithError.closest('.nav-link').click();
    }
});
</script>
@endsection

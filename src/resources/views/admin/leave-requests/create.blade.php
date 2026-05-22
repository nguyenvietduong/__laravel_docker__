@extends('layouts.admin')

@section('title', 'Nộp đơn xin nghỉ')
@section('nav-leave', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Nộp đơn xin nghỉ</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.leave-requests.index') }}">Đơn xin nghỉ</a></li>
                    <li class="breadcrumb-item active">Nộp đơn</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin đơn xin nghỉ</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.leave-requests.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="leave_type_id" class="form-label">Loại nghỉ phép <span class="text-danger">*</span></label>
                        <select id="leave_type_id" name="leave_type_id"
                                class="form-select @error('leave_type_id') is-invalid @enderror"
                                onchange="updateBalanceInfo(this)">
                            <option value="">-- Chọn loại nghỉ phép --</option>
                            @foreach($leaveTypes as $lt)
                                <option value="{{ $lt->id }}"
                                        data-days="{{ $lt->days_per_year }}"
                                        data-paid="{{ $lt->is_paid ? 1 : 0 }}"
                                        @selected(old('leave_type_id') == $lt->id)>
                                    {{ $lt->name }} ({{ $lt->days_per_year }} ngày/năm{{ $lt->is_paid ? '' : ' - Không lương' }})
                                </option>
                            @endforeach
                        </select>
                        @error('leave_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="balance-info" class="mt-2"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="start_date" class="form-label">Từ ngày <span class="text-danger">*</span></label>
                            <input type="date" id="start_date" name="start_date"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date') }}" min="{{ now()->format('Y-m-d') }}">
                            @error('start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="end_date" class="form-label">Đến ngày <span class="text-danger">*</span></label>
                            <input type="date" id="end_date" name="end_date"
                                   class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date') }}" min="{{ now()->format('Y-m-d') }}">
                            @error('end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="reason" class="form-label">Lý do</label>
                        <textarea id="reason" name="reason" rows="4"
                                  class="form-control @error('reason') is-invalid @enderror"
                                  placeholder="Mô tả lý do xin nghỉ..." maxlength="500">{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-send-plane-line me-1"></i> Nộp đơn
                        </button>
                        <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-light">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Số dư nghỉ phép năm {{ now()->year }}</h5>
            </div>
            <div class="card-body">
                @if($balances->isEmpty())
                    <p class="text-muted text-center py-2">
                        <i class="ri-information-line me-1"></i>
                        Chưa có thông tin số dư phép.
                    </p>
                @else
                    @foreach($balances as $balance)
                    @php
                        $remaining = $balance->total_days + $balance->carried_over - $balance->used_days - $balance->pending_days;
                        $pct = $balance->total_days > 0 ? min(100, ($balance->used_days / $balance->total_days) * 100) : 0;
                    @endphp
                    <div class="mb-3 pb-3 border-bottom" data-type-id="{{ $balance->leave_type_id }}"
                         data-remaining="{{ $remaining }}" data-used="{{ $balance->used_days }}" data-total="{{ $balance->total_days }}">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-medium small">{{ $balance->leaveType->name ?? '—' }}</span>
                            <span class="badge bg-info-subtle text-info">Còn {{ number_format($remaining, 1) }} ngày</span>
                        </div>
                        <div class="progress" style="height:6px">
                            <div class="progress-bar bg-primary" style="width:{{ $pct }}%"></div>
                        </div>
                        <div class="d-flex justify-content-between mt-1 text-muted" style="font-size:.75rem">
                            <span>Đã dùng: {{ number_format($balance->used_days, 1) }}</span>
                            <span>Đang chờ: {{ number_format($balance->pending_days, 1) }}</span>
                            <span>Tổng: {{ number_format($balance->total_days, 1) }}</span>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const balances = @json($balances->keyBy('leave_type_id'));

function updateBalanceInfo(select) {
    const id     = select.value;
    const div    = document.getElementById('balance-info');
    const bal    = balances[id];

    if (!id) { div.innerHTML = ''; return; }

    if (bal) {
        const remaining = parseFloat(bal.total_days) + parseFloat(bal.carried_over) - parseFloat(bal.used_days) - parseFloat(bal.pending_days);
        const cls = remaining > 0 ? 'text-success' : 'text-danger';
        div.innerHTML = `<span class="small ${cls}"><i class="ri-information-line me-1"></i>Số dư khả dụng: <strong>${remaining.toFixed(1)} ngày</strong></span>`;
    } else {
        div.innerHTML = `<span class="small text-muted"><i class="ri-information-line me-1"></i>Chưa có thông tin số dư.</span>`;
    }
}

// Sync end_date min with start_date
document.getElementById('start_date').addEventListener('change', function() {
    document.getElementById('end_date').min = this.value;
    if (document.getElementById('end_date').value < this.value) {
        document.getElementById('end_date').value = this.value;
    }
});
</script>
@endsection

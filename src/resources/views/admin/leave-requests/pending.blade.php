@extends('layouts.admin')

@section('title', 'Đơn chờ duyệt')
@section('nav-leave', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Đơn xin nghỉ chờ duyệt</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.leave-requests.index') }}">Đơn xin nghỉ</a></li>
                    <li class="breadcrumb-item active">Chờ duyệt</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    Danh sách đơn chờ duyệt
                    <span class="badge bg-warning ms-2">{{ $leaveRequests->total() }}</span>
                </h5>
            </div>
            <div class="card-body">
                @if($leaveRequests->isEmpty())
                    <div class="text-center py-5 text-muted">
                        <i class="ri-check-double-line fs-1 d-block mb-3 text-success"></i>
                        <p class="mb-0">Không có đơn nào đang chờ duyệt.</p>
                    </div>
                @else
                    @foreach($leaveRequests as $request)
                    <div class="card border mb-3">
                        <div class="card-body py-3">
                            <div class="row align-items-start">
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <div class="avatar-sm rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center flex-shrink-0" style="width:42px;height:42px">
                                            <span class="text-primary fw-bold">{{ strtoupper(substr($request->employee->full_name ?? 'N', 0, 1)) }}</span>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-semibold">{{ $request->employee->full_name ?? '—' }}</h6>
                                            <span class="text-muted small">{{ $request->employee->department->name ?? '—' }}</span>
                                        </div>
                                    </div>
                                    <div class="ms-2">
                                        <span class="badge bg-info-subtle text-info me-2">{{ $request->leaveType->name ?? '—' }}</span>
                                        <span class="text-muted small">
                                            {{ $request->start_date->format('d/m/Y') }}
                                            @if($request->start_date->ne($request->end_date))
                                                – {{ $request->end_date->format('d/m/Y') }}
                                            @endif
                                            ({{ $request->total_days }} ngày)
                                        </span>
                                    </div>
                                    @if($request->reason)
                                        <p class="text-muted small mt-2 mb-0 ms-2"><i class="ri-chat-3-line me-1"></i>{{ $request->reason }}</p>
                                    @endif
                                </div>

                                <div class="col-md-3 text-muted small mt-2 mt-md-0">
                                    <div><i class="ri-time-line me-1"></i> Nộp: {{ $request->created_at->format('d/m/Y H:i') }}</div>
                                </div>

                                <div class="col-md-4 mt-3 mt-md-0">
                                    {{-- Approve button --}}
                                    <form method="POST" action="{{ route('admin.leave-requests.approve', $request->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success me-2"
                                                onclick="return confirm('Duyệt đơn xin nghỉ của {{ $request->employee->full_name ?? '' }}?')">
                                            <i class="ri-check-line me-1"></i> Duyệt
                                        </button>
                                    </form>

                                    {{-- Reject toggle --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="collapse"
                                            data-bs-target="#reject-form-{{ $request->id }}">
                                        <i class="ri-close-line me-1"></i> Từ chối
                                    </button>

                                    <div class="collapse mt-2" id="reject-form-{{ $request->id }}">
                                        <form method="POST" action="{{ route('admin.leave-requests.reject', $request->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <div class="mb-2">
                                                <textarea name="reject_reason" class="form-control form-control-sm"
                                                          rows="2" placeholder="Lý do từ chối (bắt buộc)..." required></textarea>
                                            </div>
                                            <button type="submit" class="btn btn-sm btn-danger w-100">
                                                <i class="ri-send-plane-line me-1"></i> Xác nhận từ chối
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @if($leaveRequests->hasPages())
                    <div class="mt-3 d-flex justify-content-end">
                        {{ $leaveRequests->links() }}
                    </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

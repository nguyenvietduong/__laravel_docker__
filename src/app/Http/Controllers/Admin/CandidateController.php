<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobPosting;
use App\Models\OnboardingTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $candidates = Candidate::with(['jobPosting'])
            ->when($request->stage, fn($q, $v) => $q->where('stage', $v))
            ->when($request->job_posting_id, fn($q, $v) => $q->where('job_posting_id', $v))
            ->orderByDesc('created_at')
            ->paginate(20)->withQueryString();

        $postings = JobPosting::orderByDesc('created_at')->get();
        return view('admin.recruitment.candidates.index', compact('candidates', 'postings'));
    }

    public function board(JobPosting $job)
    {
        $job->load('department');
        $candidates = Candidate::where('job_posting_id', $job->id)
            ->orderBy('stage')->orderByDesc('created_at')->get()
            ->groupBy('stage');

        $stages = ['applied', 'screening', 'interview', 'offer', 'hired', 'rejected'];
        return view('admin.recruitment.candidates.board', compact('job', 'candidates', 'stages'));
    }

    public function create()
    {
        $postings = JobPosting::where('status', 'open')->orderByDesc('created_at')->get();
        return view('admin.recruitment.candidates.create', compact('postings'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'job_posting_id'      => 'required|exists:job_postings,id',
            'full_name'           => 'required|string|max:255',
            'email'               => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:20',
            'current_position'    => 'nullable|string|max:255',
            'current_company'     => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|integer|min:0',
            'expected_salary'     => 'nullable|numeric|min:0',
            'note'                => 'nullable|string',
        ]);

        // Handle CV upload
        if ($request->hasFile('cv')) {
            $file = $request->file('cv');
            $data['cv_path'] = $file->store('cvs', 'public');
            $data['cv_filename'] = $file->getClientOriginalName();
        }

        $data['stage'] = 'applied';
        Candidate::create($data);

        return redirect()->route('admin.recruitment.candidates.index')->with('success', 'Đã thêm ứng viên.');
    }

    public function edit(Candidate $candidate)
    {
        $postings = JobPosting::orderByDesc('created_at')->get();
        return view('admin.recruitment.candidates.edit', compact('candidate', 'postings'));
    }

    public function update(Request $request, Candidate $candidate)
    {
        $data = $request->validate([
            'full_name'           => 'required|string|max:255',
            'email'               => 'nullable|email|max:255',
            'phone'               => 'nullable|string|max:20',
            'current_position'    => 'nullable|string|max:255',
            'current_company'     => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|integer|min:0',
            'expected_salary'     => 'nullable|numeric|min:0',
            'offer_salary'        => 'nullable|numeric|min:0',
            'expected_join_date'  => 'nullable|date',
            'stage'               => 'required|in:applied,screening,interview,offer,hired,rejected',
            'rejection_reason'    => 'nullable|string|max:500',
            'note'                => 'nullable|string',
        ]);

        $candidate->update($data);
        return redirect()->route('admin.recruitment.candidates.index')->with('success', 'Đã cập nhật ứng viên.');
    }

    public function destroy(Candidate $candidate)
    {
        $candidate->delete();
        return back()->with('success', 'Đã xóa ứng viên.');
    }

    public function updateStage(Request $request, Candidate $candidate)
    {
        $data = $request->validate(['stage' => 'required|in:applied,screening,interview,offer,hired,rejected']);
        $candidate->update($data);
        return back()->with('success', 'Đã cập nhật trạng thái ứng viên.');
    }

    public function hire(Candidate $candidate)
    {
        abort_if($candidate->stage === 'hired', 422, 'Ứng viên đã được tuyển.');

        $employee = DB::transaction(function () use ($candidate) {
            $num = Employee::withTrashed()->where('code', 'like', 'NV%')->count() + 1;
            $code = 'NV' . str_pad($num, 3, '0', STR_PAD_LEFT);

            $posting = $candidate->jobPosting;
            $emp = Employee::create([
                'code'          => $code,
                'full_name'     => $candidate->full_name,
                'company_email' => $candidate->email,
                'phone'         => $candidate->phone,
                'department_id' => $posting?->department_id,
                'base_salary'   => $candidate->offer_salary ?? 0,
                'join_date'     => $candidate->expected_join_date ?? now()->toDateString(),
                'contract_type' => 'probation',
                'status'        => 'probation',
            ]);

            $tasks = [
                ['title' => 'Cấp tài khoản email công ty', 'category' => 'it'],
                ['title' => 'Cấp máy tính / thiết bị làm việc', 'category' => 'it'],
                ['title' => 'Đào tạo nội quy công ty', 'category' => 'hr'],
                ['title' => 'Giới thiệu team và quy trình', 'category' => 'manager'],
                ['title' => 'Ký hợp đồng lao động', 'category' => 'hr'],
                ['title' => 'Đăng ký BHXH', 'category' => 'hr'],
                ['title' => 'Mở tài khoản ngân hàng lương', 'category' => 'finance'],
            ];
            foreach ($tasks as $t) {
                OnboardingTask::create(array_merge($t, ['employee_id' => $emp->id, 'due_date' => now()->addDays(7)]));
            }

            $candidate->update(['stage' => 'hired', 'converted_employee_id' => $emp->id]);
            return $emp;
        });

        return redirect()->route('admin.employees.show', $employee)->with('success', 'Đã chuyển ứng viên thành nhân viên!');
    }
}

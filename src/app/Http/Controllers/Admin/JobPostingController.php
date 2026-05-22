<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobPostingController extends Controller
{
    public function index(Request $request)
    {
        $postings = JobPosting::with(['department'])
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->department_id, fn($q, $v) => $q->where('department_id', $v))
            ->withCount('candidates')
            ->orderByDesc('created_at')
            ->paginate(15)->withQueryString();

        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.recruitment.jobs.index', compact('postings', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.recruitment.jobs.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'department_id'     => 'nullable|exists:departments,id',
            'description'       => 'nullable|string',
            'requirements'      => 'nullable|string',
            'benefits'          => 'nullable|string',
            'employment_type'   => 'required|in:full_time,part_time,contract,intern',
            'vacancies'         => 'required|integer|min:1',
            'salary_min'        => 'nullable|numeric|min:0',
            'salary_max'        => 'nullable|numeric|min:0',
            'salary_negotiable' => 'boolean',
            'open_date'         => 'nullable|date',
            'deadline'          => 'nullable|date',
            'status'            => 'required|in:draft,open,paused,closed',
        ]);

        $data['code'] = 'JOB-' . now()->format('Y') . '-' . str_pad(JobPosting::withTrashed()->count() + 1, 3, '0', STR_PAD_LEFT);
        $data['created_by'] = Auth::id();

        JobPosting::create($data);
        return redirect()->route('admin.recruitment.jobs.index')->with('success', 'Đã tạo tin tuyển dụng.');
    }

    public function edit(JobPosting $job)
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.recruitment.jobs.edit', compact('job', 'departments'));
    }

    public function update(Request $request, JobPosting $job)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'department_id'     => 'nullable|exists:departments,id',
            'description'       => 'nullable|string',
            'requirements'      => 'nullable|string',
            'benefits'          => 'nullable|string',
            'employment_type'   => 'required|in:full_time,part_time,contract,intern',
            'vacancies'         => 'required|integer|min:1',
            'salary_min'        => 'nullable|numeric|min:0',
            'salary_max'        => 'nullable|numeric|min:0',
            'salary_negotiable' => 'boolean',
            'open_date'         => 'nullable|date',
            'deadline'          => 'nullable|date',
            'status'            => 'required|in:draft,open,paused,closed',
        ]);

        $job->update($data);
        return redirect()->route('admin.recruitment.jobs.index')->with('success', 'Đã cập nhật tin tuyển dụng.');
    }

    public function destroy(JobPosting $job)
    {
        $job->delete();
        return redirect()->route('admin.recruitment.jobs.index')->with('success', 'Đã xóa tin tuyển dụng.');
    }
}

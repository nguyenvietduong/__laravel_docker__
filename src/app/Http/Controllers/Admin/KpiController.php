<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\KpiCriteria;
use App\Models\KpiReview;
use App\Models\KpiTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KpiController extends Controller
{
    // ── Template CRUD ──────────────────────────────────────────

    public function index()
    {
        $templates = KpiTemplate::with(['department', 'criteria'])->orderBy('name')->get();
        return view('admin.kpi.templates.index', compact('templates'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.kpi.templates.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'is_default'    => 'boolean',
            'is_active'     => 'boolean',
            'description'   => 'nullable|string',
            'criteria'      => 'required|array|min:1',
            'criteria.*.name'          => 'required|string|max:255',
            'criteria.*.weight'        => 'required|numeric|min:1|max:100',
            'criteria.*.description'   => 'nullable|string',
            'criteria.*.scoring_guide' => 'nullable|string',
        ]);

        // Validate total weight = 100
        $totalWeight = collect($data['criteria'])->sum('weight');
        if (abs($totalWeight - 100) > 0.01) {
            return back()->withErrors(['criteria' => 'Tổng trọng số phải bằng 100%. Hiện tại: ' . $totalWeight . '%'])->withInput();
        }

        if ($data['is_default'] ?? false) {
            KpiTemplate::where('is_default', true)->update(['is_default' => false]);
        }

        $template = KpiTemplate::create($data);
        foreach ($data['criteria'] as $idx => $c) {
            $template->criteria()->create([
                'name'          => $c['name'],
                'weight'        => $c['weight'],
                'description'   => $c['description'] ?? null,
                'scoring_guide' => $c['scoring_guide'] ?? null,
                'sort_order'    => $idx,
            ]);
        }

        return redirect()->route('admin.kpi.templates.index')->with('success', 'Đã tạo mẫu KPI.');
    }

    public function edit(KpiTemplate $kpi)
    {
        $kpi->load('criteria');
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('admin.kpi.templates.edit', compact('kpi', 'departments'));
    }

    public function update(Request $request, KpiTemplate $kpi)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'is_default'    => 'boolean',
            'is_active'     => 'boolean',
            'description'   => 'nullable|string',
            'criteria'      => 'required|array|min:1',
            'criteria.*.name'   => 'required|string|max:255',
            'criteria.*.weight' => 'required|numeric|min:1|max:100',
            'criteria.*.description'   => 'nullable|string',
            'criteria.*.scoring_guide' => 'nullable|string',
        ]);

        $totalWeight = collect($data['criteria'])->sum('weight');
        if (abs($totalWeight - 100) > 0.01) {
            return back()->withErrors(['criteria' => 'Tổng trọng số phải bằng 100%.'])->withInput();
        }

        if ($data['is_default'] ?? false) {
            KpiTemplate::where('id', '!=', $kpi->id)->where('is_default', true)->update(['is_default' => false]);
        }

        $kpi->update($data);
        $kpi->criteria()->delete();
        foreach ($data['criteria'] as $idx => $c) {
            $kpi->criteria()->create([
                'name'          => $c['name'],
                'weight'        => $c['weight'],
                'description'   => $c['description'] ?? null,
                'scoring_guide' => $c['scoring_guide'] ?? null,
                'sort_order'    => $idx,
            ]);
        }

        return redirect()->route('admin.kpi.templates.index')->with('success', 'Đã cập nhật mẫu KPI.');
    }

    public function destroy(KpiTemplate $kpi)
    {
        if (KpiReview::where('kpi_template_id', $kpi->id)->exists()) {
            return back()->with('error', 'Không thể xóa: mẫu đang được sử dụng trong đánh giá.');
        }
        $kpi->delete();
        return redirect()->route('admin.kpi.templates.index')->with('success', 'Đã xóa mẫu KPI.');
    }

    // ── Review management ──────────────────────────────────────

    public function reviewIndex(Request $request)
    {
        $user = Auth::user();
        $reviews = KpiReview::with(['employee.department', 'template'])
            ->when(!$user->isManagerOrAbove(), function ($q) use ($user) {
                // Employee only sees their own
                $empId = $user->employee?->id;
                $q->where('employee_id', $empId);
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.kpi.reviews.index', compact('reviews'));
    }

    public function reviewShow(KpiReview $review)
    {
        $review->load('employee.department', 'template.criteria', 'reviewer');
        $scores = $review->criteria_scores ?? [];
        return view('admin.kpi.reviews.show', compact('review', 'scores'));
    }

    public function submitSelf(Request $request, KpiReview $review)
    {
        // Only the reviewed employee can self-review
        $empId = Auth::user()->employee?->id;
        abort_if($review->employee_id !== $empId, 403);
        abort_if(!in_array($review->status, ['pending', 'self_reviewing']), 422, 'Không thể tự đánh giá lúc này.');

        $data = $request->validate([
            'scores'      => 'required|array',
            'scores.*'    => 'required|numeric|min:0|max:100',
            'self_review' => 'nullable|string|max:1000',
        ]);

        $scores = $review->criteria_scores ?? [];
        foreach ($data['scores'] as $criteriaId => $score) {
            $scores[$criteriaId]['self_score'] = $score;
        }

        $selfTotal = collect($scores)->sum(fn($s) => ($s['self_score'] ?? 0) * ($s['weight'] ?? 0) / 100);

        $review->update([
            'criteria_scores'   => $scores,
            'self_total_score'  => round($selfTotal, 2),
            'self_review'       => $data['self_review'],
            'status'            => 'manager_reviewing',
            'self_submitted_at' => now(),
        ]);

        return redirect()->route('admin.kpi.reviews.show', $review)->with('success', 'Đã nộp tự đánh giá.');
    }

    public function submitManager(Request $request, KpiReview $review)
    {
        abort_if($review->status !== 'manager_reviewing', 422, 'Không thể đánh giá lúc này.');

        $data = $request->validate([
            'scores'           => 'required|array',
            'scores.*'         => 'required|numeric|min:0|max:100',
            'manager_comment'  => 'nullable|string|max:1000',
            'development_plan' => 'nullable|string|max:1000',
        ]);

        $scores = $review->criteria_scores ?? [];
        foreach ($data['scores'] as $criteriaId => $score) {
            $scores[$criteriaId]['manager_score'] = $score;
        }

        $managerTotal = collect($scores)->sum(fn($s) => ($s['manager_score'] ?? $s['self_score'] ?? 0) * ($s['weight'] ?? 0) / 100);
        $grade = match(true) {
            $managerTotal >= 90 => 'A',
            $managerTotal >= 75 => 'B',
            $managerTotal >= 60 => 'C',
            default             => 'D',
        };

        $review->update([
            'criteria_scores'     => $scores,
            'manager_total_score' => round($managerTotal, 2),
            'final_score'         => round($managerTotal, 2),
            'grade'               => $grade,
            'manager_comment'     => $data['manager_comment'],
            'development_plan'    => $data['development_plan'],
            'reviewer_id'         => Auth::id(),
            'status'              => 'completed',
            'completed_at'        => now(),
        ]);

        return redirect()->route('admin.kpi.reviews.show', $review)->with('success', 'Đã hoàn thành đánh giá KPI.');
    }

    public function createReview(Request $request)
    {
        $data = $request->validate([
            'employee_id'     => 'required|exists:employees,id',
            'kpi_template_id' => 'required|exists:kpi_templates,id',
            'period'          => 'required|in:monthly,quarterly,yearly',
            'period_value'    => 'required|string|max:10',
        ]);

        $template = KpiTemplate::with('criteria')->findOrFail($data['kpi_template_id']);
        $scores = [];
        foreach ($template->criteria as $c) {
            $scores[$c->id] = ['name' => $c->name, 'weight' => $c->weight, 'self_score' => null, 'manager_score' => null];
        }

        KpiReview::create(array_merge($data, [
            'criteria_scores' => $scores,
            'status'          => 'pending',
        ]));

        return redirect()->route('admin.kpi.reviews.index')->with('success', 'Đã tạo đánh giá KPI.');
    }
}

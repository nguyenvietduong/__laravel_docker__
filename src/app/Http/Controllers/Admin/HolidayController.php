<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HolidayController extends Controller
{
    public function index()
    {
        $holidays = Holiday::orderBy('date', 'desc')->paginate(20);

        return view('admin.holidays.index', compact('holidays'));
    }

    public function create()
    {
        return view('admin.holidays.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'date'          => ['required', 'date', 'unique:holidays,date'],
            'type'          => ['required', Rule::in(['national', 'company'])],
            'is_recurring'  => ['boolean'],
            'note'          => ['nullable', 'string'],
        ]);

        $data['is_recurring'] = $request->boolean('is_recurring');

        Holiday::create($data);

        return redirect()->route('admin.holidays.index')
            ->with('success', 'Ngày nghỉ "' . $data['name'] . '" đã được thêm thành công.');
    }

    public function edit(Holiday $holiday)
    {
        return view('admin.holidays.edit', compact('holiday'));
    }

    public function update(Request $request, Holiday $holiday)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'date'          => ['required', 'date', Rule::unique('holidays', 'date')->ignore($holiday->id)],
            'type'          => ['required', Rule::in(['national', 'company'])],
            'is_recurring'  => ['boolean'],
            'note'          => ['nullable', 'string'],
        ]);

        $data['is_recurring'] = $request->boolean('is_recurring');

        $holiday->update($data);

        return redirect()->route('admin.holidays.index')
            ->with('success', 'Ngày nghỉ "' . $holiday->name . '" đã được cập nhật.');
    }

    public function destroy(Holiday $holiday)
    {
        $name = $holiday->name;
        $holiday->delete();

        return redirect()->route('admin.holidays.index')
            ->with('success', 'Đã xóa ngày nghỉ "' . $name . '".');
    }
}

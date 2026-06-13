<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coursework;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseworkController extends Controller
{
    public function index()
    {
        $courses = Coursework::orderBy('sort_order')->get();
        return view('admin.coursework', compact('courses'));
    }

    public function create()
    {
        return view('admin.coursework.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20',
            'course_name' => 'required|string|max:255',
            'assignment_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'semester' => 'required|string|max:50',
            'grade' => 'nullable|string|max:10',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('pdf_file')) {
            $validated['pdf_path'] = $request->file('pdf_file')->store('coursework', 'public');
        }
        unset($validated['pdf_file']);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Coursework::create($validated);

        return redirect()->route('admin.coursework.index')->with('success', '課程作業已成功建立！');
    }

    public function edit(Coursework $coursework)
    {
        return view('admin.coursework.edit', compact('coursework'));
    }

    public function update(Request $request, Coursework $coursework)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20',
            'course_name' => 'required|string|max:255',
            'assignment_title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'semester' => 'required|string|max:50',
            'grade' => 'nullable|string|max:10',
            'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
            'sort_order' => 'nullable|integer',
        ]);

        if ($request->hasFile('pdf_file')) {
            // 刪除舊 PDF
            if ($coursework->pdf_path) {
                Storage::disk('public')->delete($coursework->pdf_path);
            }
            $validated['pdf_path'] = $request->file('pdf_file')->store('coursework', 'public');
        }
        unset($validated['pdf_file']);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $coursework->update($validated);

        return redirect()->route('admin.coursework.index')->with('success', '課程作業已成功更新！');
    }

    public function destroy(Coursework $coursework)
    {
        if ($coursework->pdf_path) {
            Storage::disk('public')->delete($coursework->pdf_path);
        }

        $coursework->delete();

        return redirect()->route('admin.coursework.index')->with('success', '課程作業已成功刪除！');
    }
}
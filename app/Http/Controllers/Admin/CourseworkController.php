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
        $courseworks = Coursework::orderBy('sort_order')->orderByDesc('created_at')->get();
        return view('admin.coursework.index', compact('courseworks'));
    }

    public function create()
    {
        return view('admin.coursework.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'             => 'required|string|max:20',
            'course_name'      => 'required|string|max:255',
            'assignment_title' => 'required|string|max:255',
            'description'      => 'nullable|string',
            'semester'         => 'required|string|max:50',
            'grade'            => 'nullable|string|max:10',
            'tech_stack'       => 'nullable|string',
            'code_url'         => 'nullable|url|max:500',
            'demo_url'         => 'nullable|url|max:500',
            'pdf_file'         => 'nullable|file|mimes:pdf|max:10240',
            'sort_order'       => 'nullable|integer',
        ]);

        // Process tech_stack from comma-separated string to array
        $techStack = null;
        if (!empty($validated['tech_stack'])) {
            $techStack = array_filter(array_map('trim', explode(',', $validated['tech_stack'])));
            $techStack = array_values($techStack);
        }

        // Handle PDF upload
        $pdfPath = null;
        $pdfUrl = null;
        if ($request->hasFile('pdf_file')) {
            $pdfPath = $request->file('pdf_file')->store('coursework/pdfs', 'public');
            $pdfUrl = Storage::url($pdfPath);
        }

        Coursework::create([
            'code'             => $validated['code'],
            'course_name'      => $validated['course_name'],
            'assignment_title' => $validated['assignment_title'],
            'description'      => $validated['description'],
            'semester'         => $validated['semester'],
            'grade'            => $validated['grade'],
            'tech_stack'       => $techStack,
            'code_url'         => $validated['code_url'],
            'demo_url'         => $validated['demo_url'],
            'pdf_path'         => $pdfPath,
            'pdf_url'          => $pdfUrl,
            'sort_order'       => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.coursework.index')->with('success', 'Coursework created successfully!');
    }

    public function edit(Coursework $coursework)
    {
        return view('admin.coursework.edit', compact('coursework'));
    }

    public function update(Request $request, Coursework $coursework)
    {
        $validated = $request->validate([
            'code'             => 'required|string|max:20',
            'course_name'      => 'required|string|max:255',
            'assignment_title' => 'required|string|max:255',
            'description'      => 'nullable|string',
            'semester'         => 'required|string|max:50',
            'grade'            => 'nullable|string|max:10',
            'tech_stack'       => 'nullable|string',
            'code_url'         => 'nullable|url|max:500',
            'demo_url'         => 'nullable|url|max:500',
            'pdf_file'         => 'nullable|file|mimes:pdf|max:10240',
            'sort_order'       => 'nullable|integer',
        ]);

        // Process tech_stack
        $techStack = null;
        if (!empty($validated['tech_stack'])) {
            $techStack = array_filter(array_map('trim', explode(',', $validated['tech_stack'])));
            $techStack = array_values($techStack);
        }

        // Handle PDF removal
        if ($request->has('remove_pdf') && $coursework->pdf_path) {
            Storage::disk('public')->delete($coursework->pdf_path);
            $coursework->pdf_path = null;
            $coursework->pdf_url = null;
        }

        // Handle new PDF upload
        if ($request->hasFile('pdf_file')) {
            // Delete old PDF if exists
            if ($coursework->pdf_path) {
                Storage::disk('public')->delete($coursework->pdf_path);
            }
            $pdfPath = $request->file('pdf_file')->store('coursework/pdfs', 'public');
            $coursework->pdf_path = $pdfPath;
            $coursework->pdf_url = Storage::url($pdfPath);
        }

        $coursework->update([
            'code'             => $validated['code'],
            'course_name'      => $validated['course_name'],
            'assignment_title' => $validated['assignment_title'],
            'description'      => $validated['description'],
            'semester'         => $validated['semester'],
            'grade'            => $validated['grade'],
            'tech_stack'       => $techStack,
            'code_url'         => $validated['code_url'],
            'demo_url'         => $validated['demo_url'],
            'pdf_path'         => $coursework->pdf_path,
            'pdf_url'          => $coursework->pdf_url,
            'sort_order'       => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('admin.coursework.index')->with('success', 'Coursework updated successfully!');
    }

    public function destroy(Coursework $coursework)
    {
        if ($coursework->pdf_path) {
            Storage::disk('public')->delete($coursework->pdf_path);
        }

        $coursework->delete();

        return redirect()->route('admin.coursework.index')->with('success', 'Coursework deleted successfully!');
    }
}
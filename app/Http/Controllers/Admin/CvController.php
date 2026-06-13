<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    public function index()
    {
        $cvFile = null;
        $cvPath = 'cv/current_cv.pdf';

        if (Storage::disk('public')->exists($cvPath)) {
            $cvFile = [
                'name' => basename($cvPath),
                'size' => Storage::disk('public')->size($cvPath),
                'last_modified' => date('Y-m-d H:i', Storage::disk('public')->lastModified($cvPath)),
                'url' => Storage::url($cvPath),
            ];
        }

        return view('admin.cv', compact('cvFile'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'cv_file' => 'required|file|mimes:pdf|max:5120',
        ]);

        // 刪除舊 CV
        $cvPath = 'cv/current_cv.pdf';
        if (Storage::disk('public')->exists($cvPath)) {
            Storage::disk('public')->delete($cvPath);
        }

        // 儲存新 CV
        $request->file('cv_file')->storeAs('cv', 'current_cv.pdf', 'public');

        return redirect()->route('admin.cv.index')->with('success', '履歷已成功上傳！');
    }

    public function download()
    {
        $cvPath = 'cv/current_cv.pdf';

        if (!Storage::disk('public')->exists($cvPath)) {
            return back()->with('error', '找不到履歷檔案。');
        }

        return Storage::disk('public')->download($cvPath, 'CV.pdf');
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class CvDownloadController extends Controller
{
    public function download()
    {
        $cvPath = 'cv/current_cv.pdf';

        if (!Storage::disk('public')->exists($cvPath)) {
            abort(404, 'CV not available.');
        }

        return Storage::disk('public')->download($cvPath, 'CV.pdf');
    }
}
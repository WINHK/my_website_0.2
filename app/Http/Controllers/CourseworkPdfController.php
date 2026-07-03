<?php

namespace App\Http\Controllers;

use App\Models\Coursework;
use Illuminate\Support\Facades\Storage;

class CourseworkPdfController extends Controller
{
    public function show(Coursework $coursework)
    {
        if (!$coursework->pdf_path || !Storage::disk('public')->exists($coursework->pdf_path)) {
            abort(404, 'PDF not available.');
        }

        // Displays inline in the browser / iframe (unlike ->download())
        return Storage::disk('public')->response($coursework->pdf_path);
    }
}
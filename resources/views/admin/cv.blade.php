@extends('layouts.admin')

@section('page-title', 'Manage CV')

@section('content')
<div class="max-w-2xl space-y-6">
    {{-- Current CV --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Current CV</h3>
        <div class="flex items-center gap-4 bg-gray-800/50 rounded-lg p-4">
            <span class="text-3xl">📄</span>
            <div class="flex-1">
                <p class="text-gray-200 font-medium">YourName_CV_2026.pdf</p>
                <p class="text-xs text-gray-500">Uploaded: May 15, 2026 · 245 KB</p>
            </div>
            <div class="flex gap-2">
                <button class="px-3 py-1 bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm rounded transition">Replace</button>
                <a href="#" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">Download</a>
            </div>
        </div>
    </div>

    {{-- Upload New CV --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <form method="POST" action="{{ route('admin.cv.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="border-2 border-dashed border-gray-700 rounded-xl p-8 text-center hover:border-blue-500/50 transition">
                <span class="text-3xl block mb-2">☁</span>
                <p class="text-gray-400 mb-2">Drag & drop your new CV here, or <label for="cv_file" class="text-blue-400 cursor-pointer hover:underline">browse files</label></p>
                <p class="text-xs text-gray-500">PDF only · Max 5 MB</p>
                <input type="file" id="cv_file" name="cv_file" accept=".pdf" class="hidden">
            </div>
            <button type="submit" class="mt-4 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                Upload CV
            </button>
        </form>
    </div>
</div>
@endsection
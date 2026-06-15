@extends('layouts.admin')

@section('page-title', 'Manage CV')

@section('content')
<div class="max-w-2xl space-y-6">

    {{-- Success / Error Messages --}}
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- Current CV --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Current CV</h3>

        @if($cvFile)
            <div class="flex items-center gap-4 bg-gray-800/50 rounded-lg p-4">
                <span class="text-3xl">📄</span>
                <div class="flex-1">
                    <p class="text-gray-200 font-medium">{{ $cvFile['name'] }}</p>
                    <p class="text-xs text-gray-500">Uploaded: {{ $cvFile['last_modified'] }} · {{ number_format($cvFile['size'] / 1024) }} KB</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.cv.download') }}" class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded transition">Download</a>
                </div>
            </div>
        @else
            <p class="text-gray-500 text-sm">No CV uploaded yet.</p>
        @endif
    </div>

    {{-- Upload New CV --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">{{ $cvFile ? 'Replace CV' : 'Upload CV' }}</h3>

        <form method="POST" action="{{ route('admin.cv.upload') }}" enctype="multipart/form-data">
            @csrf

            {{-- Validation Error --}}
            @error('cv_file')
                <div class="bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm mb-4">
                    {{ $message }}
                </div>
            @enderror

            <div class="border-2 border-dashed border-gray-700 rounded-xl p-8 text-center hover:border-blue-500/50 transition cursor-pointer" onclick="document.getElementById('cv_file').click()">
                <span class="text-3xl block mb-2">☁️</span>
                <p class="text-gray-400 mb-2">Click here to select your CV, or <label for="cv_file" class="text-blue-400 cursor-pointer hover:underline">browse files</label></p>
                <p class="text-xs text-gray-500">PDF only · Max 5 MB</p>
                <input type="file" id="cv_file" name="cv_file" accept=".pdf" class="hidden" onchange="showFileName(this)">
                <p id="file-name" class="text-green-400 text-sm mt-3 hidden"></p>
            </div>

            <button type="submit" class="mt-4 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                Upload CV
            </button>
        </form>
    </div>
</div>

<script>
    function showFileName(input) {
        const fileNameEl = document.getElementById('file-name');
        if (input.files && input.files[0]) {
            fileNameEl.textContent = '✓ Selected: ' + input.files[0].name;
            fileNameEl.classList.remove('hidden');
        }
    }
</script>
@endsection
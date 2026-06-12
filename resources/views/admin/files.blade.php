@extends('layouts.admin')

@section('page-title', 'File Upload')

@section('content')
<div class="space-y-6">
    {{-- Upload Area --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <form method="POST" action="{{ route('admin.files.upload') }}" enctype="multipart/form-data">
            @csrf
            <div class="border-2 border-dashed border-gray-700 rounded-xl p-8 text-center hover:border-blue-500/50 transition">
                <span class="text-4xl block mb-2">📤</span>
                <p class="text-gray-400 mb-2">Drag & drop files here, or <label for="files" class="text-blue-400 cursor-pointer hover:underline">browse</label></p>
                <p class="text-xs text-gray-500">PNG, JPG, PDF, ZIP · Max 10 MB each</p>
                <input type="file" id="files" name="files[]" multiple class="hidden">
            </div>
            <button type="submit" class="mt-4 px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                Upload Files
            </button>
        </form>
    </div>

    {{-- Uploaded Files --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-white mb-4">Uploaded Files</h3>
        <div class="space-y-3">
            @foreach($files ?? [] as $file)
                <div class="flex items-center justify-between p-3 bg-gray-800/50 rounded-lg">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">
                            @if(str_contains($file->mime_type, 'image')) 🖼
                            @elseif(str_contains($file->mime_type, 'pdf')) 📄
                            @elseif(str_contains($file->mime_type, 'zip')) 📦
                            @else 📁
                            @endif
                        </span>
                        <div>
                            <p class="text-sm text-gray-200">{{ $file->name }}</p>
                            <p class="text-xs text-gray-500">{{ number_format($file->size / 1024, 1) }} KB</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.files.destroy', $file) }}" onsubmit="return confirm('Delete this file?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-400 transition text-sm">🗑</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
@extends('layouts.admin')

@section('page-title', 'Add Coursework')

@section('content')
<div class="max-w-2xl">
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-white mb-6">Create New Coursework</h2>

        @if($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.coursework.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="code" class="block text-sm text-gray-400 mb-1">Course Code <span class="text-red-400">*</span></label>
                    <input type="text" id="code" name="code" value="{{ old('code') }}" required
                           placeholder="e.g. CS101"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="semester" class="block text-sm text-gray-400 mb-1">Semester <span class="text-red-400">*</span></label>
                    <input type="text" id="semester" name="semester" value="{{ old('semester') }}" required
                           placeholder="e.g. 2025 Fall"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
            </div>

            <div>
                <label for="course_name" class="block text-sm text-gray-400 mb-1">Course Name <span class="text-red-400">*</span></label>
                <input type="text" id="course_name" name="course_name" value="{{ old('course_name') }}" required
                       placeholder="e.g. Introduction to Computer Science"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label for="assignment_title" class="block text-sm text-gray-400 mb-1">Assignment Title <span class="text-red-400">*</span></label>
                <input type="text" id="assignment_title" name="assignment_title" value="{{ old('assignment_title') }}" required
                       placeholder="e.g. Final Project: Web Application"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label for="description" class="block text-sm text-gray-400 mb-1">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">{{ old('description') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="grade" class="block text-sm text-gray-400 mb-1">Grade</label>
                    <input type="text" id="grade" name="grade" value="{{ old('grade') }}"
                           placeholder="e.g. A+"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm text-gray-400 mb-1">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 focus:outline-none focus:border-blue-500 transition">
                </div>
            </div>

            <div>
                <label for="pdf_file" class="block text-sm text-gray-400 mb-1">PDF File <span class="text-xs text-gray-500">(optional, max 10MB)</span></label>
                <input type="file" id="pdf_file" name="pdf_file" accept=".pdf"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-800">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    Create Coursework
                </button>
                <a href="{{ route('admin.coursework.index') }}" class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm font-medium rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
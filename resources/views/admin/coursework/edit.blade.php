@extends('layouts.admin')

@section('page-title', 'Edit Coursework')

@section('content')
<div class="max-w-2xl">
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-white mb-6">Edit: {{ $coursework->course_name }}</h2>

        @if($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.coursework.update', $coursework) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="code" class="block text-sm text-gray-400 mb-1">Course Code <span class="text-red-400">*</span></label>
                    <input type="text" id="code" name="code" value="{{ old('code', $coursework->code) }}" required
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                           placeholder="e.g. COMP1021">
                </div>
                <div>
                    <label for="semester" class="block text-sm text-gray-400 mb-1">Semester <span class="text-red-400">*</span></label>
                    <input type="text" id="semester" name="semester" value="{{ old('semester', $coursework->semester) }}" required
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                           placeholder="e.g. Fall 2024">
                </div>
            </div>

            <div>
                <label for="course_name" class="block text-sm text-gray-400 mb-1">Course Name <span class="text-red-400">*</span></label>
                <input type="text" id="course_name" name="course_name" value="{{ old('course_name', $coursework->course_name) }}" required
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                       placeholder="e.g. Introduction to Computer Science">
            </div>

            <div>
                <label for="assignment_title" class="block text-sm text-gray-400 mb-1">Assignment Title <span class="text-red-400">*</span></label>
                <input type="text" id="assignment_title" name="assignment_title" value="{{ old('assignment_title', $coursework->assignment_title) }}" required
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                       placeholder="e.g. Final Project - Web Application">
            </div>

            <div>
                <label for="description" class="block text-sm text-gray-400 mb-1">Description</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                          placeholder="Brief description of the assignment...">{{ old('description', $coursework->description) }}</textarea>
            </div>

            {{-- Tech Stack Tags --}}
            <div>
                <label for="tech_stack_input" class="block text-sm text-gray-400 mb-1">Tech Stack</label>
                <div id="tech-tags-container" class="flex flex-wrap gap-2 mb-2">
                    {{-- Existing tags rendered here by JS --}}
                </div>
                <div class="flex gap-2">
                    <input type="text" id="tech_stack_input"
                           class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                           placeholder="Type a tech (e.g. Python) and press Enter">
                    <button type="button" id="add-tech-btn" class="px-4 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm rounded-lg transition">
                        + Add
                    </button>
                </div>
                <input type="hidden" name="tech_stack" id="tech_stack_hidden" value="{{ old('tech_stack', is_array($coursework->tech_stack) ? implode(',', $coursework->tech_stack) : '') }}">
                <p class="text-xs text-gray-500 mt-1">Press Enter or click Add to add tags. Click a tag to remove it.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="grade" class="block text-sm text-gray-400 mb-1">Grade</label>
                    <input type="text" id="grade" name="grade" value="{{ old('grade', $coursework->grade) }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                           placeholder="e.g. A+">
                </div>
                <div>
                    <label for="sort_order" class="block text-sm text-gray-400 mb-1">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $coursework->sort_order) }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 focus:outline-none focus:border-blue-500 transition"
                           placeholder="0">
                </div>
            </div>

            {{-- URLs --}}
            <div>
                <label for="code_url" class="block text-sm text-gray-400 mb-1">Code URL (GitHub etc.)</label>
                <input type="url" id="code_url" name="code_url" value="{{ old('code_url', $coursework->code_url) }}"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                       placeholder="https://github.com/username/repo">
            </div>

            <div>
                <label for="demo_url" class="block text-sm text-gray-400 mb-1">Demo URL</label>
                <input type="url" id="demo_url" name="demo_url" value="{{ old('demo_url', $coursework->demo_url) }}"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition"
                       placeholder="https://your-demo-site.com">
            </div>

            {{-- PDF Upload --}}
            <div>
                <label for="pdf_file" class="block text-sm text-gray-400 mb-1">PDF File</label>
                @if($coursework->pdf_path)
                    <div class="mb-2 flex items-center gap-3 p-3 bg-gray-800/50 rounded-lg">
                        <span class="text-xl">📄</span>
                        <div class="flex-1">
                            <p class="text-sm text-gray-300">Current: {{ basename($coursework->pdf_path) }}</p>
                        </div>
                        <a href="{{ Storage::url($coursework->pdf_path) }}" target="_blank" class="text-blue-400 hover:text-blue-300 text-sm">View</a>
                        <label class="flex items-center gap-2 text-sm text-gray-400">
                            <input type="checkbox" name="remove_pdf" value="1" class="rounded bg-gray-700 border-gray-600">
                            Remove
                        </label>
                    </div>
                @endif
                <input type="file" id="pdf_file" name="pdf_file" accept=".pdf"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">
                <p class="text-xs text-gray-500 mt-1">Leave empty to keep current file. Max 10MB.</p>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-800">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    Update Coursework
                </button>
                <a href="{{ route('admin.coursework.index') }}" class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm font-medium rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Tech Stack Tag JS --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('tech-tags-container');
    const input = document.getElementById('tech_stack_input');
    const hidden = document.getElementById('tech_stack_hidden');
    const addBtn = document.getElementById('add-tech-btn');

    let tags = hidden.value ? hidden.value.split(',').filter(t => t.trim() !== '') : [];

    function renderTags() {
        container.innerHTML = '';
        tags.forEach((tag, index) => {
            const el = document.createElement('span');
            el.className = 'inline-flex items-center gap-1 px-2 py-1 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-xs rounded cursor-pointer hover:bg-red-500/10 hover:border-red-500/30 hover:text-red-400 transition';
            el.innerHTML = `${tag} <span class="font-bold">×</span>`;
            el.addEventListener('click', () => {
                tags.splice(index, 1);
                renderTags();
            });
            container.appendChild(el);
        });
        hidden.value = tags.join(',');
    }

    function addTag() {
        const val = input.value.trim();
        if (val && !tags.includes(val)) {
            tags.push(val);
            renderTags();
        }
        input.value = '';
        input.focus();
    }

    addBtn.addEventListener('click', addTag);
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addTag();
        }
    });

    renderTags();
});
</script>
@endsection
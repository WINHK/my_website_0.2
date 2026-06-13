@extends('layouts.admin')

@section('page-title', 'Edit Project')

@section('content')
<div class="max-w-3xl">
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-white mb-6">Edit Project: {{ $project->title }}</h2>

        @if($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-sm text-gray-400 mb-1">Title <span class="text-red-400">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="slug" class="block text-sm text-gray-400 mb-1">Slug <span class="text-red-400">*</span></label>
                    <input type="text" id="slug" name="slug" value="{{ old('slug', $project->slug) }}" required
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="category" class="block text-sm text-gray-400 mb-1">Category <span class="text-red-400">*</span></label>
                    <input type="text" id="category" name="category" value="{{ old('category', $project->category) }}" required
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="status" class="block text-sm text-gray-400 mb-1">Status <span class="text-red-400">*</span></label>
                    <select id="status" name="status" required
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 focus:outline-none focus:border-blue-500 transition">
                        <option value="draft" {{ old('status', $project->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $project->status) === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-sm text-gray-400 mb-1">Short Description</label>
                <input type="text" id="short_description" name="short_description" value="{{ old('short_description', $project->short_description) }}"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label for="description" class="block text-sm text-gray-400 mb-1">Description <span class="text-red-400">*</span></label>
                <textarea id="description" name="description" rows="5" required
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label for="tech_stack_input" class="block text-sm text-gray-400 mb-1">Tech Stack <span class="text-xs text-gray-500">(comma separated)</span></label>
                <input type="text" id="tech_stack_input" value="{{ old('tech_stack') ? implode(', ', old('tech_stack')) : implode(', ', $project->tech_stack ?? []) }}"
                       placeholder="Laravel, Vue.js, Tailwind CSS"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                <div id="tech_stack_hidden"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="github_url" class="block text-sm text-gray-400 mb-1">GitHub URL</label>
                    <input type="url" id="github_url" name="github_url" value="{{ old('github_url', $project->github_url) }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="live_url" class="block text-sm text-gray-400 mb-1">Live URL</label>
                    <input type="url" id="live_url" name="live_url" value="{{ old('live_url', $project->live_url) }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
            </div>

            <div>
                <label for="thumbnail" class="block text-sm text-gray-400 mb-1">Thumbnail Image</label>
                @if($project->thumbnail)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ Storage::url($project->thumbnail) }}" alt="Current thumbnail" class="w-20 h-20 object-cover rounded-lg border border-gray-700">
                        <span class="text-xs text-gray-500">Current thumbnail</span>
                    </div>
                @endif
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">
                <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
            </div>

            <div>
                <label for="images" class="block text-sm text-gray-400 mb-1">Project Images</label>
                @if($project->images && count($project->images) > 0)
                    <div class="mb-2 flex flex-wrap gap-2">
                        @foreach($project->images as $image)
                            <img src="{{ Storage::url($image) }}" alt="Project image" class="w-16 h-16 object-cover rounded-lg border border-gray-700">
                        @endforeach
                    </div>
                @endif
                <input type="file" id="images" name="images[]" accept="image/*" multiple
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">
                <p class="text-xs text-gray-500 mt-1">Leave empty to keep current images. Uploading new images will replace all existing ones.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="sort_order" class="block text-sm text-gray-400 mb-1">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $project->sort_order) }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div class="flex items-end pb-1">
                    <label class="flex items-center gap-2 text-gray-400 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                               class="rounded bg-gray-800 border-gray-700 text-blue-600 focus:ring-blue-500">
                        Featured Project
                    </label>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-800">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    Update Project
                </button>
                <a href="{{ route('admin.projects.index') }}" class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm font-medium rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        const input = document.getElementById('tech_stack_input');
        const container = document.getElementById('tech_stack_hidden');
        container.innerHTML = '';
        if (input.value.trim()) {
            input.value.split(',').forEach(function(tech) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'tech_stack[]';
                hidden.value = tech.trim();
                container.appendChild(hidden);
            });
        }
    });
</script>
@endsection
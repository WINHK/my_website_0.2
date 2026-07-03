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

        <form id="project-form" method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="space-y-5">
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
                <label for="description" class="block text-sm text-gray-400 mb-1">Description <span class="text-red-400">*</span></label>
                <textarea id="description" name="description" rows="5" required
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label for="overview" class="block text-sm text-gray-400 mb-1">Overview</label>
                <textarea id="overview" name="overview" rows="3"
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">{{ old('overview', $project->overview) }}</textarea>
            </div>

            <div>
                <label for="role_description" class="block text-sm text-gray-400 mb-1">Role Description</label>
                <textarea id="role_description" name="role_description" rows="3"
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">{{ old('role_description', $project->role_description) }}</textarea>
            </div>

            <div>
                <label for="tech_stack_input" class="block text-sm text-gray-400 mb-1">Tech Stack <span class="text-xs text-gray-500">(comma separated)</span></label>
                <input type="text" id="tech_stack_input" value="{{ old('tech_stack') ? implode(', ', old('tech_stack')) : implode(', ', $project->tech_stack ?? []) }}"
                       placeholder="Laravel, Vue.js, Tailwind CSS"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                <div id="tech_stack_hidden"></div>
            </div>

            <div>
                <label for="features_input" class="block text-sm text-gray-400 mb-1">Features <span class="text-xs text-gray-500">(one per line)</span></label>
                <textarea id="features_input" rows="4" placeholder="User authentication&#10;Real-time notifications&#10;File upload system"
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">{{ old('features') ? implode("\n", old('features')) : implode("\n", $project->features ?? []) }}</textarea>
                <div id="features_hidden"></div>
            </div>

            <div>
                <label for="challenges_input" class="block text-sm text-gray-400 mb-1">Challenges <span class="text-xs text-gray-500">(one per line)</span></label>
                <textarea id="challenges_input" rows="4" placeholder="Performance optimization&#10;Complex state management"
                          class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">{{ old('challenges') ? implode("\n", old('challenges')) : implode("\n", $project->challenges ?? []) }}</textarea>
                <div id="challenges_hidden"></div>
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
                <label for="report_url" class="block text-sm text-gray-400 mb-1">Report URL</label>
                <input type="url" id="report_url" name="report_url" value="{{ old('report_url', $project->report_url) }}"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label for="course" class="block text-sm text-gray-400 mb-1">Course</label>
                    <input type="text" id="course" name="course" value="{{ old('course', $project->course) }}"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="team_size" class="block text-sm text-gray-400 mb-1">Team Size</label>
                    <input type="number" id="team_size" name="team_size" value="{{ old('team_size', $project->team_size) }}" min="1"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label for="duration" class="block text-sm text-gray-400 mb-1">Duration</label>
                    <input type="text" id="duration" name="duration" value="{{ old('duration', $project->duration) }}" placeholder="3 months"
                           class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
            </div>

            <div>
                <label for="semester" class="block text-sm text-gray-400 mb-1">Semester</label>
                <input type="text" id="semester" name="semester" value="{{ old('semester', $project->semester) }}" placeholder="Fall 2024"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            {{-- Thumbnail --}}
            <div>
                <label class="block text-sm text-gray-400 mb-1">Thumbnail Image</label>
                @if($project->thumbnail)
                    <div class="mb-2 flex items-center gap-3">
                        <img src="{{ $project->thumbnail_url }}" alt="Current thumbnail" class="w-20 h-20 object-cover rounded-lg border border-gray-700">
                        <span class="text-xs text-gray-500">Current thumbnail</span>
                    </div>
                @endif

                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">

                <div class="mt-3">
                    <label for="thumbnail_url" class="block text-xs text-gray-500 mb-1">Or paste an image URL:</label>
                    <input type="url" id="thumbnail_url" name="thumbnail_url"
                        value="{{ old('thumbnail_url', filter_var($project->thumbnail, FILTER_VALIDATE_URL) ? $project->thumbnail : '') }}"
                        placeholder="https://example.com/image.png"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                </div>
                <p class="text-xs text-gray-500 mt-1">File upload takes priority. Leave both empty to keep current.</p>
            </div>

            {{-- Project Images (Screenshots) --}}
            @php
                // Separate existing screenshots into local files and external URLs
                $existingLocalFiles = [];
                $existingExternalUrls = [];
                if ($project->screenshots) {
                    foreach ($project->screenshots as $screenshot) {
                        if (filter_var($screenshot, FILTER_VALIDATE_URL)) {
                            $existingExternalUrls[] = $screenshot;
                        } else {
                            $existingLocalFiles[] = $screenshot;
                        }
                    }
                }
            @endphp

            <div>
                <label class="block text-sm text-gray-400 mb-2">Project Images</label>

                {{-- Show existing local file images --}}
                @if(count($existingLocalFiles) > 0)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-2">Current uploaded images ({{ count($existingLocalFiles) }}):</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($existingLocalFiles as $localFile)
                                <img src="{{ Storage::url($localFile) }}" alt="Project image" class="w-20 h-20 object-cover rounded-lg border border-gray-700">
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Show existing external URL images --}}
                @if(count($existingExternalUrls) > 0)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-2">Current URL images ({{ count($existingExternalUrls) }}):</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($existingExternalUrls as $extUrl)
                                <img src="{{ $extUrl }}" alt="Project image" class="w-20 h-20 object-cover rounded-lg border border-gray-700">
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- File uploads --}}
                <div class="mb-3">
                    <label class="block text-xs text-gray-500 mb-1">Upload image files (multiple allowed):</label>
                    <input type="file" name="screenshots[]" accept="image/*" multiple
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:bg-gray-700 file:text-gray-300 hover:file:bg-gray-600 transition">
                </div>

                {{-- URL inputs (dynamic) - pre-populated with existing external URLs --}}
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Or paste image URLs:</label>
                    <div id="screenshot-urls-container" class="space-y-2">
                        @if(old('screenshot_urls'))
                            @foreach(old('screenshot_urls') as $url)
                                @if(!empty($url))
                                <div class="flex gap-2">
                                    <input type="url" name="screenshot_urls[]" value="{{ $url }}"
                                        placeholder="https://example.com/screenshot.png"
                                        class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition text-sm">
                                    <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg hover:bg-red-500/20 transition text-sm">✕</button>
                                </div>
                                @endif
                            @endforeach
                        @elseif(count($existingExternalUrls) > 0)
                            @foreach($existingExternalUrls as $extUrl)
                            <div class="flex gap-2">
                                <input type="url" name="screenshot_urls[]" value="{{ $extUrl }}"
                                    placeholder="https://example.com/screenshot.png"
                                    class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition text-sm">
                                <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg hover:bg-red-500/20 transition text-sm">✕</button>
                            </div>
                            @endforeach
                        @else
                            <div class="flex gap-2">
                                <input type="url" name="screenshot_urls[]" value=""
                                    placeholder="https://example.com/screenshot.png"
                                    class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition text-sm">
                                <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg hover:bg-red-500/20 transition text-sm">✕</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" id="add-screenshot-url" class="mt-2 px-3 py-1.5 bg-gray-800 border border-gray-700 text-gray-400 text-xs rounded-lg hover:bg-gray-700 hover:text-gray-300 transition">
                        + Add another URL
                    </button>
                </div>

                <p class="text-xs text-gray-500 mt-2">Submitting new files or URLs will <strong class="text-yellow-400">replace all</strong> existing images. Leave everything empty to keep current.</p>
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
    document.getElementById('project-form').addEventListener('submit', function(e) {
        // Tech stack
        const techInput = document.getElementById('tech_stack_input');
        const techContainer = document.getElementById('tech_stack_hidden');
        techContainer.innerHTML = '';
        if (techInput.value.trim()) {
            techInput.value.split(',').forEach(function(tech) {
                if (tech.trim()) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'tech_stack[]';
                    hidden.value = tech.trim();
                    techContainer.appendChild(hidden);
                }
            });
        }

        // Features
        const featuresInput = document.getElementById('features_input');
        const featuresContainer = document.getElementById('features_hidden');
        featuresContainer.innerHTML = '';
        if (featuresInput.value.trim()) {
            featuresInput.value.split('\n').forEach(function(feature) {
                if (feature.trim()) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'features[]';
                    hidden.value = feature.trim();
                    featuresContainer.appendChild(hidden);
                }
            });
        }

        // Challenges
        const challengesInput = document.getElementById('challenges_input');
        const challengesContainer = document.getElementById('challenges_hidden');
        challengesContainer.innerHTML = '';
        if (challengesInput.value.trim()) {
            challengesInput.value.split('\n').forEach(function(challenge) {
                if (challenge.trim()) {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'challenges[]';
                    hidden.value = challenge.trim();
                    challengesContainer.appendChild(hidden);
                }
            });
        }
    });

    // Dynamic screenshot URL inputs
    document.getElementById('add-screenshot-url').addEventListener('click', function() {
        const container = document.getElementById('screenshot-urls-container');
        const row = document.createElement('div');
        row.className = 'flex gap-2';
        row.innerHTML = `
            <input type="url" name="screenshot_urls[]" value=""
                placeholder="https://example.com/screenshot.png"
                class="flex-1 bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition text-sm">
            <button type="button" onclick="this.parentElement.remove()" class="px-3 py-2 bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg hover:bg-red-500/20 transition text-sm">✕</button>
        `;
        container.appendChild(row);
    });
</script>
@endsection
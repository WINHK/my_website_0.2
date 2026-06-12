@props(['project'])

<div class="group bg-gray-900 border border-gray-800 rounded-xl overflow-hidden hover:border-blue-500/50 transition-all duration-300">
    {{-- Card Header / Visual --}}
    <div class="h-40 bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center relative overflow-hidden">
        <div class="text-gray-600 font-mono text-sm text-center">
            <span class="text-blue-400/50 text-4xl">&lt;/&gt;</span>
        </div>
        <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/5 transition-all duration-300"></div>
    </div>

    {{-- Card Body --}}
    <div class="p-6">
        <h3 class="text-lg font-semibold text-white mb-2 group-hover:text-blue-400 transition">
            {{ $project->title }}
        </h3>
        <p class="text-sm text-gray-400 mb-4 line-clamp-2">
            {{ $project->description }}
        </p>

        {{-- Tech Tags --}}
        <div class="flex flex-wrap gap-2 mb-4">
            @foreach(array_slice($project->tech_stack ?? [], 0, 3) as $tech)
                <span class="px-2 py-1 bg-gray-800 text-gray-400 text-xs rounded">{{ $tech }}</span>
            @endforeach
        </div>

        {{-- Links --}}
        <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <a href="{{ route('projects.show', $project) }}" class="text-sm text-blue-400 hover:text-blue-300 font-medium transition">
                Details →
            </a>
            <div class="flex gap-3">
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" class="text-gray-400 hover:text-white transition text-sm" target="_blank">⟨/⟩</a>
                @endif
                @if($project->live_url)
                    <a href="{{ $project->live_url }}" class="text-gray-400 hover:text-white transition text-sm" target="_blank">↗</a>
                @endif
            </div>
        </div>
    </div>
</div>
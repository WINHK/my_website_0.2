@props(['project'])

<div class="group bg-gray-900 border border-gray-800 rounded-xl overflow-hidden hover:border-blue-500/50 transition-all duration-300">
    {{-- Card Header / Thumbnail --}}
    <div class="h-48 relative overflow-hidden">
        @if($project->thumbnail_url)
            <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            {{-- Overlay on hover --}}
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        @else
            {{-- Fallback placeholder --}}
            <div class="w-full h-full bg-gradient-to-br from-gray-800 to-gray-900 flex items-center justify-center">
                <span class="text-blue-400/30 text-5xl">&lt;/&gt;</span>
            </div>
            <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/5 transition-all duration-300"></div>
        @endif

        {{-- Category badge --}}
        <div class="absolute top-3 left-3">
            <span class="px-2.5 py-1 bg-gray-900/70 backdrop-blur-sm border border-gray-700/50 text-blue-400 text-xs font-medium rounded-full">
                {{ $project->category }}
            </span>
        </div>

{{-- Featured badge --}}
@if($project->is_featured)
    <div class="absolute top-3 right-3">
        <span class="px-2.5 py-1 bg-yellow-500 text-gray-900 text-xs font-bold rounded-full shadow-lg">
            ★
        </span>
    </div>
@endif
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
        @if($project->tech_stack && count($project->tech_stack) > 0)
            <div class="flex flex-wrap gap-1.5 mb-4">
                @foreach(array_slice($project->tech_stack, 0, 4) as $tech)
                    <span class="px-2 py-0.5 bg-gray-800 text-gray-400 text-xs rounded">{{ $tech }}</span>
                @endforeach
                @if(count($project->tech_stack) > 4)
                    <span class="px-2 py-0.5 bg-gray-800 text-gray-500 text-xs rounded">+{{ count($project->tech_stack) - 4 }}</span>
                @endif
            </div>
        @endif

        {{-- Links --}}
        <div class="flex items-center justify-between pt-4 border-t border-gray-800">
            <a href="{{ route('projects.show', $project) }}" class="text-sm text-blue-400 hover:text-blue-300 font-medium transition inline-flex items-center gap-1">
                View Details
                <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
            <div class="flex gap-3">
                @if($project->github_url)
                    <a href="{{ $project->github_url }}" class="text-gray-500 hover:text-white transition" target="_blank" rel="noopener noreferrer" title="Source Code">
                        <svg class="w-4.5 h-4.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                    </a>
                @endif
                @if($project->live_url)
                    <a href="{{ $project->live_url }}" class="text-gray-500 hover:text-white transition" target="_blank" rel="noopener noreferrer" title="Live Demo">
                        <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
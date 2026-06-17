@extends('layouts.app')

@section('title', $project->title . ' — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a>
            <span class="mx-2">›</span>
            <a href="{{ route('projects.index') }}" class="hover:text-blue-400 transition">Projects</a>
            <span class="mx-2">›</span>
            <span class="text-gray-200">{{ $project->title }}</span>
        </nav>

        {{-- Header --}}
        <div class="mb-8">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <h1 class="text-3xl sm:text-4xl font-bold text-white">{{ $project->title }}</h1>
                <span class="px-3 py-1 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-xs rounded-full">{{ $project->category }}</span>
                <span class="px-3 py-1 bg-green-500/10 border border-green-500/30 text-green-400 text-xs rounded-full">{{ $project->status === 'published' ? 'Completed' : 'Draft' }}</span>
            </div>
        </div>

        {{-- Thumbnail / Hero Image --}}
        @if($project->thumbnail_url)
            <div class="mb-8 rounded-xl overflow-hidden border border-gray-800">
                <img src="{{ $project->thumbnail_url }}" alt="{{ $project->title }}" class="w-full h-64 sm:h-80 lg:h-96 object-cover">
            </div>
        @endif

        {{-- Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                {{-- Overview --}}
                @if($project->overview)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Overview</h2>
                    <p class="text-gray-300 leading-relaxed">{{ $project->overview }}</p>
                </div>
                @endif

                {{-- Description (fallback if no overview) --}}
                @if(!$project->overview && $project->description)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Description</h2>
                    <p class="text-gray-300 leading-relaxed">{{ $project->description }}</p>
                </div>
                @endif

                {{-- Features --}}
                @if($project->features && count($project->features) > 0)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Key Features</h2>
                    <ul class="space-y-2">
                        @foreach($project->features as $feature)
                            <li class="flex items-start gap-3 text-gray-300">
                                <span class="text-green-400 mt-0.5">✓</span>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Role --}}
                @if($project->role_description)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">My Role</h2>
                    <p class="text-gray-300 leading-relaxed">{{ $project->role_description }}</p>
                </div>
                @endif

                {{-- Challenges --}}
                @if($project->challenges && count($project->challenges) > 0)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Challenges & Solutions</h2>
                    <ul class="space-y-2">
                        @foreach($project->challenges as $challenge)
                            <li class="flex items-start gap-3 text-gray-300">
                                <span class="text-blue-400 mt-0.5">•</span>
                                {{ $challenge }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                {{-- Screenshots --}}
                @if($project->screenshot_urls && count($project->screenshot_urls) > 0)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Screenshots</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($project->screenshot_urls as $screenshotUrl)
                            <div class="rounded-lg overflow-hidden border border-gray-700">
                                <img src="{{ $screenshotUrl }}" alt="{{ $project->title }} screenshot" class="w-full h-48 object-cover hover:scale-105 transition duration-300">
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1 space-y-6">
                {{-- Tech Stack --}}
                @if($project->tech_stack && count($project->tech_stack) > 0)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Tech Stack</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->tech_stack as $tech)
                            <span class="px-3 py-1 bg-gray-800 text-gray-300 text-sm rounded-lg">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Links --}}
                @if($project->github_url || $project->live_url || $project->report_url)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Links</h3>
                    <div class="space-y-3">
                        @if($project->github_url)
                            <a href="{{ $project->github_url }}" class="flex items-center gap-2 text-sm text-gray-300 hover:text-blue-400 transition" target="_blank" rel="noopener noreferrer">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                View on GitHub
                            </a>
                        @endif
                        @if($project->live_url)
                            <a href="{{ $project->live_url }}" class="flex items-center gap-2 text-sm text-gray-300 hover:text-blue-400 transition" target="_blank" rel="noopener noreferrer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                Live Demo
                            </a>
                        @endif
                        @if($project->report_url)
                            <a href="{{ $project->report_url }}" class="flex items-center gap-2 text-sm text-gray-300 hover:text-blue-400 transition" target="_blank" rel="noopener noreferrer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Download Report PDF
                            </a>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Project Info --}}
                @if($project->course || $project->team_size || $project->duration || $project->semester)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Project Info</h3>
                    <div class="space-y-3 text-sm">
                        @if($project->course)
                            <div class="flex justify-between">
                                <span class="text-gray-400">Course:</span>
                                <span class="text-gray-200">{{ $project->course }}</span>
                            </div>
                        @endif
                        @if($project->team_size)
                            <div class="flex justify-between">
                                <span class="text-gray-400">Team Size:</span>
                                <span class="text-gray-200">{{ $project->team_size }} members</span>
                            </div>
                        @endif
                        @if($project->duration)
                            <div class="flex justify-between">
                                <span class="text-gray-400">Duration:</span>
                                <span class="text-gray-200">{{ $project->duration }}</span>
                            </div>
                        @endif
                        @if($project->semester)
                            <div class="flex justify-between">
                                <span class="text-gray-400">Semester:</span>
                                <span class="text-gray-200">{{ $project->semester }}</span>
                            </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Back Button --}}
        <div class="mt-12 pt-8 border-t border-gray-800">
            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-gray-400 hover:text-blue-400 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Back to All Projects
            </a>
        </div>
    </div>
</section>
@endsection
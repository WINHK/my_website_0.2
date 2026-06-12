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

        {{-- Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                {{-- Overview --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Overview</h2>
                    <p class="text-gray-300 leading-relaxed">{{ $project->overview }}</p>
                </div>

                {{-- Features --}}
                @if($project->features)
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
                @if($project->challenges)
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
                @if($project->screenshots)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h2 class="text-xl font-semibold text-white mb-4">Screenshots</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($project->screenshots as $screenshot)
                            <div class="bg-gray-800 rounded-lg aspect-video flex items-center justify-center text-gray-500 text-sm">
                                {{ $screenshot }}
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Sidebar --}}
            <div class="lg:col-span-1 space-y-6">
                {{-- Tech Stack --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Tech Stack</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach($project->tech_stack as $tech)
                            <span class="px-3 py-1 bg-gray-800 text-gray-300 text-sm rounded-lg">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>

                {{-- Links --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Links</h3>
                    <div class="space-y-3">
                        @if($project->github_url)
                            <a href="{{ $project->github_url }}" class="flex items-center gap-2 text-sm text-gray-300 hover:text-blue-400 transition" target="_blank">
                                ⟨/⟩ View on GitHub
                            </a>
                        @endif
                        @if($project->live_url)
                            <a href="{{ $project->live_url }}" class="flex items-center gap-2 text-sm text-gray-300 hover:text-blue-400 transition" target="_blank">
                                ↗ Live Demo
                            </a>
                        @endif
                        @if($project->report_url)
                            <a href="{{ $project->report_url }}" class="flex items-center gap-2 text-sm text-gray-300 hover:text-blue-400 transition" target="_blank">
                                📄 Download Report PDF
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Project Info --}}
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
            </div>
        </div>
    </div>
</section>
@endsection
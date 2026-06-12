@extends('layouts.app')

@section('title', 'Skills — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a>
            <span class="mx-2">›</span>
            <span class="text-gray-200">Skills</span>
        </nav>

        {{-- Header --}}
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">Capabilities</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">Technical Skills</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                A comprehensive overview of my technical toolkit and proficiency levels.
            </p>
        </div>

        {{-- Skills Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($skills as $category => $categorySkills)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h3 class="text-xl font-semibold text-white mb-6">{{ $category }}</h3>
                    <div class="space-y-4">
                        @foreach($categorySkills as $skill)
                            <div class="flex items-center justify-between">
                                <span class="text-gray-300">{{ $skill->name }}</span>
                                <span class="px-3 py-1 text-xs rounded-full
                                    @if($skill->level === 'Advanced') bg-green-500/10 text-green-400 border border-green-500/30
                                    @elseif($skill->level === 'Intermediate') bg-yellow-500/10 text-yellow-400 border border-yellow-500/30
                                    @else bg-blue-500/10 text-blue-400 border border-blue-500/30
                                    @endif">
                                    {{ $skill->level }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
@extends('layouts.app')

@section('title', 'Projects — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a>
            <span class="mx-2">›</span>
            <span class="text-gray-200">Projects</span>
        </nav>

        {{-- Header --}}
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">My Work</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">Projects</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Explore my portfolio of academic, personal, and professional projects.
            </p>
        </div>

        {{-- Category Filter --}}
        <div class="flex flex-wrap justify-center gap-3 mb-10">
            <a href="{{ route('projects.index') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition {{ !$category ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                All Projects
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('projects.index', ['category' => $cat]) }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $category === $cat ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        {{-- Project Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($projects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>
    </div>
</section>
@endsection
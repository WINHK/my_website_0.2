@extends('layouts.app')

@section('title', 'Projects — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">My Projects</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">A collection of academic and personal projects showcasing my skills and experience.</p>
        </div>

        {{-- Category Filter --}}
        <div class="flex flex-wrap justify-center gap-2 mb-10">
            <a href="{{ route('projects.index') }}"
               class="px-4 py-2 rounded-lg text-sm font-medium transition {{ !$category ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                All
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('projects.index', ['category' => $cat]) }}"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition {{ $category === $cat ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        {{-- Project Grid --}}
        @if($projects->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @else
            <div class="text-center py-16">
                <p class="text-gray-500 text-lg">No projects found in this category.</p>
            </div>
        @endif
    </div>
</section>
@endsection
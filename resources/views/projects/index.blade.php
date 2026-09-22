@extends('layouts.app')

@section('title', 'Projects — Portfolio')

@section('content')
<section class="overflow-hidden pt-24 pb-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

        {{-- Animated page introduction --}}
        <div data-page-intro>
            {{-- Breadcrumb --}}
            <nav
                data-page-intro-item
                class="mb-8 text-sm text-gray-400"
                aria-label="Breadcrumb"
            >
                <a
                    href="{{ route('home') }}"
                    data-motion-link
                    class="inline-block transition-colors hover:text-blue-400"
                >
                    {{ __('messages.breadcrumb.home') }}
                </a>

                <span class="mx-2" aria-hidden="true">›</span>

                <span class="text-gray-200" aria-current="page">
                    {{ __('messages.projects.breadcrumb') }}
                </span>
            </nav>

            {{-- Header --}}
            <header class="mb-12 text-center">
                <p
                    data-page-intro-item
                    class="mb-2 text-sm font-medium uppercase tracking-wider text-blue-400"
                >
                    {{ __('messages.home.portfolio') }}
                </p>

                <h1
                    data-page-intro-item
                    class="mb-4 text-3xl font-bold text-white sm:text-4xl"
                >
                    {{ __('messages.projects.my_projects') }}
                </h1>

                <p
                    data-page-intro-item
                    class="mx-auto max-w-2xl leading-relaxed text-gray-400"
                >
                    A collection of academic and personal projects
                    showcasing my skills and experience.
                </p>
            </header>
        </div>

        {{-- Animated category filter --}}
        <nav
            data-reveal
            aria-label="Project category filter"
            class="mb-10"
        >
            <div
                data-chip-group
                class="flex flex-wrap justify-center gap-2"
            >
                <a
                    href="{{ route('projects.index') }}"
                    data-chip
                    data-filter-button
                    @if(!$category)
                        aria-current="page"
                    @endif
                    class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-medium transition-colors
                        {{ !$category
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                            : 'border border-gray-700 bg-gray-800 text-gray-300 hover:border-gray-600 hover:bg-gray-700'
                        }}"
                >
                    All
                </a>

                @foreach($categories as $cat)
                    <a
                        href="{{ route('projects.index', ['category' => $cat]) }}"
                        data-chip
                        data-filter-button
                        @if($category === $cat)
                            aria-current="page"
                        @endif
                        class="inline-flex items-center rounded-lg px-4 py-2 text-sm font-medium transition-colors
                            {{ $category === $cat
                                ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20'
                                : 'border border-gray-700 bg-gray-800 text-gray-300 hover:border-gray-600 hover:bg-gray-700'
                            }}"
                    >
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </nav>

        {{-- Project grid --}}
        @if($projects->count() > 0)
            <div
                data-reveal-group
                class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3"
            >
                @foreach($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @else
            {{-- Empty state --}}
            <div
                data-reveal
                class="rounded-xl border border-gray-800 bg-gray-900 px-6 py-16 text-center"
            >
                <div
                    data-empty-state-icon
                    aria-hidden="true"
                    class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full border border-blue-500/20 bg-blue-500/10 font-mono text-2xl text-blue-400"
                >
                    &lt;/&gt;
                </div>

                <h2 class="mb-2 text-xl font-semibold text-white">
                    No projects found
                </h2>

                <p class="text-gray-500">
                    No projects were found in this category.
                </p>

                @if($category)
                    <a
                        href="{{ route('projects.index') }}"
                        data-animated-button
                        data-arrow-link
                        class="mt-6 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-lg shadow-blue-600/20 transition-colors hover:bg-blue-700"
                    >
                        <span>View All Projects</span>

                        <svg
                            data-arrow
                            class="h-4 w-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3"
                            />
                        </svg>
                    </a>
                @endif
            </div>
        @endif
    </div>
</section>
@endsection
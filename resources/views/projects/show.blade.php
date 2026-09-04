@extends('layouts.app')

@section('title', $project->title . ' — Portfolio')

@section('content')
<section class="overflow-hidden pt-24 pb-20">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

        {{-- Page introduction --}}
        <div data-page-intro>
            {{-- Breadcrumb --}}
            <nav
                data-page-intro-item
                class="mb-8 flex flex-wrap items-center gap-y-2 text-sm text-gray-400"
                aria-label="Breadcrumb"
            >
                <a
                    href="{{ route('home') }}"
                    data-motion-link
                    class="inline-block transition-colors hover:text-blue-400"
                >
                    Home
                </a>

                <span class="mx-2" aria-hidden="true">›</span>

                <a
                    href="{{ route('projects.index') }}"
                    data-motion-link
                    class="inline-block transition-colors hover:text-blue-400"
                >
                    Projects
                </a>

                <span class="mx-2" aria-hidden="true">›</span>

                <span class="max-w-full truncate text-gray-200">
                    {{ $project->title }}
                </span>
            </nav>

            {{-- Header --}}
            <header class="mb-8">
                <p
                    data-page-intro-item
                    class="mb-2 text-sm font-medium uppercase tracking-wider text-blue-400"
                >
                    Project Details
                </p>

                <div
                    data-page-intro-item
                    class="flex flex-wrap items-center gap-3"
                >
                    <h1 class="text-3xl font-bold text-white sm:text-4xl">
                        {{ $project->title }}
                    </h1>

                    <span class="rounded-full border border-blue-500/30 bg-blue-500/10 px-3 py-1 text-xs text-blue-400">
                        {{ $project->category }}
                    </span>

                    <span class="rounded-full border px-3 py-1 text-xs
                        {{ $project->status === 'published'
                            ? 'border-green-500/30 bg-green-500/10 text-green-400'
                            : 'border-yellow-500/30 bg-yellow-500/10 text-yellow-400'
                        }}"
                    >
                        {{ $project->status === 'published' ? 'Completed' : 'Draft' }}
                    </span>

                    @if($project->is_featured)
                        <span
                            data-featured-badge
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-yellow-500 text-xs font-bold text-gray-900 shadow-lg shadow-yellow-500/20"
                            title="Featured project"
                            aria-label="Featured project"
                        >
                            ★
                        </span>
                    @endif
                </div>

                @if($project->description)
                    <p
                        data-page-intro-item
                        class="mt-4 max-w-3xl text-base leading-relaxed text-gray-400"
                    >
                        {{ $project->description }}
                    </p>
                @endif
            </header>
        </div>

        {{-- Hero image --}}
        @if($project->thumbnail_url)
            <div
                data-reveal
                data-image-hover
                class="relative mb-8 overflow-hidden rounded-xl border border-gray-800 bg-gray-900 shadow-2xl shadow-black/20"
            >
                <img
                    data-image-hover-target
                    src="{{ $project->thumbnail_url }}"
                    alt="{{ $project->title }}"
                    class="h-64 w-full object-cover sm:h-80 lg:h-96"
                >

                <div
                    data-image-overlay
                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-gray-950/50 via-transparent to-transparent opacity-20"
                ></div>
            </div>
        @endif

        {{-- Main content --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">

            {{-- Main column --}}
            <main class="space-y-8 lg:col-span-2">
                {{-- Overview --}}
                @if($project->overview)
                    <article
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
                    >
                        <h2 class="mb-4 flex items-center gap-3 text-xl font-semibold text-white">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500/10 text-blue-400">
                                ◎
                            </span>
                            Overview
                        </h2>

                        <p class="whitespace-pre-line leading-relaxed text-gray-300">{{ $project->overview }}</p>
                    </article>
                @elseif($project->description)
                    <article
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
                    >
                        <h2 class="mb-4 flex items-center gap-3 text-xl font-semibold text-white">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500/10 text-blue-400">
                                ≡
                            </span>
                            Description
                        </h2>

                        <p class="whitespace-pre-line leading-relaxed text-gray-300">{{ $project->description }}</p>
                    </article>
                @endif

                {{-- Features --}}
                @if($project->features && count($project->features) > 0)
                    <article
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
                    >
                        <h2 class="mb-5 flex items-center gap-3 text-xl font-semibold text-white">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-green-500/10 text-green-400">
                                ✓
                            </span>
                            Key Features
                        </h2>

                        <ul
                            data-list-group
                            class="space-y-3"
                        >
                            @foreach($project->features as $feature)
                                <li
                                    data-list-item
                                    class="flex items-start gap-3 rounded-lg bg-gray-800/40 p-3 text-gray-300"
                                >
                                    <span
                                        class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-green-500/10 text-xs text-green-400"
                                        aria-hidden="true"
                                    >
                                        ✓
                                    </span>

                                    <span class="leading-relaxed">
                                        {{ $feature }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endif

                {{-- Role --}}
                @if($project->role_description)
                    <article
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
                    >
                        <h2 class="mb-4 flex items-center gap-3 text-xl font-semibold text-white">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-500/10 text-purple-400">
                                ◉
                            </span>
                            My Role
                        </h2>

                        <p class="whitespace-pre-line leading-relaxed text-gray-300">{{ $project->role_description }}</p>
                    </article>
                @endif

                {{-- Challenges --}}
                @if($project->challenges && count($project->challenges) > 0)
                    <article
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
                    >
                        <h2 class="mb-5 flex items-center gap-3 text-xl font-semibold text-white">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-yellow-500/10 text-yellow-400">
                                !
                            </span>
                            Challenges &amp; Solutions
                        </h2>

                        <ul
                            data-list-group
                            class="space-y-3"
                        >
                            @foreach($project->challenges as $challenge)
                                <li
                                    data-list-item
                                    class="flex items-start gap-3 rounded-lg bg-gray-800/40 p-3 text-gray-300"
                                >
                                    <span
                                        class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-400"
                                        aria-hidden="true"
                                    ></span>

                                    <span class="leading-relaxed">
                                        {{ $challenge }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endif

                {{-- Screenshots --}}
                @if($project->screenshot_urls && count($project->screenshot_urls) > 0)
                    <section
                        data-reveal
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 sm:p-8"
                    >
                        <h2 class="mb-5 flex items-center gap-3 text-xl font-semibold text-white">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-500/10 text-blue-400">
                                ▣
                            </span>
                            Screenshots
                        </h2>

                        <div
                            data-reveal-group
                            class="grid grid-cols-1 gap-4 sm:grid-cols-2"
                        >
                            @foreach($project->screenshot_urls as $index => $screenshotUrl)
                                <figure
                                    data-reveal-card
                                    data-image-hover
                                    class="relative overflow-hidden rounded-lg border border-gray-700 bg-gray-950"
                                >
                                    <img
                                        data-image-hover-target
                                        src="{{ $screenshotUrl }}"
                                        alt="{{ $project->title }} screenshot {{ $index + 1 }}"
                                        loading="lazy"
                                        class="h-48 w-full object-cover"
                                    >

                                    <div
                                        data-image-overlay
                                        class="pointer-events-none absolute inset-0 bg-blue-500/10 opacity-0"
                                    ></div>
                                </figure>
                            @endforeach
                        </div>
                    </section>
                @endif
            </main>

            {{-- Sidebar --}}
            <aside class="space-y-6 lg:col-span-1">
                {{-- Technology stack --}}
                @if($project->tech_stack && count($project->tech_stack) > 0)
                    <section
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700"
                    >
                        <h2 class="mb-4 text-lg font-semibold text-white">
                            Tech Stack
                        </h2>

                        <div
                            data-chip-group
                            class="flex flex-wrap gap-2"
                        >
                            @foreach($project->tech_stack as $tech)
                                <span
                                    data-chip
                                    class="inline-flex rounded-lg border border-gray-700 bg-gray-800 px-3 py-1 text-sm text-gray-300"
                                >
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Project links --}}
                @if($project->github_url || $project->live_url || $project->report_url)
                    <section
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700"
                    >
                        <h2 class="mb-4 text-lg font-semibold text-white">
                            Project Links
                        </h2>

                        <div class="space-y-2">
                            @if($project->github_url)
                                <a
                                    href="{{ $project->github_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-sidebar-link
                                    class="flex items-center justify-between gap-3 rounded-lg bg-gray-800/50 px-3 py-2.5 text-sm text-gray-300 transition-colors hover:bg-gray-800 hover:text-blue-400"
                                >
                                    <span class="flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.5 11.5 0 0112 6.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/>
                                        </svg>
                                        View on GitHub
                                    </span>

                                    <span data-sidebar-link-arrow aria-hidden="true">↗</span>
                                </a>
                            @endif

                            @if($project->live_url)
                                <a
                                    href="{{ $project->live_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-sidebar-link
                                    class="flex items-center justify-between gap-3 rounded-lg bg-gray-800/50 px-3 py-2.5 text-sm text-gray-300 transition-colors hover:bg-gray-800 hover:text-blue-400"
                                >
                                    <span class="flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        Live Demo
                                    </span>

                                    <span data-sidebar-link-arrow aria-hidden="true">↗</span>
                                </a>
                            @endif

                            @if($project->report_url)
                                <a
                                    href="{{ $project->report_url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    data-sidebar-link
                                    class="flex items-center justify-between gap-3 rounded-lg bg-gray-800/50 px-3 py-2.5 text-sm text-gray-300 transition-colors hover:bg-gray-800 hover:text-blue-400"
                                >
                                    <span class="flex items-center gap-2">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        Download Report
                                    </span>

                                    <span data-sidebar-link-arrow aria-hidden="true">↓</span>
                                </a>
                            @endif
                        </div>
                    </section>
                @endif

                {{-- Project information --}}
                @if($project->course || $project->team_size || $project->duration || $project->semester)
                    <section
                        data-reveal
                        data-hover-card
                        class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700"
                    >
                        <h2 class="mb-4 text-lg font-semibold text-white">
                            Project Info
                        </h2>

                        <dl
                            data-list-group
                            class="space-y-3 text-sm"
                        >
                            @if($project->course)
                                <div
                                    data-list-item
                                    class="flex items-start justify-between gap-4 border-b border-gray-800 pb-3"
                                >
                                    <dt class="text-gray-400">Course</dt>
                                    <dd class="text-right text-gray-200">
                                        {{ $project->course }}
                                    </dd>
                                </div>
                            @endif

                            @if($project->team_size)
                                <div
                                    data-list-item
                                    class="flex items-start justify-between gap-4 border-b border-gray-800 pb-3"
                                >
                                    <dt class="text-gray-400">Team Size</dt>
                                    <dd class="text-right text-gray-200">
                                        {{ $project->team_size }}
                                        {{ Str::plural('member', $project->team_size) }}
                                    </dd>
                                </div>
                            @endif

                            @if($project->duration)
                                <div
                                    data-list-item
                                    class="flex items-start justify-between gap-4 border-b border-gray-800 pb-3"
                                >
                                    <dt class="text-gray-400">Duration</dt>
                                    <dd class="text-right text-gray-200">
                                        {{ $project->duration }}
                                    </dd>
                                </div>
                            @endif

                            @if($project->semester)
                                <div
                                    data-list-item
                                    class="flex items-start justify-between gap-4"
                                >
                                    <dt class="text-gray-400">Semester</dt>
                                    <dd class="text-right text-gray-200">
                                        {{ $project->semester }}
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </section>
                @endif
            </aside>
        </div>

        {{-- Back button --}}
        <div
            data-reveal
            class="mt-12 border-t border-gray-800 pt-8"
        >
            <a
                href="{{ route('projects.index') }}"
                data-arrow-link
                data-arrow-direction="-1"
                class="inline-flex items-center gap-2 text-gray-400 transition-colors hover:text-blue-400"
            >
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
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"
                    />
                </svg>

                <span>Back to All Projects</span>
            </a>
        </div>
    </div>
</section>
@endsection
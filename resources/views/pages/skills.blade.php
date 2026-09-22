@extends('layouts.app')

@section('title', 'Skills')

@section('content')
<section class="pt-24 pb-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page introduction --}}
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
                    class="inline-block hover:text-blue-400 transition-colors"
                >
                    {{ __('messages.breadcrumb.home') }}
                </a>

                <span class="mx-2" aria-hidden="true">›</span>
                <span class="text-gray-200">{{ __('messages.skills.breadcrumb') }}</span>
            </nav>

            {{-- Header --}}
            <div class="text-center mb-12">
                <p
                    data-page-intro-item
                    class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2"
                >
                    {{ __('messages.home.expertise') }}
                </p>

                <h1
                    data-page-intro-item
                    class="text-3xl sm:text-4xl font-bold text-white mb-4"
                >
                    {{ __('messages.home.technical_skills') }}
                </h1>

                <p
                    data-page-intro-item
                    class="text-gray-400 max-w-2xl mx-auto"
                >
                    {{ __('messages.home.skills_description') }}
                </p>
            </div>
        </div>

        {{-- Skills grid --}}
        <div
            data-reveal-group
            class="grid grid-cols-1 md:grid-cols-2 gap-8"
        >
            @forelse($skills as $category => $categorySkills)
                <article
                    data-reveal-card
                    data-hover-card
                    class="bg-gray-900 border border-gray-800 rounded-xl p-6 sm:p-8 hover:border-blue-500/30 hover:shadow-xl hover:shadow-blue-500/5 transition-colors"
                >
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="text-xl font-semibold text-white">
                            {{ $category }}
                        </h2>

                        <span class="px-2.5 py-1 bg-gray-800 border border-gray-700 rounded-full text-xs text-gray-400">
                            {{ $categorySkills->count() }}
                            {{ Str::plural('skill', $categorySkills->count()) }}
                        </span>
                    </div>

                    <div
                        data-list-group
                        class="space-y-3"
                    >
                        @foreach($categorySkills as $skill)
                            <div
                                data-list-item
                                class="group flex items-center justify-between gap-4 p-3 -mx-3 rounded-lg hover:bg-gray-800/70 transition-colors"
                            >
                                <div class="flex items-center gap-3 min-w-0">
                                    <span
                                        class="w-2 h-2 shrink-0 rounded-full
                                            @if($skill->level === 'Advanced')
                                                bg-green-400
                                            @elseif($skill->level === 'Intermediate')
                                                bg-yellow-400
                                            @else
                                                bg-blue-400
                                            @endif"
                                    ></span>

                                    <span class="text-gray-300 group-hover:text-white transition-colors">
                                        {{ $skill->name }}
                                    </span>
                                </div>

                                <span
                                    class="shrink-0 px-3 py-1 text-xs rounded-full
                                        @if($skill->level === 'Advanced')
                                            bg-green-500/10 text-green-400 border border-green-500/30
                                        @elseif($skill->level === 'Intermediate')
                                            bg-yellow-500/10 text-yellow-400 border border-yellow-500/30
                                        @else
                                            bg-blue-500/10 text-blue-400 border border-blue-500/30
                                        @endif"
                                >
                                    {{ $skill->level }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </article>
            @empty
                <div
                    data-reveal
                    class="md:col-span-2 bg-gray-900 border border-gray-800 rounded-xl p-8 text-center"
                >
                    <p class="text-gray-400">
                        No skills have been added yet.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- Legend --}}
        <div
            data-reveal
            class="mt-10 max-w-2xl mx-auto bg-gray-900/60 border border-gray-800 rounded-xl p-5"
        >
            <p class="text-sm font-medium text-gray-300 text-center mb-4">
                Proficiency Levels
            </p>

            <div class="flex flex-wrap items-center justify-center gap-4">
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-green-400"></span>
                    <span class="text-xs text-gray-400">Advanced</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-yellow-400"></span>
                    <span class="text-xs text-gray-400">Intermediate</span>
                </div>

                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-400"></span>
                    <span class="text-xs text-gray-400">
                        Beginner / Familiar
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
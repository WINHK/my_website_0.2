@extends('layouts.app')

@section('title', 'About')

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
                <span class="text-gray-200">{{ __('messages.about.breadcrumb') }}</span>
            </nav>

            {{-- Header --}}
            <div class="text-center mb-12">
                <p
                    data-page-intro-item
                    class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2"
                >
                    {{ __('messages.about.about_me') }}
                </p>

                <h1
                    data-page-intro-item
                    class="text-3xl sm:text-4xl font-bold text-white mb-4"
                >
                    {{ __('messages.about.get_to_know') }}
                </h1>

                <p
                    data-page-intro-item
                    class="text-gray-400 max-w-2xl mx-auto"
                >
                    {{ __('messages.about.description') }}
                </p>
            </div>
        </div>

        {{-- Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

            {{-- Profile card --}}
            <aside class="lg:col-span-1">
                <div
                    data-reveal
                    data-hover-card
                    class="bg-gray-900 border border-gray-800 rounded-xl p-6 text-center lg:sticky lg:top-24 hover:border-blue-500/30 hover:shadow-xl hover:shadow-blue-500/5 transition-colors"
                >
                    <div
                        data-motion-icon-parent
                        class="inline-block"
                    >
                        <div
                            data-motion-icon
                            class="w-32 h-32 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center text-4xl shadow-xl shadow-blue-500/20"
                        >
                            📷
                        </div>
                    </div>

                    <h2 class="text-xl font-semibold text-white">
                        {{ __('messages.about.me') }}
                    </h2>

                    <p class="text-sm text-gray-400 mt-1">
                        {{ __('messages.about.role') }}
                    </p>

                    <div
                        data-list-group
                        class="mt-6 space-y-4 text-left"
                    >
                        <div
                            data-list-item
                            class="flex items-center gap-3 text-sm"
                        >
                            <span
                                class="w-9 h-9 shrink-0 rounded-lg bg-blue-500/10 flex items-center justify-center"
                                aria-hidden="true"
                            >
                                🎓
                            </span>

                            <div>
                                <p class="text-gray-400">Education</p>
                                <p class="text-gray-200">
                                    BSc Computer Science, HKUST
                                </p>
                            </div>
                        </div>

                        <div
                            data-list-item
                            class="flex items-center gap-3 text-sm"
                        >
                            <span
                                class="w-9 h-9 shrink-0 rounded-lg bg-blue-500/10 flex items-center justify-center"
                                aria-hidden="true"
                            >
                                📍
                            </span>

                            <div>
                                <p class="text-gray-400">Location</p>
                                <p class="text-gray-200">Hong Kong</p>
                            </div>
                        </div>

                        <div
                            data-list-item
                            class="flex items-center gap-3 text-sm"
                        >
                            <span
                                class="w-9 h-9 shrink-0 rounded-lg bg-blue-500/10 flex items-center justify-center"
                                aria-hidden="true"
                            >
                                🌐
                            </span>

                            <div>
                                <p class="text-gray-400">Languages</p>
                                <p class="text-gray-200">
                                    Cantonese, English, Mandarin
                                </p>
                            </div>
                        </div>

                        <div
                            data-list-item
                            class="flex items-center gap-3 text-sm"
                        >
                            <span
                                class="w-9 h-9 shrink-0 rounded-lg bg-blue-500/10 flex items-center justify-center"
                                aria-hidden="true"
                            >
                                🎯
                            </span>

                            <div>
                                <p class="text-gray-400">Goal</p>
                                <p class="text-gray-200">
                                    Software Engineer / Full-Stack
                                    Developer
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Biography --}}
            <div class="lg:col-span-2 space-y-6">
                <article
                    data-reveal
                    data-hover-card
                    class="bg-gray-900 border border-gray-800 rounded-xl p-6 sm:p-8 hover:border-gray-700 transition-colors"
                >
                    <h2 class="text-lg font-semibold text-white mb-4">
                        My Background
                    </h2>

                    <div class="prose prose-invert max-w-none space-y-4">
                        <p class="text-gray-300 leading-relaxed">
                            I am a Computer Science undergraduate at The
                            Hong Kong University of Science and Technology
                            (HKUST), specializing in full-stack web
                            architectures, interactive application
                            development, and game programming.
                        </p>

                        <p class="text-gray-300 leading-relaxed">
                            Backed by strong core fundamentals in algorithms
                            and system administration, I build scalable
                            systems using Laravel, PHP, Bootstrap, Python,
                            and C++, alongside deploying custom Linux server
                            environments.
                        </p>

                        <p class="text-gray-300 leading-relaxed">
                            I am actively seeking software trainee
                            opportunities where I can apply my development
                            toolkit to build high-utility, user-centric
                            software solutions.
                        </p>
                    </div>
                </article>

                {{-- Technical interests --}}
                <article
                    data-reveal
                    data-hover-card
                    class="bg-gray-900 border border-gray-800 rounded-xl p-6 sm:p-8 hover:border-gray-700 transition-colors"
                >
                    <h2 class="text-lg font-semibold text-white mb-4">
                        Technical Interests
                    </h2>

                    <div
                        data-chip-group
                        class="flex flex-wrap gap-3"
                    >
                        @foreach([
                            'Full-Stack Development',
                            'Machine Learning',
                            'Cloud Computing',
                            'System Design',
                            'Open Source',
                            'UI/UX Design',
                            'DevOps',
                            'Distributed Systems'
                        ] as $interest)
                            <span
                                data-chip
                                class="inline-block px-4 py-2 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-sm rounded-full"
                            >
                                {{ $interest }}
                            </span>
                        @endforeach
                    </div>
                </article>

                {{-- Career focus --}}
                <article
                    data-reveal
                    data-hover-card
                    class="bg-gradient-to-br from-blue-500/10 to-purple-500/10 border border-blue-500/20 rounded-xl p-6 sm:p-8"
                >
                    <h2 class="text-lg font-semibold text-white mb-3">
                        Current Focus
                    </h2>

                    <p class="text-gray-300 leading-relaxed">
                        I am currently strengthening my full-stack
                        development skills, exploring scalable software
                        architecture, and building practical projects that
                        solve real-world problems.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>
@endsection
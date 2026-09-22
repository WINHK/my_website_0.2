@extends('layouts.app')

@section('title', 'Resume')

@section('content')
<section class="overflow-hidden pt-24 pb-20">
    <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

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
                    class="inline-block transition-colors hover:text-blue-400"
                >
                    {{ __('messages.breadcrumb.home') }}
                </a>

                <span class="mx-2" aria-hidden="true">›</span>
                <span class="text-gray-200">{{ __('messages.resume.breadcrumb') }}</span>
            </nav>

            {{-- Header --}}
            <header class="mb-12 text-center">
                <p
                    data-page-intro-item
                    class="mb-2 text-sm font-medium uppercase tracking-wider text-blue-400"
                >
                    {{ __('messages.footer.academic') }}
                </p>

                <h1
                    data-page-intro-item
                    class="mb-4 text-3xl font-bold text-white sm:text-4xl"
                >
                    {{ __('messages.resume.title') }}
                </h1>

                <p
                    data-page-intro-item
                    class="mx-auto max-w-2xl text-gray-400"
                >
                    {{ __('messages.resume.download_cv') }}
                </p>
            </header>
        </div>

        <div class="space-y-8">
            {{-- Summary --}}
            <article
                data-reveal
                data-hover-card
                class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
            >
                <h2 class="mb-6 flex items-center gap-3 text-xl font-semibold text-white">
                    <span
                        data-section-icon
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-500/10 text-lg text-blue-400"
                    >
                        📋
                    </span>

                    Summary
                </h2>

                <p class="leading-relaxed text-gray-300">
                    I am currently pursuing a BEng/BSc in Computer Science.
                    My interests and experience are rooted in web and
                    application development, game programming, and Linux
                    system administration. I am eager to strengthen my
                    development skills and contribute to practical,
                    user-focused software projects.
                </p>
            </article>

            {{-- Education --}}
            <article
                data-reveal
                data-hover-card
                class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
            >
                <h2 class="mb-6 flex items-center gap-3 text-xl font-semibold text-white">
                    <span
                        data-section-icon
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-500/10 text-lg text-blue-400"
                    >
                        🎓
                    </span>

                    Education
                </h2>

                <div
                    data-timeline-item
                    class="relative border-l-2 border-blue-500/50 pl-6"
                >
                    <span class="absolute -left-[7px] top-1 h-3 w-3 rounded-full bg-blue-400 ring-4 ring-blue-500/10"></span>

                    <h3 class="text-lg font-medium text-white">
                        BEng/BSc in Computer Science
                    </h3>

                    <p class="mt-1 text-sm text-blue-400">
                        The Hong Kong University of Science and Technology
                    </p>

                    <p class="mt-3 text-sm leading-relaxed text-gray-400">
                        Coursework and practical experience in software
                        development, algorithms, database systems, web
                        technologies, game development, and system
                        administration.
                    </p>
                </div>
            </article>

            {{-- Skill highlights --}}
            <article
                data-reveal
                data-hover-card
                class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
            >
                <h2 class="mb-6 flex items-center gap-3 text-xl font-semibold text-white">
                    <span
                        data-section-icon
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-500/10 text-lg text-purple-400"
                    >
                        🧠
                    </span>

                    Skill Highlights
                </h2>

                <div
                    data-list-group
                    class="grid gap-4 sm:grid-cols-2"
                >
                    <div
                        data-list-item
                        class="flex items-start gap-3 rounded-lg border border-gray-800 bg-gray-800/40 p-4"
                    >
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-500/10 text-sm text-blue-400">
                            ✓
                        </span>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Responsive web and database application
                            development using Bootstrap, PHP, Laravel,
                            JSON, SQL, Python, C++, and RESTful APIs.
                        </p>
                    </div>

                    <div
                        data-list-item
                        class="flex items-start gap-3 rounded-lg border border-gray-800 bg-gray-800/40 p-4"
                    >
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-500/10 text-sm text-blue-400">
                            ✓
                        </span>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Linux server setup, deployment, administration,
                            maintenance, and troubleshooting.
                        </p>
                    </div>

                    <div
                        data-list-item
                        class="flex items-start gap-3 rounded-lg border border-gray-800 bg-gray-800/40 p-4"
                    >
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-500/10 text-sm text-blue-400">
                            ✓
                        </span>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Single-player 3D and 2D mobile game development
                            using Unity.
                        </p>
                    </div>

                    <div
                        data-list-item
                        class="flex items-start gap-3 rounded-lg border border-gray-800 bg-gray-800/40 p-4"
                    >
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-500/10 text-sm text-blue-400">
                            ✓
                        </span>

                        <p class="text-sm leading-relaxed text-gray-300">
                            3D modelling and game asset development using
                            3ds Max and Photoshop.
                        </p>
                    </div>

                    <div
                        data-list-item
                        class="flex items-start gap-3 rounded-lg border border-gray-800 bg-gray-800/40 p-4 sm:col-span-2"
                    >
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-blue-500/10 text-sm text-blue-400">
                            ✓
                        </span>

                        <p class="text-sm leading-relaxed text-gray-300">
                            Real-time animation and multimedia content
                            creation using 3ds Max, Unity, Photoshop, and
                            Adobe Audition.
                        </p>
                    </div>
                </div>
            </article>

            {{-- Technologies --}}
            <article
                data-reveal
                data-hover-card
                class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
            >
                <h2 class="mb-6 flex items-center gap-3 text-xl font-semibold text-white">
                    <span
                        data-section-icon
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-yellow-500/10 text-lg text-yellow-400"
                    >
                        🛠
                    </span>

                    Technologies
                </h2>

                <div
                    data-chip-group
                    class="flex flex-wrap gap-2"
                >
                    @foreach([
                        'PHP',
                        'Laravel',
                        'Bootstrap',
                        'SQL',
                        'Python',
                        'C++',
                        'JSON',
                        'RESTful APIs',
                        'Unity',
                        '3ds Max',
                        'Photoshop',
                        'Audition',
                        'Linux'
                    ] as $skill)
                        <span
                            data-chip
                            class="inline-flex rounded-lg border border-gray-700 bg-gray-800 px-3 py-1.5 text-sm text-gray-300"
                        >
                            {{ $skill }}
                        </span>
                    @endforeach
                </div>
            </article>

            {{-- Languages --}}
            <article
                data-reveal
                data-hover-card
                class="rounded-xl border border-gray-800 bg-gray-900 p-6 transition-colors hover:border-gray-700 sm:p-8"
            >
                <h2 class="mb-6 flex items-center gap-3 text-xl font-semibold text-white">
                    <span
                        data-section-icon
                        class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-500/10 text-lg text-green-400"
                    >
                        🌐
                    </span>

                    Languages
                </h2>

                <div
                    data-reveal-group
                    class="grid gap-4 sm:grid-cols-3"
                >
                    <div
                        data-reveal-card
                        data-language-card
                        class="rounded-lg border border-gray-700 bg-gray-800 p-4 text-center"
                    >
                        <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-blue-500/10 text-blue-400">
                            粵
                        </div>

                        <p class="font-medium text-white">Cantonese</p>
                        <p class="mt-1 text-sm text-gray-400">Native</p>
                    </div>

                    <div
                        data-reveal-card
                        data-language-card
                        class="rounded-lg border border-gray-700 bg-gray-800 p-4 text-center"
                    >
                        <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-blue-500/10 text-blue-400">
                            EN
                        </div>

                        <p class="font-medium text-white">English</p>
                        <p class="mt-1 text-sm text-gray-400">Fluent</p>
                    </div>

                    <div
                        data-reveal-card
                        data-language-card
                        class="rounded-lg border border-gray-700 bg-gray-800 p-4 text-center"
                    >
                        <div class="mx-auto mb-3 flex h-10 w-10 items-center justify-center rounded-full bg-blue-500/10 text-blue-400">
                            普
                        </div>

                        <p class="font-medium text-white">Mandarin</p>
                        <p class="mt-1 text-sm text-gray-400">
                            Conversational
                        </p>
                    </div>
                </div>
            </article>

            {{-- Download --}}
            <section
                data-reveal
                data-download-card
                class="relative overflow-hidden rounded-xl border border-gray-800 bg-gray-900 p-8 text-center"
            >
                <div
                    data-download-glow
                    class="pointer-events-none absolute left-1/2 top-1/2 h-48 w-48 -translate-x-1/2 -translate-y-1/2 rounded-full bg-blue-500/10 blur-3xl"
                ></div>

                <div class="relative">
                    <div
                        data-download-icon
                        class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl border border-blue-500/20 bg-blue-500/10 text-3xl shadow-lg shadow-blue-500/10"
                    >
                        📄
                    </div>

                    <h2 class="mb-2 text-xl font-semibold text-white">
                        Download My CV
                    </h2>

                    <p class="mb-5 text-sm text-gray-400">
                        Download my full CV in PDF format.
                    </p>

                    @if(Storage::disk('public')->exists('cv/current_cv.pdf'))
                        <a
                            href="{{ route('cv.download') }}"
                            data-animated-button
                            data-download-button
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 font-medium text-white shadow-lg shadow-blue-600/20 transition-colors hover:bg-blue-700"
                        >
                            <svg
                                data-download-arrow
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
                                    d="M12 4v12m0 0l-4-4m4 4l4-4M5 20h14"
                                />
                            </svg>

                            <span>Download CV (PDF)</span>
                        </a>

                        <p class="mt-3 text-xs text-gray-500">
                            Last updated:
                            {{ date(
                                'F Y',
                                Storage::disk('public')->lastModified('cv/current_cv.pdf')
                            ) }}
                        </p>
                    @else
                        <p class="text-sm text-gray-500">
                            CV is not available for download yet.
                        </p>
                    @endif
                </div>
            </section>
        </div>
    </div>
</section>
@endsection
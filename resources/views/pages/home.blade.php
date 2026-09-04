@extends('layouts.app')

@section('title', 'Home')

@section('content')

{{-- Hero Section --}}
<section class="relative min-h-screen flex items-center pt-16 overflow-hidden">

    {{-- Hero Background --}}
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-gray-950 to-purple-900/20"></div>

    {{-- Decorative Background Circles --}}
    <div class="absolute top-1/4 left-10 w-72 h-72 bg-blue-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-10 w-72 h-72 bg-purple-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

            {{-- Text Content --}}
            <div>
                <div
                    data-hero-item
                    class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500/10 border border-blue-500/30 rounded-full text-sm text-blue-400 mb-6"
                >
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Open to Internship Opportunities
                </div>

                <p
                    data-hero-item
                    class="text-lg text-gray-400 mb-2"
                >
                    Hi, I'm
                </p>

                <h1
                    data-hero-item
                    class="text-5xl sm:text-6xl font-bold text-white mb-4"
                >
                    Charlie Tam
                </h1>

                <p
                    data-hero-item
                    class="text-xl text-blue-400 font-medium mb-6"
                >
                    💻 Computer Science Student at HKUST
                </p>

                <p
                    data-hero-item
                    class="text-gray-400 text-lg leading-relaxed mb-8 max-w-lg"
                >
                    Hello! I am currently pursuing a Bachelor’s degree in Computer
                    Science at The Hong Kong University of Science and Technology.
                    Welcome to my website. I hope you can get to know me better
                    through this website.
                </p>

                {{-- Hero Buttons --}}
                <div
                    data-hero-item
                    class="flex flex-wrap gap-4"
                >
                    <a
                        data-animated-button
                        href="{{ route('projects.index') }}"
                        class="inline-block px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
                    >
                        View Projects
                    </a>

                    <a
                        data-animated-button
                        href="{{ route('resume') }}"
                        class="inline-block px-6 py-3 border border-gray-600 hover:border-gray-500 text-gray-300 hover:text-white font-medium rounded-lg transition-colors"
                    >
                        Download CV
                    </a>

                    <a
                        data-animated-button
                        href="{{ route('contact') }}"
                        class="inline-block px-6 py-3 border border-gray-600 hover:border-gray-500 text-gray-300 hover:text-white font-medium rounded-lg transition-colors"
                    >
                        Contact Me
                    </a>
                </div>

                {{-- Stats --}}
                <div
                    data-hero-item
                    class="flex gap-8 mt-12"
                >
                    <div>
                        <p class="text-3xl font-bold text-white">
                            10+
                        </p>

                        <p class="text-sm text-gray-400">
                            Projects
                        </p>
                    </div>

                    <div>
                        <p class="text-3xl font-bold text-white">
                            8+
                        </p>

                        <p class="text-sm text-gray-400">
                            Tech Stacks
                        </p>
                    </div>
                </div>
            </div>

            {{-- Hero Visual --}}
            <div
                data-hero-card
                class="hidden lg:flex justify-center"
            >
                <div class="relative w-full max-w-md">

                    {{-- Background Glow --}}
                    <div
                        data-hero-glow
                        class="absolute -inset-6 bg-gradient-to-r from-blue-600/30 via-purple-600/30 to-cyan-500/30 rounded-3xl blur-3xl pointer-events-none"
                    ></div>

                    {{-- Floating Badge 1 Position --}}
                    <div class="absolute z-20 -top-6 -left-8 rotate-[-6deg]">
                        <div
                            data-floating-badge="first"
                            class="bg-gray-900 border border-blue-500/40 rounded-xl px-4 py-3 shadow-lg shadow-blue-500/10"
                        >
                            <p class="text-xs text-gray-400">
                                Currently learning
                            </p>

                            <p class="text-sm font-semibold text-blue-400">
                                AI + Full Stack
                            </p>
                        </div>
                    </div>

                    {{-- Floating Badge 2 Position --}}
                    <div class="absolute z-20 -bottom-6 -right-8 rotate-[6deg]">
                        <div
                            data-floating-badge="second"
                            class="bg-gray-900 border border-purple-500/40 rounded-xl px-4 py-3 shadow-lg shadow-purple-500/10"
                        >
                            <p class="text-xs text-gray-400">
                                Based in
                            </p>

                            <p class="text-sm font-semibold text-purple-400">
                                HKUST CS
                            </p>
                        </div>
                    </div>

                    {{-- Main Developer Card --}}
                    <div class="relative bg-gray-950/90 border border-gray-700 rounded-2xl overflow-hidden backdrop-blur shadow-2xl">

                        {{-- Window Header --}}
                        <div class="flex items-center justify-between px-5 py-4 border-b border-gray-800 bg-gray-900/80">
                            <div class="flex items-center gap-2">
                                <span class="w-3 h-3 bg-red-400 rounded-full"></span>
                                <span class="w-3 h-3 bg-yellow-400 rounded-full"></span>
                                <span class="w-3 h-3 bg-green-400 rounded-full"></span>
                            </div>

                            <p class="text-xs text-gray-400 font-mono">
                                charlie.dev
                            </p>
                        </div>

                        {{-- Code Area --}}
                        <div class="p-6 font-mono">

                            <div class="flex items-center gap-2 mb-5">
                                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                                <span class="text-xs text-green-400">
                                    System online
                                </span>
                            </div>

                            <div class="space-y-3 text-sm">
                                <p>
                                    <span class="text-purple-400">const</span>
                                    <span class="text-blue-300"> developer</span>
                                    <span class="text-gray-400"> = </span>
                                    <span class="text-yellow-300">'Charlie Tam'</span>
                                </p>

                                <p>
                                    <span class="text-purple-400">role</span>
                                    <span class="text-gray-400">:</span>
                                    <span class="text-green-300">
                                        'CS Student @ HKUST'
                                    </span>
                                </p>

                                <p>
                                    <span class="text-purple-400">focus</span>
                                    <span class="text-gray-400">:</span>
                                    <span class="text-green-300">
                                        ['Web', 'Backend', 'Game', 'APP']
                                    </span>
                                </p>

                                <p class="text-gray-500">
                                    // Hello !!
                                </p>
                            </div>

                            {{-- Progress Section --}}
                            <div class="mt-6 space-y-4">

                                {{-- Frontend --}}
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-gray-300">
                                            Frontend
                                        </span>

                                        <span class="text-blue-400">
                                            80%
                                        </span>
                                    </div>

                                    <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                                        <div
                                            data-progress="80"
                                            class="h-full w-[80%] bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full"
                                        ></div>
                                    </div>
                                </div>

                                {{-- Backend --}}
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-gray-300">
                                            Backend
                                        </span>

                                        <span class="text-purple-400">
                                            55%
                                        </span>
                                    </div>

                                    <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                                        <div
                                            data-progress="55"
                                            class="h-full w-[55%] bg-gradient-to-r from-purple-500 to-pink-400 rounded-full"
                                        ></div>
                                    </div>
                                </div>

                                {{-- Game --}}
                                <div>
                                    <div class="flex justify-between text-xs mb-1">
                                        <span class="text-gray-300">
                                            Game
                                        </span>

                                        <span class="text-green-400">
                                            50%
                                        </span>
                                    </div>

                                    <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                                        <div
                                            data-progress="50"
                                            class="h-full w-[50%] bg-gradient-to-r from-green-500 to-emerald-400 rounded-full"
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            {{-- Tech Pills --}}
                            <div class="flex flex-wrap gap-2 mt-6">
                                <span class="px-3 py-1 bg-blue-500/10 border border-blue-500/30 rounded-full text-xs text-blue-300">
                                    Laravel
                                </span>

                                <span class="px-3 py-1 bg-cyan-500/10 border border-cyan-500/30 rounded-full text-xs text-cyan-300">
                                    React
                                </span>

                                <span class="px-3 py-1 bg-yellow-500/10 border border-yellow-500/30 rounded-full text-xs text-yellow-300">
                                    MariaDB
                                </span>

                                <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/30 rounded-full text-xs text-purple-300">
                                    AI
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- Featured Projects --}}
<section class="py-20 bg-gray-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div
            data-reveal
            class="text-center mb-12"
        >
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">
                Portfolio
            </p>

            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
                Featured Projects
            </h2>

            <p class="text-gray-400 max-w-2xl mx-auto">
                A selection of my recent work spanning web development,
                AI/ML, and software engineering.
            </p>
        </div>

        {{-- Project Cards --}}
        <div
            data-reveal-group
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
        >
            @forelse($featuredProjects as $project)
                <div
                    data-reveal-card
                    data-hover-card
                    class="h-full"
                >
                    <x-project-card :project="$project" />
                </div>
            @empty
                <div class="md:col-span-2 lg:col-span-3 text-center py-12">
                    <p class="text-gray-400">
                        No featured projects are available yet.
                    </p>
                </div>
            @endforelse
        </div>

        {{-- View Projects Link --}}
        <div
            data-reveal
            class="text-center mt-10"
        >
            <a
                data-arrow-link
                href="{{ route('projects.index') }}"
                class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 font-medium transition-colors"
            >
                <span>View All Projects</span>
                <span data-arrow aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

{{-- Skills Preview --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div
            data-reveal
            class="text-center mb-12"
        >
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">
                Expertise
            </p>

            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
                Technical Skills
            </h2>

            <p class="text-gray-400 max-w-2xl mx-auto">
                Core competencies developed through coursework, projects,
                and self-learning.
            </p>
        </div>

        {{-- Skill Cards --}}
        <div
            data-reveal-group
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6"
        >
            {{-- Programming --}}
            <div
                data-reveal-card
                data-hover-card
                class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition-colors"
            >
                <span class="text-3xl mb-4 block">
                    ⟨/⟩
                </span>

                <h3 class="text-lg font-semibold text-white mb-2">
                    Programming
                </h3>

                <p class="text-sm text-gray-400">
                    Python, Java, C++, JavaScript, TypeScript
                </p>
            </div>

            {{-- Web Development --}}
            <div
                data-reveal-card
                data-hover-card
                class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition-colors"
            >
                <span class="text-3xl mb-4 block">
                    🌐
                </span>

                <h3 class="text-lg font-semibold text-white mb-2">
                    Web Development
                </h3>

                <p class="text-sm text-gray-400">
                    React, Node.js, Express, HTML/CSS, REST APIs
                </p>
            </div>

            {{-- Databases --}}
            <div
                data-reveal-card
                data-hover-card
                class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition-colors"
            >
                <span class="text-3xl mb-4 block">
                    🗄
                </span>

                <h3 class="text-lg font-semibold text-white mb-2">
                    Databases
                </h3>

                <p class="text-sm text-gray-400">
                    PostgreSQL, MongoDB, MySQL, Redis
                </p>
            </div>

            {{-- Tools and DevOps --}}
            <div
                data-reveal-card
                data-hover-card
                class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition-colors"
            >
                <span class="text-3xl mb-4 block">
                    🛠
                </span>

                <h3 class="text-lg font-semibold text-white mb-2">
                    Tools & DevOps
                </h3>

                <p class="text-sm text-gray-400">
                    Git, Docker, Linux, AWS, CI/CD
                </p>
            </div>
        </div>

        {{-- Skills Link --}}
        <div
            data-reveal
            class="text-center mt-10"
        >
            <a
                data-arrow-link
                href="{{ route('skills') }}"
                class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 font-medium transition-colors"
            >
                <span>See All Skills</span>
                <span data-arrow aria-hidden="true">→</span>
            </a>
        </div>
    </div>
</section>

{{-- Education --}}
<section class="py-20 bg-gray-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Heading --}}
        <div
            data-reveal
            class="text-center mb-12"
        >
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">
                Education
            </p>

            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">
                Academic Background
            </h2>

            <p class="text-gray-400 max-w-2xl mx-auto">
                My academic journey at one of Asia's top research universities.
            </p>
        </div>

        {{-- Education Card --}}
        <div
            data-reveal-group
            class="max-w-2xl mx-auto"
        >
            <div
                data-reveal-card
                data-hover-card
                class="bg-gray-900 border border-gray-800 rounded-xl p-8 hover:border-blue-500/40 transition-colors"
            >
                <div class="flex items-start gap-4">

                    {{-- HKUST Logo --}}
                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTTGcjtcTA8RuP2T6F6VYmHA-mDd2DLJfl1XKy0BMlBhQ&s"
                            alt="HKUST Logo"
                            class="w-10 h-10 object-contain"
                        >
                    </div>

                    {{-- Education Information --}}
                    <div>
                        <h3 class="text-xl font-semibold text-white">
                            BSc in Computer Science
                        </h3>

                        <p class="text-gray-400 mt-1">
                            Hong Kong University of Science and Technology
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Section --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
            data-reveal
            class="relative overflow-hidden bg-gradient-to-r from-blue-600/20 to-purple-600/20 border border-blue-500/30 rounded-2xl p-8 sm:p-12 text-center"
        >
            {{-- CTA Decorative Glow --}}
            <div class="absolute -top-24 -left-24 w-64 h-64 bg-blue-500/20 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-64 h-64 bg-purple-500/20 rounded-full blur-3xl pointer-events-none"></div>

            <div class="relative">
                <h2 class="text-3xl font-bold text-white mb-4">
                    Interested in Working Together?
                </h2>

                <p class="text-gray-300 max-w-xl mx-auto mb-8">
                    I'm actively seeking internship and graduate opportunities
                    in software engineering. Let's build something great.
                </p>

                <div class="flex flex-wrap justify-center gap-4">
                    <a
                        data-animated-button
                        href="{{ route('contact') }}"
                        class="inline-block px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors"
                    >
                        ✉ Get in Touch
                    </a>

                    <a
                        data-animated-button
                        href="{{ route('resume') }}"
                        class="inline-block px-6 py-3 border border-gray-500 hover:border-gray-400 text-gray-300 hover:text-white font-medium rounded-lg transition-colors"
                    >
                        📄 View My Resume
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
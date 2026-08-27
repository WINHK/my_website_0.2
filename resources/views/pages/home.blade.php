@extends('layouts.app')

@section('title', 'Home — Portfolio')

@section('content')
{{-- Hero Section --}}
<section class="relative min-h-screen flex items-center pt-16">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-900/20 via-gray-950 to-purple-900/20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            {{-- Text Content --}}
            <div>
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500/10 border border-blue-500/30 rounded-full text-sm text-blue-400 mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    Open to Internship Opportunities
                </div>

                <p class="text-lg text-gray-400 mb-2">Hi, I'm</p>
                <h1 class="text-5xl sm:text-6xl font-bold text-white mb-4">Charlie Tam</h1>
                <p class="text-xl text-blue-400 font-medium mb-6">💻 Computer Science Student at HKUST</p>
                <p class="text-gray-400 text-lg leading-relaxed mb-8 max-w-lg">
                    Hello! I am currently pursuing a Bachelor’s degree in Computer Science at The Hong Kong University of Science and Technology. Welcome to my website. I hope you can get to know me better through this website.
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('projects.index') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                        View Projects
                    </a>
                    <a href="{{ route('resume') }}" class="px-6 py-3 border border-gray-600 hover:border-gray-500 text-gray-300 hover:text-white font-medium rounded-lg transition">
                        Download CV
                    </a>
                    <a href="{{ route('contact') }}" class="px-6 py-3 border border-gray-600 hover:border-gray-500 text-gray-300 hover:text-white font-medium rounded-lg transition">
                        Contact Me
                    </a>
                </div>

                {{-- Stats --}}
                <div class="flex gap-8 mt-12">
                    <div>
                        <p class="text-3xl font-bold text-white">10+</p>
                        <p class="text-sm text-gray-400">Projects</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-white">8+</p>
                        <p class="text-sm text-gray-400">Tech Stacks</p>
                    </div>

                </div>
            </div>

{{-- Hero Visual --}}
<div class="hidden lg:flex justify-center">
    <div class="relative w-full max-w-md">

        {{-- Background Glow --}}
        <div class="absolute -inset-6 bg-gradient-to-r from-blue-600/30 via-purple-600/30 to-cyan-500/30 rounded-3xl blur-3xl"></div>

        {{-- Floating Badge 1 --}}
        <div class="absolute -top-6 -left-8 bg-gray-900 border border-blue-500/40 rounded-xl px-4 py-3 shadow-lg shadow-blue-500/10 rotate-[-6deg]">
            <p class="text-xs text-gray-400">Currently learning</p>
            <p class="text-sm font-semibold text-blue-400">AI + Full Stack</p>
        </div>

        {{-- Floating Badge 2 --}}
        <div class="absolute -bottom-6 -right-8 bg-gray-900 border border-purple-500/40 rounded-xl px-4 py-3 shadow-lg shadow-purple-500/10 rotate-[6deg]">
            <p class="text-xs text-gray-400">Based in</p>
            <p class="text-sm font-semibold text-purple-400">HKUST CS</p>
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
                    <span class="text-xs text-green-400">System online</span>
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
                        <span class="text-green-300"> 'CS Student @ HKUST'</span>
                    </p>

                    <p>
                        <span class="text-purple-400">focus</span>
                        <span class="text-gray-400">:</span>
                        <span class="text-green-300"> ['Web', 'Backend', 'Game', 'APP']</span>
                    </p>

                    <p class="text-gray-500">// Hello !!</p>
                </div>

                {{-- Progress Section --}}
                <div class="mt-6 space-y-4">

                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-300">Frontend</span>
                            <span class="text-blue-400">80%</span>
                        </div>
                        <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full w-[80%] bg-gradient-to-r from-blue-500 to-cyan-400 rounded-full"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-300">Backend</span>
                            <span class="text-purple-400">55%</span>
                        </div>
                        <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full w-[55%] bg-gradient-to-r from-purple-500 to-pink-400 rounded-full"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs mb-1">
                            <span class="text-gray-300">Game</span>
                            <span class="text-green-400">50%</span>
                        </div>
                        <div class="h-2 bg-gray-800 rounded-full overflow-hidden">
                            <div class="h-full w-[50%] bg-gradient-to-r from-green-500 to-emerald-400 rounded-full"></div>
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
                        Mariadb
                    </span>

                    <span class="px-3 py-1 bg-purple-500/10 border border-purple-500/30 rounded-full text-xs text-purple-300">
                        AI
                    </span>
                </div>

            </div>
        </div>
    </div>
</div>

</section>

{{-- Featured Projects --}}
<section class="py-20 bg-gray-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">Portfolio</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Featured Projects</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">
                A selection of my recent work spanning web development, AI/ML, and software engineering.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredProjects as $project)
                <x-project-card :project="$project" />
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 font-medium transition">
                View All Projects →
            </a>
        </div>
    </div>
</section>

{{-- Skills Preview --}}
<section class="py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">Expertise</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Technical Skills</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Core competencies developed through coursework, projects, and self-learning.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition">
                <span class="text-3xl mb-4 block">⟨/⟩</span>
                <h3 class="text-lg font-semibold text-white mb-2">Programming</h3>
                <p class="text-sm text-gray-400">Python, Java, C++, JavaScript, TypeScript</p>
            </div>
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition">
                <span class="text-3xl mb-4 block">🌐</span>
                <h3 class="text-lg font-semibold text-white mb-2">Web Development</h3>
                <p class="text-sm text-gray-400">React, Node.js, Express, HTML/CSS, REST APIs</p>
            </div>
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition">
                <span class="text-3xl mb-4 block">🗄</span>
                <h3 class="text-lg font-semibold text-white mb-2">Databases</h3>
                <p class="text-sm text-gray-400">PostgreSQL, MongoDB, MySQL, Redis</p>
            </div>
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 hover:border-blue-500/50 transition">
                <span class="text-3xl mb-4 block">🛠</span>
                <h3 class="text-lg font-semibold text-white mb-2">Tools & DevOps</h3>
                <p class="text-sm text-gray-400">Git, Docker, Linux, AWS, CI/CD</p>
            </div>
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('skills') }}" class="inline-flex items-center gap-2 text-blue-400 hover:text-blue-300 font-medium transition">
                See All Skills →
            </a>
        </div>
    </div>
</section>

{{-- Education --}}
<section class="py-20 bg-gray-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="text-center mb-12">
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

        <div class="max-w-2xl mx-auto">
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <div class="flex items-start gap-4">

                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center flex-shrink-0 overflow-hidden">
                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTTGcjtcTA8RuP2T6F6VYmHA-mDd2DLJfl1XKy0BMlBhQ&s"
                            alt="HKUST Logo"
                            class="w-10 h-10 object-contain"
                        >
                    </div>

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
        <div class="bg-gradient-to-r from-blue-600/20 to-purple-600/20 border border-blue-500/30 rounded-2xl p-12 text-center">
            <h2 class="text-3xl font-bold text-white mb-4">Interested in Working Together?</h2>
            <p class="text-gray-300 max-w-xl mx-auto mb-8">
                I'm actively seeking internship and graduate opportunities in software engineering. Let's build something great.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('contact') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                    ✉ Get in Touch
                </a>
                <a href="{{ route('resume') }}" class="px-6 py-3 border border-gray-500 hover:border-gray-400 text-gray-300 hover:text-white font-medium rounded-lg transition">
                    📄 View My Resume
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
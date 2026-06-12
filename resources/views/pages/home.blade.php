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
                    Passionate about building elegant software solutions, from full-stack web applications
                    to intelligent systems. Currently pursuing my BSc in Computer Science at the
                    Hong Kong University of Science and Technology.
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
                    <div>
                        <p class="text-3xl font-bold text-white">3.5+</p>
                        <p class="text-sm text-gray-400">GPA</p>
                    </div>
                </div>
            </div>

            {{-- Hero Visual --}}
            <div class="hidden lg:flex justify-center">
                <div class="relative">
                    <div class="w-80 h-80 bg-gradient-to-br from-blue-600/30 to-purple-600/30 rounded-full blur-3xl absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"></div>
                    <div class="relative bg-gray-900/80 border border-gray-700 rounded-2xl p-8 backdrop-blur">
                        <div class="text-center text-6xl mb-4">&lt;/&gt;</div>
                        <div class="space-y-4">
                            <div class="flex items-center gap-3 bg-gray-800/50 rounded-lg p-3">
                                <span class="text-2xl">⚛</span>
                                <div>
                                    <p class="text-sm font-medium text-white">React.js</p>
                                    <p class="text-xs text-gray-400">Frontend Dev</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 bg-gray-800/50 rounded-lg p-3">
                                <span class="text-2xl">🐍</span>
                                <div>
                                    <p class="text-sm font-medium text-white">Python</p>
                                    <p class="text-xs text-gray-400">AI / Backend</p>
                                </div>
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
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">Education</p>
            <h2 class="text-3xl sm:text-4xl font-bold text-white mb-4">Academic Background</h2>
            <p class="text-gray-400 max-w-2xl mx-auto">
                My academic journey at one of Asia's top research universities.
            </p>
        </div>

        <div class="max-w-2xl mx-auto">
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 bg-blue-600/20 rounded-lg flex items-center justify-center text-blue-400 font-bold text-sm flex-shrink-0">
                        HKUST
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-white">BSc in Computer Science</h3>
                        <p class="text-gray-400 mt-1">Hong Kong University of Science and Technology</p>
                        <div class="mt-4 space-y-2 text-sm text-gray-400">
                            <p>📅 2022 – 2026 (Expected)</p>
                            <p>📊 GPA: 3.5 / 4.3</p>
                            <p>📍 Clear Water Bay, Hong Kong</p>
                        </div>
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
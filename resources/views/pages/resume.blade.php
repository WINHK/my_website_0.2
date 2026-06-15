@extends('layouts.app')

@section('title', 'Resume — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a>
            <span class="mx-2">›</span>
            <span class="text-gray-200">Resume</span>
        </nav>

        {{-- Header --}}
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">Career</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">Resume / CV</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                My education, experience, and qualifications at a glance.
            </p>
        </div>

        <div class="space-y-8">
            {{-- Education --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    🎓 Education
                </h2>
                <div class="border-l-2 border-blue-500/50 pl-6">
                    <h3 class="text-lg font-medium text-white">BSc in Computer Science</h3>
                    <p class="text-blue-400 text-sm">Hong Kong University of Science and Technology</p>
                    <p class="text-gray-500 text-sm mt-1">Sep 2022 — Jun 2026 (Expected)</p>
                    <p class="text-gray-400 text-sm mt-3">
                        Major GPA: 3.5/4.3. Dean's List 2023–2024. Relevant coursework: Data Structures, Algorithms, Database Systems, Machine Learning, Operating Systems, Software Engineering.
                    </p>
                </div>
            </div>

            {{-- Experience --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    💼 Experience
                </h2>
                <div class="space-y-8">
                    <div class="border-l-2 border-blue-500/50 pl-6">
                        <h3 class="text-lg font-medium text-white">Software Engineering Intern</h3>
                        <p class="text-blue-400 text-sm">Tech Company Ltd.</p>
                        <p class="text-gray-500 text-sm mt-1">Jun 2025 — Aug 2025</p>
                        <p class="text-gray-400 text-sm mt-3">
                            Developed RESTful APIs using Node.js and Express. Implemented automated testing pipelines with Jest. Collaborated with the design team to build responsive UI components in React.
                        </p>
                    </div>

                    <div class="border-l-2 border-blue-500/50 pl-6">
                        <h3 class="text-lg font-medium text-white">Teaching Assistant — COMP2012</h3>
                        <p class="text-blue-400 text-sm">HKUST Department of Computer Science</p>
                        <p class="text-gray-500 text-sm mt-1">Sep 2024 — Dec 2024</p>
                        <p class="text-gray-400 text-sm mt-3">
                            Conducted tutorial sessions for 40+ students. Graded assignments and provided feedback on C++ OOP concepts and data structure implementations.
                        </p>
                    </div>

                    <div class="border-l-2 border-blue-500/50 pl-6">
                        <h3 class="text-lg font-medium text-white">Freelance Web Developer</h3>
                        <p class="text-blue-400 text-sm">Self-employed</p>
                        <p class="text-gray-500 text-sm mt-1">2023 — Present</p>
                        <p class="text-gray-400 text-sm mt-3">
                            Designed and developed responsive websites for small businesses and student organizations using modern web technologies.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Key Projects --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    🚀 Key Projects
                </h2>
                <div class="space-y-4">
                    <div class="flex items-start gap-3">
                        <span class="text-blue-400">•</span>
                        <div>
                            <p class="text-white font-medium">E-Commerce Platform</p>
                            <p class="text-sm text-gray-400">Full-stack online store — React, Node.js, MongoDB, Stripe</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-blue-400">•</span>
                        <div>
                            <p class="text-white font-medium">ML Sentiment Analyzer</p>
                            <p class="text-sm text-gray-400">NLP sentiment analysis — Python, TensorFlow, Flask</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="text-blue-400">•</span>
                        <div>
                            <p class="text-white font-medium">Campus Event System</p>
                            <p class="text-sm text-gray-400">Database-driven event management — Java, PostgreSQL, Spring</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Skills Summary --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    🧠 Skills Summary
                </h2>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Python', 'JavaScript', 'Java', 'React', 'Node.js', 'PostgreSQL', 'MongoDB', 'Docker', 'Git', 'C++', 'TypeScript', 'AWS', 'Linux', 'REST APIs', 'Machine Learning'] as $skill)
                        <span class="px-3 py-1 bg-gray-800 text-gray-300 text-sm rounded-lg">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Download --}}
            <div class="text-center bg-gray-900 border border-gray-800 rounded-xl p-8">
                <div class="text-4xl mb-3">📄</div>
                <p class="text-gray-400 text-sm mb-4">CV Preview — PDF Document</p>

                @if(Storage::disk('public')->exists('cv/current_cv.pdf'))
                    <a href="{{ route('cv.download') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                        ⬇ Download CV (PDF)
                    </a>
                    <p class="text-xs text-gray-500 mt-3">Last updated: {{ date('F Y', Storage::disk('public')->lastModified('cv/current_cv.pdf')) }}</p>
                @else
                    <p class="text-gray-500 text-sm">CV is not available for download yet.</p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
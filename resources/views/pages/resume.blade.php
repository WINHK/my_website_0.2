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
                My education, skills, and qualifications at a glance.
            </p>
        </div>

        <div class="space-y-8">
            {{-- Summary --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    📋 Summary
                </h2>
                <p class="text-gray-300 leading-relaxed">
                    I am currently pursuing BEng/BSc in Computer Science. My passion and proficiency are rooted in web and app development, as well as game programming. I am eager to elevate my development skills and contribute my best in the trainee position.
                </p>
            </div>

            {{-- Education --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    🎓 Education
                </h2>
                <div class="border-l-2 border-blue-500/50 pl-6">
                    <h3 class="text-lg font-medium text-white">BEng/BSc in Computer Science</h3>
                    <p class="text-blue-400 text-sm">The Hong Kong University of Science and Technology</p>
                    <p class="text-gray-500 text-sm mt-1">2025 — Present (Year 2)</p>
                </div>
            </div>

            {{-- Skill Highlights --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    🧠 Skill Highlights
                </h2>
                <div class="grid sm:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="text-blue-400 mt-1">•</span>
                            <p class="text-gray-300 text-sm">Responsive web and database application development using Bootstrap, PHP (Laravel), JSON, SQL, Python, C++, RESTful APIs</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-blue-400 mt-1">•</span>
                            <p class="text-gray-300 text-sm">Linux server setup, administration and troubleshooting</p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="text-blue-400 mt-1">•</span>
                            <p class="text-gray-300 text-sm">Single-player 3D and 2D mobile game development with Unity</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-blue-400 mt-1">•</span>
                            <p class="text-gray-300 text-sm">3D modelling and game asset development with 3ds Max and Photoshop</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <span class="text-blue-400 mt-1">•</span>
                            <p class="text-gray-300 text-sm">Real-time animation creation with 3ds Max, Unity and Audition</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Technologies --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    🛠 Technologies
                </h2>
                <div class="flex flex-wrap gap-2">
                    @foreach(['PHP', 'Laravel', 'Bootstrap', 'SQL', 'Python', 'C++', 'JSON', 'RESTful APIs', 'Unity', '3ds Max', 'Photoshop', 'Audition', 'Linux'] as $skill)
                        <span class="px-3 py-1 bg-gray-800 text-gray-300 text-sm rounded-lg">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>

            {{-- Languages --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                    🌐 Languages
                </h2>
                <div class="grid sm:grid-cols-3 gap-4">
                    <div class="bg-gray-800 rounded-lg p-4 text-center">
                        <p class="text-white font-medium">Cantonese</p>
                        <p class="text-gray-400 text-sm mt-1">Native</p>
                    </div>
                    <div class="bg-gray-800 rounded-lg p-4 text-center">
                        <p class="text-white font-medium">English</p>
                        <p class="text-gray-400 text-sm mt-1">Fluent</p>
                    </div>
                    <div class="bg-gray-800 rounded-lg p-4 text-center">
                        <p class="text-white font-medium">Mandarin</p>
                        <p class="text-gray-400 text-sm mt-1">Conversational</p>
                    </div>
                </div>
            </div>


            {{-- Download --}}
            <div class="text-center bg-gray-900 border border-gray-800 rounded-xl p-8">
                <div class="text-4xl mb-3">📄</div>
                <p class="text-gray-400 text-sm mb-4">Download my full CV in PDF format</p>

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
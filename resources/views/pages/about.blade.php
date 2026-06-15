@extends('layouts.app')

@section('title', 'About — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a>
            <span class="mx-2">›</span>
            <span class="text-gray-200">About Me</span>
        </nav>

        {{-- Header --}}
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">About Me</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">Get to Know Me</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                The person behind the code — my background, interests, and aspirations.
            </p>
        </div>

        {{-- Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            {{-- Profile Card --}}
            <div class="lg:col-span-1">
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-6 text-center sticky top-24">
                    <div class="w-32 h-32 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full mx-auto mb-4 flex items-center justify-center text-4xl">
                        📷
                    </div>
                    <h3 class="text-xl font-semibold text-white">Tsz Wun TAM</h3>
                    <p class="text-sm text-gray-400 mt-1">Computer Science @ HKUST · Aspiring Software Engineer</p>

                    <div class="mt-6 space-y-3 text-left">
                        <div class="flex items-center gap-3 text-sm">
                            <span>🎓</span>
                            <div>
                                <p class="text-gray-400">Education</p>
                                <p class="text-gray-200">BSc Computer Science, HKUST</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span>📍</span>
                            <div>
                                <p class="text-gray-400">Location</p>
                                <p class="text-gray-200">Hong Kong</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span>🌐</span>
                            <div>
                                <p class="text-gray-400">Languages</p>
                                <p class="text-gray-200">Cantonese, English, Mandarin</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 text-sm">
                            <span>🎯</span>
                            <div>
                                <p class="text-gray-400">Goal</p>
                                <p class="text-gray-200">Software Engineer / Full-Stack Dev</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bio --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <div class="prose prose-invert max-w-none space-y-4">
                        <p class="text-gray-300 leading-relaxed">
                            I'm a final-year Computer Science student at the Hong Kong University of Science and Technology, with a deep passion for building scalable, user-centric software. My academic journey has equipped me with strong fundamentals in algorithms, data structures, and system design.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            Beyond the classroom, I actively contribute to open-source projects and participate in hackathons. I believe in writing clean, maintainable code and designing systems that make a real difference.
                        </p>
                        <p class="text-gray-300 leading-relaxed">
                            When I'm not coding, you'll find me exploring Hong Kong's hiking trails, reading about emerging technologies, or experimenting with new programming frameworks.
                        </p>
                    </div>
                </div>

                {{-- Technical Interests --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                    <h3 class="text-lg font-semibold text-white mb-4">Technical Interests</h3>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['Full-Stack Development', 'Machine Learning', 'Cloud Computing', 'System Design', 'Open Source', 'UI/UX Design', 'DevOps', 'Distributed Systems'] as $interest)
                            <span class="px-4 py-2 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-sm rounded-full">
                                {{ $interest }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
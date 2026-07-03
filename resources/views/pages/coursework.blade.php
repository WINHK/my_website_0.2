@extends('layouts.app')

@section('title', 'Coursework — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a>
            <span class="mx-2">›</span>
            <span class="text-gray-200">Coursework</span>
        </nav>

        {{-- Header --}}
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">Academic</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">Coursework & Academic Work</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Selected assignments, reports, and projects from my HKUST curriculum.
            </p>
        </div>

        {{-- Coursework List --}}
        <div class="space-y-6 max-w-4xl mx-auto">
            @foreach($courses as $course)
                <div class="bg-gray-900 border border-gray-800 rounded-xl p-8 hover:border-gray-700 transition">
                    <div class="flex flex-wrap items-center gap-3 mb-3">
                        <span class="px-3 py-1 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-sm font-mono rounded">{{ $course->code }}</span>
                        <span class="text-sm text-gray-500">{{ $course->semester }}</span>
                        @if($course->grade)
                            <span class="px-2 py-0.5 bg-green-500/10 border border-green-500/30 text-green-400 text-xs rounded">Grade: {{ $course->grade }}</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold text-white mb-1">{{ $course->course_name }}</h3>
                    <p class="text-gray-400 mb-3">📝 {{ $course->assignment_title }}</p>
                    <p class="text-sm text-gray-400 mb-4">{{ $course->description }}</p>

                    {{-- Tech Tags --}}
                    @if(!empty($course->tech_stack))
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($course->tech_stack ?? [] as $tech)
                            <span class="px-2 py-1 bg-gray-800 text-gray-400 text-xs rounded">{{ $tech }}</span>
                        @endforeach
                    </div>
                    @endif

                    {{-- Links --}}
                    <div class="flex flex-wrap gap-4">
                        @if($course->pdf_path)
                            <button onclick="togglePdf('pdf-{{ $course->id }}')" class="text-sm text-blue-400 hover:text-blue-300 transition cursor-pointer">
                                📄 View PDF
                            </button>
                            <a href="{{ route('coursework.pdf', $course) }}" download class="text-sm text-blue-400 hover:text-blue-300 transition">
                                ⬇ Download PDF
                            </a>
                        @endif
                        @if($course->code_url)
                            <a href="{{ $course->code_url }}" target="_blank" class="text-sm text-blue-400 hover:text-blue-300 transition">⟨/⟩ View Code</a>
                        @endif
                        @if($course->demo_url)
                            <a href="{{ $course->demo_url }}" target="_blank" class="text-sm text-blue-400 hover:text-blue-300 transition">↗ View Demo</a>
                        @endif
                    </div>

                    {{-- Embedded PDF Viewer --}}
                    @if($course->pdf_path)
                    <div id="pdf-{{ $course->id }}" class="hidden mt-4">
                        <div class="border border-gray-700 rounded-lg overflow-hidden">
                            <iframe src="{{ route('coursework.pdf', $course) }}" class="w-full h-96 md:h-screen max-h-screen" style="min-height: 500px;"></iframe>
                        </div>
                    </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

<script>
function togglePdf(id) {
    const el = document.getElementById(id);
    if (el.classList.contains('hidden')) {
        el.classList.remove('hidden');
    } else {
        el.classList.add('hidden');
    }
}
</script>
@endsection
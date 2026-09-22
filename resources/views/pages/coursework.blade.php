@extends('layouts.app')

@section('title', 'Coursework')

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
                    class="inline-block hover:text-blue-400 transition-colors"
                    data-motion-link
                >
                    {{ __('messages.breadcrumb.home') }}
                </a>

                <span class="mx-2" aria-hidden="true">›</span>
                <span class="text-gray-200">{{ __('messages.coursework.breadcrumb') }}</span>
            </nav>

            {{-- Header --}}
            <div class="text-center mb-12">
                <p
                    data-page-intro-item
                    class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2"
                >
                    {{ __('messages.footer.academic') }}
                </p>

                <h1
                    data-page-intro-item
                    class="text-3xl sm:text-4xl font-bold text-white mb-4"
                >
                    {{ __('messages.coursework.title') }}
                </h1>

                <p
                    data-page-intro-item
                    class="text-gray-400 max-w-2xl mx-auto"
                >
                    {{ __('messages.coursework.breadcrumb') }}
                </p>
            </div>
        </div>

        {{-- Coursework list --}}
        <div
            data-reveal-group
            class="space-y-6 max-w-4xl mx-auto"
        >
            @forelse($courses as $course)
                <article
                    data-reveal-card
                    data-hover-card
                    class="bg-gray-900 border border-gray-800 rounded-xl p-6 sm:p-8 hover:border-blue-500/40 hover:shadow-xl hover:shadow-blue-500/5 transition-colors"
                >
                    <div class="flex flex-wrap items-center gap-3 mb-3">
                        <span class="px-3 py-1 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-sm font-mono rounded">
                            {{ $course->code }}
                        </span>

                        <span class="text-sm text-gray-500">
                            {{ $course->semester }}
                        </span>

                        @if($course->grade)
                            <span class="px-2 py-0.5 bg-green-500/10 border border-green-500/30 text-green-400 text-xs rounded">
                                Grade: {{ $course->grade }}
                            </span>
                        @endif
                    </div>

                    <h2 class="text-lg font-semibold text-white mb-1">
                        {{ $course->course_name }}
                    </h2>

                    <p class="text-gray-400 mb-3">
                        <span aria-hidden="true">📝</span>
                        {{ $course->assignment_title }}
                    </p>

                    <p class="text-sm leading-relaxed text-gray-400 mb-4">
                        {{ $course->description }}
                    </p>

                    {{-- Technology tags --}}
                    @if(!empty($course->tech_stack))
                        <div
                            data-chip-group
                            class="flex flex-wrap gap-2 mb-5"
                        >
                            @foreach($course->tech_stack ?? [] as $tech)
                                <span
                                    data-chip
                                    class="inline-block px-2.5 py-1 bg-gray-800 border border-gray-700 text-gray-400 text-xs rounded-md"
                                >
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    {{-- Links --}}
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
                        @if($course->pdf_path)
                            <button
                                type="button"
                                data-pdf-toggle
                                data-pdf-target="pdf-{{ $course->id }}"
                                data-animated-button
                                class="inline-flex items-center gap-2 text-sm text-blue-400 hover:text-blue-300 transition-colors cursor-pointer"
                                aria-expanded="false"
                                aria-controls="pdf-{{ $course->id }}"
                            >
                                <span aria-hidden="true">📄</span>
                                <span data-pdf-toggle-label>View PDF</span>
                            </button>

                            <a
                                href="{{ route('coursework.pdf', $course) }}"
                                download
                                data-motion-link
                                class="inline-flex items-center gap-2 text-sm text-blue-400 hover:text-blue-300 transition-colors"
                            >
                                <span aria-hidden="true">⬇</span>
                                <span>Download PDF</span>
                            </a>
                        @endif

                        @if($course->code_url)
                            <a
                                href="{{ $course->code_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-arrow-link
                                class="inline-flex items-center gap-2 text-sm text-blue-400 hover:text-blue-300 transition-colors"
                            >
                                <span aria-hidden="true">⟨/⟩</span>
                                <span>View Code</span>
                                <span data-arrow aria-hidden="true">→</span>
                            </a>
                        @endif

                        @if($course->demo_url)
                            <a
                                href="{{ $course->demo_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-arrow-link
                                class="inline-flex items-center gap-2 text-sm text-blue-400 hover:text-blue-300 transition-colors"
                            >
                                <span>View Demo</span>
                                <span data-arrow aria-hidden="true">↗</span>
                            </a>
                        @endif
                    </div>

                    {{-- Embedded PDF viewer --}}
                    @if($course->pdf_path)
                        <div
                            id="pdf-{{ $course->id }}"
                            class="hidden mt-6"
                            aria-label="{{ $course->assignment_title }} PDF viewer"
                        >
                            <div
                                data-pdf-content
                                class="border border-gray-700 rounded-lg overflow-hidden bg-gray-950"
                            >
                                <iframe
                                    src="{{ route('coursework.pdf', $course) }}"
                                    title="{{ $course->assignment_title }} PDF"
                                    loading="lazy"
                                    class="w-full h-96 md:h-screen max-h-screen"
                                    style="min-height: 500px;"
                                ></iframe>
                            </div>
                        </div>
                    @endif
                </article>
            @empty
                <div
                    data-reveal
                    class="bg-gray-900 border border-gray-800 rounded-xl p-8 text-center"
                >
                    <p class="text-gray-400">
                        No coursework has been added yet.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
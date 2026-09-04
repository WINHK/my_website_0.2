@props(['project'])

<article
    data-reveal-card
    data-hover-card
    class="group flex h-full flex-col overflow-hidden rounded-xl border border-gray-800 bg-gray-900 transition-colors duration-300 hover:border-blue-500/50"
>
    {{-- Card Header / Thumbnail --}}
    <div class="relative h-48 shrink-0 overflow-hidden">
        @if($project->thumbnail_url)
            <img
                src="{{ $project->thumbnail_url }}"
                alt="{{ $project->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
            >

            {{-- Overlay on hover --}}
            <div
                class="absolute inset-0 bg-gradient-to-t from-gray-900/80 via-transparent to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                aria-hidden="true"
            ></div>
        @else
            {{-- Fallback placeholder --}}
            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-gray-800 to-gray-900">
                <span
                    class="font-mono text-5xl text-blue-400/30"
                    aria-hidden="true"
                >
                    &lt;/&gt;
                </span>
            </div>

            <div
                class="absolute inset-0 bg-blue-600/0 transition-colors duration-300 group-hover:bg-blue-600/5"
                aria-hidden="true"
            ></div>
        @endif

        {{-- Category badge --}}
        <div class="absolute left-3 top-3">
            <span class="rounded-full border border-gray-700/50 bg-gray-900/70 px-2.5 py-1 text-xs font-medium text-blue-400 backdrop-blur-sm">
                {{ $project->category }}
            </span>
        </div>

        {{-- Featured badge --}}
        @if($project->is_featured)
            <div class="absolute right-3 top-3">
                <span
                    class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-yellow-500 text-xs font-bold text-gray-900 shadow-lg"
                    title="Featured project"
                    aria-label="Featured project"
                >
                    ★
                </span>
            </div>
        @endif
    </div>

    {{-- Card Body --}}
    <div class="flex flex-1 flex-col p-6">
        <h2 class="mb-2 text-lg font-semibold text-white transition-colors group-hover:text-blue-400">
            <a
                href="{{ route('projects.show', $project) }}"
                class="focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-900"
            >
                {{ $project->title }}
            </a>
        </h2>

        <p class="mb-4 line-clamp-2 text-sm leading-relaxed text-gray-400">
            {{ $project->description }}
        </p>

        {{-- Technology Tags --}}
        @if($project->tech_stack && count($project->tech_stack) > 0)
            <div
                class="mb-4 flex flex-wrap gap-1.5"
                aria-label="Technologies used"
            >
                @foreach(array_slice($project->tech_stack, 0, 4) as $tech)
                    <span class="rounded bg-gray-800 px-2 py-0.5 text-xs text-gray-400">
                        {{ $tech }}
                    </span>
                @endforeach

                @if(count($project->tech_stack) > 4)
                    <span
                        class="rounded bg-gray-800 px-2 py-0.5 text-xs text-gray-500"
                        title="{{ implode(', ', array_slice($project->tech_stack, 4)) }}"
                    >
                        +{{ count($project->tech_stack) - 4 }}
                    </span>
                @endif
            </div>
        @endif

        {{-- Project Links --}}
        <div class="mt-auto flex items-center justify-between border-t border-gray-800 pt-4">
            <a
                href="{{ route('projects.show', $project) }}"
                data-arrow-link
                class="inline-flex items-center gap-1 text-sm font-medium text-blue-400 transition-colors hover:text-blue-300 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-900"
            >
                <span>View Details</span>

                <svg
                    data-arrow
                    class="h-3.5 w-3.5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M14 5l7 7m0 0-7 7m7-7H3"
                    />
                </svg>
            </a>

            @if($project->github_url || $project->live_url)
                <div class="flex items-center gap-3">
                    @if($project->github_url)
                        <a
                            href="{{ $project->github_url }}"
                            data-motion-link
                            class="inline-flex text-gray-500 transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-900"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="View source code"
                            aria-label="View source code for {{ $project->title }} on GitHub"
                        >
                            <svg
                                class="h-[18px] w-[18px]"
                                fill="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.5 11.5 0 0112 6.822a11.5 11.5 0 013.006.404c2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.816 24 17.319 24 12c0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                    @endif

                    @if($project->live_url)
                        <a
                            href="{{ $project->live_url }}"
                            data-motion-link
                            class="inline-flex text-gray-500 transition-colors hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 focus-visible:ring-offset-gray-900"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="Open live demo"
                            aria-label="Open live demo of {{ $project->title }}"
                        >
                            <svg
                                class="h-[18px] w-[18px]"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"
                                />
                            </svg>
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>
</article>
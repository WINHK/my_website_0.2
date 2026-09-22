<footer
    data-footer
    class="bg-gray-900 border-t border-gray-800 overflow-hidden"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

            {{-- Brand --}}
            <div data-footer-column class="md:col-span-1">
                <a
                    data-footer-logo
                    href="{{ route('home') }}"
                    class="inline-block text-xl font-bold origin-left"
                >
                    <span class="text-blue-400">Charlie Tam</span><span class="text-gray-400">.</span>
                </a>

                <p class="mt-3 text-sm leading-relaxed text-gray-400">
                    {{ __('messages.footer.bio') }}
                </p>
            </div>

            {{-- Navigate --}}
            <div data-footer-column>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">
                    {{ __('messages.footer.navigate') }}
                </h4>

                <ul class="space-y-2">
                    <li>
                        <a
                            data-footer-link
                            href="{{ route('home') }}"
                            class="inline-block text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            {{ __('messages.nav.home') }}
                        </a>
                    </li>

                    <li>
                        <a
                            data-footer-link
                            href="{{ route('about') }}"
                            class="inline-block text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            {{ __('messages.nav.about') }}
                        </a>
                    </li>

                    <li>
                        <a
                            data-footer-link
                            href="{{ route('projects.index') }}"
                            class="inline-block text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            {{ __('messages.nav.projects') }}
                        </a>
                    </li>

                    <li>
                        <a
                            data-footer-link
                            href="{{ route('skills') }}"
                            class="inline-block text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            {{ __('messages.nav.skills') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Academic --}}
            <div data-footer-column>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">
                    {{ __('messages.footer.academic') }}
                </h4>

                <ul class="space-y-2">
                    <li>
                        <a
                            data-footer-link
                            href="{{ route('coursework') }}"
                            class="inline-block text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            {{ __('messages.nav.coursework') }}
                        </a>
                    </li>

                    <li>
                        <a
                            data-footer-link
                            href="{{ route('resume') }}"
                            class="inline-block text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            {{ __('messages.nav.resume') }}
                        </a>
                    </li>

                    <li>
                        <a
                            data-footer-link
                            href="{{ route('contact') }}"
                            class="inline-block text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            {{ __('messages.nav.contact') }}
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Connect --}}
            <div data-footer-column>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">
                    {{ __('messages.footer.connect') }}
                </h4>

                <ul class="space-y-2">
                    <li>
                        <a
                            data-footer-link
                            href="mailto:twtamaa@connect.ust.hk"
                            class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-blue-400 transition-colors"
                        >
                            <svg
                                class="w-4 h-4"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8m-18 8V8a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"
                                />
                            </svg>

                            <span>{{ __('messages.contact.email_label') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div
            data-footer-bottom
            class="mt-8 pt-8 border-t border-gray-800 text-center"
        >
            <p class="text-sm text-gray-500">
                {{ __('messages.footer.copyright', ['year' => date('Y')]) }}
            </p>
        </div>
    </div>
</footer>
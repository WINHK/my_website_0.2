<nav
    data-navbar
    class="fixed top-0 left-0 right-0 z-50 bg-gray-950/80 backdrop-blur-lg border-b border-gray-800/50"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">

            {{-- Logo --}}
            <a
                data-navbar-logo
                href="{{ route('home') }}"
                class="inline-block text-xl font-bold origin-left"
            >
                <span class="text-blue-400">Charlie</span><span class="text-gray-200">Tam</span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-6 flex-1 justify-center">
                <a
                    data-navbar-link
                    href="{{ route('home') }}"
                    class="inline-block text-sm transition-colors
                        {{ request()->routeIs('home')
                            ? 'text-blue-400'
                            : 'text-gray-300 hover:text-white' }}"
                >
                    Home
                </a>

                <a
                    data-navbar-link
                    href="{{ route('about') }}"
                    class="inline-block text-sm transition-colors
                        {{ request()->routeIs('about')
                            ? 'text-blue-400'
                            : 'text-gray-300 hover:text-white' }}"
                >
                    About
                </a>

                <a
                    data-navbar-link
                    href="{{ route('projects.index') }}"
                    class="inline-block text-sm transition-colors
                        {{ request()->routeIs('projects.*')
                            ? 'text-blue-400'
                            : 'text-gray-300 hover:text-white' }}"
                >
                    Projects
                </a>

                <a
                    data-navbar-link
                    href="{{ route('skills') }}"
                    class="inline-block text-sm transition-colors
                        {{ request()->routeIs('skills')
                            ? 'text-blue-400'
                            : 'text-gray-300 hover:text-white' }}"
                >
                    Skills
                </a>

                <a
                    data-navbar-link
                    href="{{ route('coursework') }}"
                    class="inline-block text-sm transition-colors
                        {{ request()->routeIs('coursework')
                            ? 'text-blue-400'
                            : 'text-gray-300 hover:text-white' }}"
                >
                    Coursework
                </a>

                <a
                    data-navbar-link
                    href="{{ route('resume') }}"
                    class="inline-block text-sm transition-colors
                        {{ request()->routeIs('resume')
                            ? 'text-blue-400'
                            : 'text-gray-300 hover:text-white' }}"
                >
                    Resume
                </a>

                <a
                    data-navbar-link
                    href="{{ route('contact') }}"
                    class="inline-block text-sm transition-colors
                        {{ request()->routeIs('contact')
                            ? 'text-blue-400'
                            : 'text-gray-300 hover:text-white' }}"
                >
                    Contact
                </a>

                <a
                    data-navbar-link
                    data-animated-button
                    href="{{ route('contact') }}"
                    class="inline-block ml-2 px-4 py-2 bg-blue-600 hover:bg-blue-700
                           text-white text-sm font-medium rounded-lg
                           shadow-lg shadow-blue-600/20 transition-colors"
                >
                    Hire Me
                </a>
            </div>

            {{-- Language Switcher --}}
            <div class="hidden md:flex items-center gap-2 ml-6">
                @php
                    $currentLocale = app()->getLocale();
                @endphp
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}"
                   class="px-2 py-1 rounded text-xs transition-colors
                          {{ $currentLocale === 'en'
                              ? 'bg-blue-600 text-white'
                              : 'text-gray-300 hover:text-white' }}">
                    EN
                </a>
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'zh-HK']) }}"
                   class="px-2 py-1 rounded text-xs transition-colors
                          {{ $currentLocale === 'zh-HK'
                              ? 'bg-blue-600 text-white'
                              : 'text-gray-300 hover:text-white' }}">
                    繁
                </a>
            </div>

            {{-- Mobile Menu Toggle --}}
            <button
                type="button"
                data-mobile-menu-button
                class="md:hidden inline-flex items-center justify-center
                       w-10 h-10 rounded-lg text-gray-300
                       hover:text-white hover:bg-gray-800
                       focus:outline-none focus:ring-2 focus:ring-blue-500
                       transition-colors"
                aria-label="Open navigation menu"
                aria-controls="mobile-menu"
                aria-expanded="false"
            >
                {{-- Open icon --}}
                <svg
                    data-menu-open-icon
                    class="w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M4 6h16M4 12h16M4 18h16"
                    />
                </svg>

                {{-- Close icon --}}
                <svg
                    data-menu-close-icon
                    class="hidden w-6 h-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M6 18L18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div
        id="mobile-menu"
        data-mobile-menu
        class="hidden md:hidden bg-gray-900/95 backdrop-blur-lg border-t border-gray-800"
        aria-hidden="true"
    >
        <div class="px-4 py-4 space-y-2">

            <a
                data-mobile-menu-link
                href="{{ route('home') }}"
                class="block px-3 py-2 rounded-lg text-sm transition-colors
                    {{ request()->routeIs('home')
                        ? 'bg-blue-600/10 text-blue-400'
                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                Home
            </a>

            <a
                data-mobile-menu-link
                href="{{ route('about') }}"
                class="block px-3 py-2 rounded-lg text-sm transition-colors
                    {{ request()->routeIs('about')
                        ? 'bg-blue-600/10 text-blue-400'
                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                About
            </a>

            <a
                data-mobile-menu-link
                href="{{ route('projects.index') }}"
                class="block px-3 py-2 rounded-lg text-sm transition-colors
                    {{ request()->routeIs('projects.*')
                        ? 'bg-blue-600/10 text-blue-400'
                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                Projects
            </a>

            <a
                data-mobile-menu-link
                href="{{ route('skills') }}"
                class="block px-3 py-2 rounded-lg text-sm transition-colors
                    {{ request()->routeIs('skills')
                        ? 'bg-blue-600/10 text-blue-400'
                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                Skills
            </a>

            <a
                data-mobile-menu-link
                href="{{ route('coursework') }}"
                class="block px-3 py-2 rounded-lg text-sm transition-colors
                    {{ request()->routeIs('coursework')
                        ? 'bg-blue-600/10 text-blue-400'
                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                Coursework
            </a>

            <a
                data-mobile-menu-link
                href="{{ route('resume') }}"
                class="block px-3 py-2 rounded-lg text-sm transition-colors
                    {{ request()->routeIs('resume')
                        ? 'bg-blue-600/10 text-blue-400'
                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                Resume
            </a>

            <a
                data-mobile-menu-link
                href="{{ route('contact') }}"
                class="block px-3 py-2 rounded-lg text-sm transition-colors
                    {{ request()->routeIs('contact')
                        ? 'bg-blue-600/10 text-blue-400'
                        : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
            >
                Contact
            </a>

            <a
                data-mobile-menu-link
                href="{{ route('contact') }}"
                class="block px-3 py-2 mt-3 rounded-lg text-sm
                       bg-blue-600 hover:bg-blue-700
                       text-white text-center font-medium
                       transition-colors"
            >
                Hire Me
            </a>

            {{-- Mobile Language Switcher --}}
            <div class="pt-3 mt-3 border-t border-gray-800 flex gap-2">
                @php
                    $currentLocale = app()->getLocale();
                @endphp
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}"
                   class="flex-1 px-3 py-2 rounded text-sm text-center transition-colors
                          {{ $currentLocale === 'en'
                              ? 'bg-blue-600 text-white'
                              : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    English
                </a>
                <a href="{{ request()->fullUrlWithQuery(['lang' => 'zh-HK']) }}"
                   class="flex-1 px-3 py-2 rounded text-sm text-center transition-colors
                          {{ $currentLocale === 'zh-HK'
                              ? 'bg-blue-600 text-white'
                              : 'text-gray-300 hover:text-white hover:bg-gray-800' }}">
                    中文（香港）
                </a>
            </div>
        </div>
    </div>
</nav>
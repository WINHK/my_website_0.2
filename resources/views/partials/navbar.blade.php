<nav class="fixed top-0 left-0 right-0 z-50 bg-gray-950/80 backdrop-blur-lg border-b border-gray-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            {{-- Logo --}}
            <a href="{{ route('home') }}" class="text-xl font-bold">
                <span class="text-blue-400">Charlie</span><span class="text-gray-200">Tam</span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden md:flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-sm {{ request()->routeIs('home') ? 'text-blue-400' : 'text-gray-300 hover:text-white' }} transition">Home</a>
                <a href="{{ route('about') }}" class="text-sm {{ request()->routeIs('about') ? 'text-blue-400' : 'text-gray-300 hover:text-white' }} transition">About</a>
                <a href="{{ route('projects.index') }}" class="text-sm {{ request()->routeIs('projects.*') ? 'text-blue-400' : 'text-gray-300 hover:text-white' }} transition">Projects</a>
                <a href="{{ route('skills') }}" class="text-sm {{ request()->routeIs('skills') ? 'text-blue-400' : 'text-gray-300 hover:text-white' }} transition">Skills</a>
                <a href="{{ route('coursework') }}" class="text-sm {{ request()->routeIs('coursework') ? 'text-blue-400' : 'text-gray-300 hover:text-white' }} transition">Coursework</a>
                <a href="{{ route('resume') }}" class="text-sm {{ request()->routeIs('resume') ? 'text-blue-400' : 'text-gray-300 hover:text-white' }} transition">Resume</a>
                <a href="{{ route('contact') }}" class="text-sm {{ request()->routeIs('contact') ? 'text-blue-400' : 'text-gray-300 hover:text-white' }} transition">Contact</a>
                <a href="{{ route('contact') }}" class="ml-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    Hire Me
                </a>
            </div>

            {{-- Mobile Menu Toggle --}}
            <button id="mobile-menu-btn" class="md:hidden text-gray-300 hover:text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div id="mobile-menu" class="hidden md:hidden bg-gray-900 border-t border-gray-800">
        <div class="px-4 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">Home</a>
            <a href="{{ route('about') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">About</a>
            <a href="{{ route('projects.index') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">Projects</a>
            <a href="{{ route('skills') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">Skills</a>
            <a href="{{ route('coursework') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">Coursework</a>
            <a href="{{ route('resume') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">Resume</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">Contact</a>
            <a href="{{ route('contact') }}" class="block px-3 py-2 rounded-lg text-sm bg-blue-600 text-white text-center mt-2">Hire Me</a>
        </div>
    </div>
</nav>

@push('scripts')
<script>
    document.getElementById('mobile-menu-btn').addEventListener('click', function() {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
@endpush
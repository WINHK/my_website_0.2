<footer class="bg-gray-900 border-t border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            {{-- Brand --}}
            <div class="md:col-span-1">
                <a href="{{ route('home') }}" class="text-xl font-bold">
                    <span class="text-blue-400">Charlie Tam</span><span class="text-gray-400">.</span>
                </a>
                <p class="mt-3 text-sm text-gray-400">
                    Computer Science student at HKUST passionate about creating meaningful software that solves real-world problems.
                </p>
            </div>

            {{-- Navigate --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">Navigate</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-blue-400 transition">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-sm text-gray-400 hover:text-blue-400 transition">About</a></li>
                    <li><a href="{{ route('projects.index') }}" class="text-sm text-gray-400 hover:text-blue-400 transition">Projects</a></li>
                    <li><a href="{{ route('skills') }}" class="text-sm text-gray-400 hover:text-blue-400 transition">Skills</a></li>
                </ul>
            </div>

            {{-- Academic --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">Academic</h4>
                <ul class="space-y-2">
                    <li><a href="{{ route('coursework') }}" class="text-sm text-gray-400 hover:text-blue-400 transition">Coursework</a></li>
                    <li><a href="{{ route('resume') }}" class="text-sm text-gray-400 hover:text-blue-400 transition">Resume</a></li>
                    <li><a href="{{ route('contact') }}" class="text-sm text-gray-400 hover:text-blue-400 transition">Contact</a></li>
                </ul>
            </div>

            {{-- Connect --}}
            <div>
                <h4 class="text-sm font-semibold text-gray-200 uppercase tracking-wider mb-4">Connect</h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition">GitHub</a></li>
                    <li><a href="#" class="text-sm text-gray-400 hover:text-blue-400 transition">LinkedIn</a></li>
                    <li><a href="mailto:yourname@connect.ust.hk" class="text-sm text-gray-400 hover:text-blue-400 transition">Email</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-gray-800 text-center">
            <p class="text-sm text-gray-500">© {{ date('Y') }} YourName. Built with passion at HKUST.</p>
        </div>
    </div>
</footer>
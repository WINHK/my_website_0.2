<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — Portfolio')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100 font-sans antialiased">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-gray-900 border-r border-gray-800 flex flex-col fixed h-full">
            {{-- Logo --}}
            <div class="p-6 border-b border-gray-800">
                <a href="{{ route('home') }}" class="text-xl font-bold">
                    <span class="text-blue-400">Portfolio</span><span class="text-gray-400">.</span>
                    <span class="text-xs text-gray-500 block mt-1">Admin</span>
                </a>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <p class="text-xs uppercase text-gray-500 font-semibold px-3 mb-2">Content Management</p>
                <p class="text-xs uppercase text-gray-500 font-semibold px-3 mt-4 mb-2">Main</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600/20 text-blue-400' : 'text-gray-300 hover:bg-gray-800' }}">
                    <span>📊</span> Dashboard
                </a>

                <p class="text-xs uppercase text-gray-500 font-semibold px-3 mt-4 mb-2">Content</p>

                <a href="{{ route('admin.projects.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.projects.*') ? 'bg-blue-600/20 text-blue-400' : 'text-gray-300 hover:bg-gray-800' }}">
                    <span class="flex items-center gap-3"><span>🚀</span> Projects</span>
                    <span class="text-xs bg-gray-700 px-2 py-0.5 rounded-full">{{ \App\Models\Project::count() }}</span>
                </a>

                <a href="{{ route('admin.skills.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.skills.*') ? 'bg-blue-600/20 text-blue-400' : 'text-gray-300 hover:bg-gray-800' }}">
                    <span>🧠</span> Skills
                </a>

                <a href="{{ route('admin.coursework.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.coursework.*') ? 'bg-blue-600/20 text-blue-400' : 'text-gray-300 hover:bg-gray-800' }}">
                    <span class="flex items-center gap-3"><span>📚</span> Coursework</span>
                    <span class="text-xs bg-gray-700 px-2 py-0.5 rounded-full">{{ \App\Models\Coursework::count() }}</span>
                </a>

                <a href="{{ route('admin.cv.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.cv.*') ? 'bg-blue-600/20 text-blue-400' : 'text-gray-300 hover:bg-gray-800' }}">
                    <span>📄</span> Manage CV
                </a>

                <p class="text-xs uppercase text-gray-500 font-semibold px-3 mt-4 mb-2">Communication</p>

                <a href="{{ route('admin.messages.index') }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.messages.*') ? 'bg-blue-600/20 text-blue-400' : 'text-gray-300 hover:bg-gray-800' }}">
                    <span class="flex items-center gap-3"><span>✉</span> Messages</span>
                    @php $unread = \App\Models\Message::where('is_read', false)->count(); @endphp
                    @if($unread > 0)
                        <span class="text-xs bg-red-500 text-white px-2 py-0.5 rounded-full">{{ $unread }}</span>
                    @endif
                </a>

                <p class="text-xs uppercase text-gray-500 font-semibold px-3 mt-4 mb-2">System</p>

                <a href="{{ route('admin.files.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm {{ request()->routeIs('admin.files.*') ? 'bg-blue-600/20 text-blue-400' : 'text-gray-300 hover:bg-gray-800' }}">
                    <span>📁</span> File Upload
                </a>

                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-gray-300 hover:bg-gray-800">
                    <span>↩</span> Back to Site
                </a>
            </nav>

            {{-- User Info --}}
            <div class="p-4 border-t border-gray-800">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-xs font-bold">
                        YN
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ Auth::user()->name ?? 'Your Name' }}</p>
                        <p class="text-xs text-gray-500">Administrator</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 ml-64">
            <header class="bg-gray-900/50 backdrop-blur border-b border-gray-800 px-8 py-4 sticky top-0 z-10">
                <div class="flex items-center justify-between">
                    <h1 class="text-lg font-semibold">@yield('page-title', 'Dashboard')</h1>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-gray-400 hover:text-red-400 transition">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
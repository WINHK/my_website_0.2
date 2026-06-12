@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="mb-6">
    <p class="text-gray-400">Welcome back! Here's an overview of your portfolio.</p>
</div>

{{-- Stats Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-white">{{ $stats['projects'] }}</p>
                <p class="text-sm text-gray-400">Projects</p>
            </div>
            <span class="text-2xl">🚀</span>
        </div>
    </div>
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-white">{{ $stats['skills'] }}</p>
                <p class="text-sm text-gray-400">Skills</p>
            </div>
            <span class="text-2xl">🧠</span>
        </div>
    </div>
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-white">{{ $stats['courses'] }}</p>
                <p class="text-sm text-gray-400">Courses</p>
            </div>
            <span class="text-2xl">📚</span>
        </div>
    </div>
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-2xl font-bold text-white">{{ $stats['unread'] }}</p>
                <p class="text-sm text-gray-400">Unread</p>
            </div>
            <span class="text-2xl">✉</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    {{-- Recent Projects --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Recent Projects</h3>
            <a href="{{ route('admin.projects.index') }}" class="text-sm text-blue-400 hover:text-blue-300">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-400 border-b border-gray-800">
                        <th class="pb-3 font-medium">Project</th>
                        <th class="pb-3 font-medium">Category</th>
                        <th class="pb-3 font-medium">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @foreach($recentProjects as $project)
                        <tr>
                            <td class="py-3 text-gray-200">{{ $project->title }}</td>
                            <td class="py-3 text-gray-400">{{ $project->category }}</td>
                            <td class="py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $project->status === 'published' ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400' }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Messages --}}
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-white">Recent Messages</h3>
            <a href="{{ route('admin.messages.index') }}" class="text-sm text-blue-400 hover:text-blue-300">View All</a>
        </div>
        <div class="space-y-4">
            @foreach($recentMessages as $message)
                <div class="flex items-start gap-3 p-3 bg-gray-800/50 rounded-lg">
                    <div class="w-8 h-8 bg-blue-500/20 rounded-full flex items-center justify-center text-xs font-bold text-blue-400 flex-shrink-0">
                        {{ strtoupper(substr($message->first_name, 0, 1) . substr($message->last_name, 0, 1)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">{{ $message->first_name }} {{ $message->last_name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ $message->subject }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $message->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
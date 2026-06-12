@extends('layouts.admin')

@section('page-title', 'Manage Projects')

@section('content')
<div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-white">All Projects</h2>
        <a href="{{ route('admin.projects.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
            + Add Project
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-800">
                    <th class="pb-3 font-medium">Title</th>
                    <th class="pb-3 font-medium">Category</th>
                    <th class="pb-3 font-medium">Tech Stack</th>
                    <th class="pb-3 font-medium">Status</th>
                    <th class="pb-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($projects ?? [] as $project)
                    <tr>
                        <td class="py-3 text-gray-200 font-medium">{{ $project->title }}</td>
                        <td class="py-3 text-gray-400">{{ $project->category }}</td>
                        <td class="py-3">
                            <div class="flex gap-1">
                                @foreach(array_slice($project->tech_stack ?? [], 0, 2) as $tech)
                                    <span class="px-2 py-0.5 bg-gray-800 text-gray-400 text-xs rounded">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="py-3">
                            <span class="px-2 py-1 text-xs rounded-full {{ $project->status === 'published' ? 'bg-green-500/10 text-green-400' : 'bg-yellow-500/10 text-yellow-400' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td class="py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('projects.show', $project) }}" class="text-gray-400 hover:text-white transition" title="View">👁</a>
                                <a href="{{ route('admin.projects.edit', $project) }}" class="text-gray-400 hover:text-blue-400 transition" title="Edit">✏</a>
                                <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-400 transition" title="Delete">🗑</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
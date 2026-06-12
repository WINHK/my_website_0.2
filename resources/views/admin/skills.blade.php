@extends('layouts.admin')

@section('page-title', 'Manage Skills')

@section('content')
<div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-white">All Skills</h2>
        <a href="{{ route('admin.skills.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
            + Add Skill
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-800">
                    <th class="pb-3 font-medium">Skill</th>
                    <th class="pb-3 font-medium">Category</th>
                    <th class="pb-3 font-medium">Level</th>
                    <th class="pb-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($skills ?? [] as $skill)
                    <tr>
                        <td class="py-3 text-gray-200 font-medium">{{ $skill->name }}</td>
                        <td class="py-3 text-gray-400">{{ $skill->category }}</td>
                        <td class="py-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                @if($skill->level === 'Advanced') bg-green-500/10 text-green-400
                                @elseif($skill->level === 'Intermediate') bg-yellow-500/10 text-yellow-400
                                @else bg-blue-500/10 text-blue-400
                                @endif">
                                {{ $skill->level }}
                            </span>
                        </td>
                        <td class="py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.skills.edit', $skill) }}" class="text-gray-400 hover:text-blue-400 transition">✏</a>
                                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-400 hover:text-red-400 transition">🗑</button>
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
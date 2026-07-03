@extends('layouts.admin')

@section('page-title', 'Manage Coursework')

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-semibold text-white">Coursework</h2>
            <p class="text-sm text-gray-400 mt-1">{{ $courseworks->count() }} items</p>
        </div>
        <a href="{{ route('admin.coursework.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
            + Add Coursework
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Table --}}
    @if($courseworks->isEmpty())
        <div class="bg-gray-900 border border-gray-800 rounded-xl p-12 text-center">
            <p class="text-gray-500 text-lg mb-2">No coursework yet</p>
            <p class="text-gray-600 text-sm mb-6">Add your first coursework entry to get started.</p>
            <a href="{{ route('admin.coursework.create') }}" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                + Add Coursework
            </a>
        </div>
    @else
        <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-800 text-left">
                            <th class="px-6 py-4 text-gray-400 font-medium">Course</th>
                            <th class="px-6 py-4 text-gray-400 font-medium">Assignment</th>
                            <th class="px-6 py-4 text-gray-400 font-medium">Semester</th>
                            <th class="px-6 py-4 text-gray-400 font-medium">PDF</th>
                            <th class="px-6 py-4 text-gray-400 font-medium">Order</th>
                            <th class="px-6 py-4 text-gray-400 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach($courseworks as $coursework)
                            <tr class="hover:bg-gray-800/50 transition">
                                <td class="px-6 py-4">
                                    <div>
                                        <span class="inline-block px-2 py-0.5 bg-blue-500/10 border border-blue-500/30 text-blue-400 text-xs font-mono rounded mb-1">{{ $coursework->code }}</span>
                                        <p class="text-gray-200 font-medium">{{ $coursework->course_name }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="text-gray-300">{{ Str::limit($coursework->assignment_title, 40) }}</p>
                                    @if(!empty($coursework->tech_stack))
                                        <div class="flex flex-wrap gap-1 mt-1">
                                            @foreach(array_slice($coursework->tech_stack, 0, 3) as $tech)
                                                <span class="px-1.5 py-0.5 bg-gray-800 text-gray-500 text-xs rounded">{{ $tech }}</span>
                                            @endforeach
                                            @if(count($coursework->tech_stack) > 3)
                                                <span class="text-gray-600 text-xs">+{{ count($coursework->tech_stack) - 3 }}</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-400">{{ $coursework->semester }}</td>
                                <td class="px-6 py-4">
                                    @if($coursework->pdf_path)
                                        <a href="{{ route('coursework.pdf', $coursework) }}" target="_blank" class="text-green-400 hover:text-green-300 text-xs">📄 View</a>
                                    @else
                                        <span class="text-gray-600 text-xs">None</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-400">{{ $coursework->sort_order }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.coursework.edit', $coursework) }}" class="px-3 py-1.5 bg-gray-700 hover:bg-gray-600 text-gray-300 text-xs rounded-lg transition">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.coursework.destroy', $coursework) }}" onsubmit="return confirm('Are you sure you want to delete this?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-500/10 hover:bg-red-500/20 border border-red-500/30 text-red-400 text-xs rounded-lg transition">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
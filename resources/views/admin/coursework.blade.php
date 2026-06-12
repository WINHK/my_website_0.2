@extends('layouts.admin')

@section('page-title', 'Manage Coursework')

@section('content')
<div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-white">All Coursework</h2>
        <a href="{{ route('admin.coursework.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
            + Add Course
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-gray-400 border-b border-gray-800">
                    <th class="pb-3 font-medium">Code</th>
                    <th class="pb-3 font-medium">Course</th>
                    <th class="pb-3 font-medium">Assignment</th>
                    <th class="pb-3 font-medium">Semester</th>
                    <th class="pb-3 font-medium text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800">
                @foreach($courses ?? [] as $course)
                    <tr>
                        <td class="py-3 text-blue-400 font-mono">{{ $course->code }}</td>
                        <td class="py-3 text-gray-200">{{ $course->course_name }}</td>
                        <td class="py-3 text-gray-400">{{ $course->assignment_title }}</td>
                        <td class="py-3 text-gray-400">{{ $course->semester }}</td>
                        <td class="py-3 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.coursework.edit', $course) }}" class="text-gray-400 hover:text-blue-400 transition">✏</a>
                                <form method="POST" action="{{ route('admin.coursework.destroy', $course) }}" class="inline" onsubmit="return confirm('Are you sure?')">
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
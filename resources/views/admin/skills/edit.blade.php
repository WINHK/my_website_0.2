@extends('layouts.admin')

@section('page-title', 'Edit Skill')

@section('content')
<div class="max-w-2xl">
    <div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
        <h2 class="text-lg font-semibold text-white mb-6">Edit Skill: {{ $skill->name }}</h2>

        @if($errors->any())
            <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.skills.update', $skill) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm text-gray-400 mb-1">Skill Name <span class="text-red-400">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" required
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label for="category" class="block text-sm text-gray-400 mb-1">Category <span class="text-red-400">*</span></label>
                <input type="text" id="category" name="category" value="{{ old('category', $skill->category) }}" required
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label for="level" class="block text-sm text-gray-400 mb-1">Level <span class="text-red-400">*</span></label>
                <select id="level" name="level" required
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 focus:outline-none focus:border-blue-500 transition">
                    <option value="Beginner" {{ old('level', $skill->level) === 'Beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="Intermediate" {{ old('level', $skill->level) === 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="Advanced" {{ old('level', $skill->level) === 'Advanced' ? 'selected' : '' }}>Advanced</option>
                </select>
            </div>

            <div>
                <label for="icon" class="block text-sm text-gray-400 mb-1">Icon</label>
                <input type="text" id="icon" name="icon" value="{{ old('icon', $skill->icon) }}"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div>
                <label for="sort_order" class="block text-sm text-gray-400 mb-1">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $skill->sort_order) }}"
                       class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 focus:outline-none focus:border-blue-500 transition">
            </div>

            <div class="flex items-center gap-3 pt-4 border-t border-gray-800">
                <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition">
                    Update Skill
                </button>
                <a href="{{ route('admin.skills.index') }}" class="px-6 py-2.5 bg-gray-700 hover:bg-gray-600 text-gray-300 text-sm font-medium rounded-lg transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
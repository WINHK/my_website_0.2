@extends('layouts.app')

@section('title', 'Contact — Portfolio')

@section('content')
<section class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="mb-8 text-sm text-gray-400">
            <a href="{{ route('home') }}" class="hover:text-blue-400 transition">Home</a>
            <span class="mx-2">›</span>
            <span class="text-gray-200">Contact</span>
        </nav>

        {{-- Header --}}
        <div class="text-center mb-12">
            <p class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2">Reach Out</p>
            <h1 class="text-3xl sm:text-4xl font-bold text-white mb-4">Get in Touch</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Have a question or opportunity? I'd love to hear from you.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-5xl mx-auto">
            {{-- Contact Info --}}
            <div class="space-y-6">
                <h3 class="text-xl font-semibold text-white mb-6">Contact Information</h3>

                <div class="space-y-4">
                    <div class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4">
                        <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400">✉</div>
                        <div>
                            <p class="text-sm text-gray-400">Email</p>
                            <p class="text-gray-200">yourname@connect.ust.hk</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4">
                        <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400">⟨/⟩</div>
                        <div>
                            <p class="text-sm text-gray-400">GitHub</p>
                            <p class="text-gray-200">github.com/yourname</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4">
                        <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400 font-bold text-xs">in</div>
                        <div>
                            <p class="text-sm text-gray-400">LinkedIn</p>
                            <p class="text-gray-200">linkedin.com/in/yourname</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4">
                        <div class="w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400">📍</div>
                        <div>
                            <p class="text-sm text-gray-400">Location</p>
                            <p class="text-gray-200">Hong Kong SAR</p>
                        </div>
                    </div>
                </div>

                <div class="bg-green-500/10 border border-green-500/30 rounded-xl p-4 text-center">
                    <p class="text-green-400 text-sm font-medium">Available for Internship & Graduate Opportunities</p>
                </div>
            </div>

            {{-- Contact Form --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl p-8">
                <h3 class="text-xl font-semibold text-white mb-6">Send a Message</h3>

                @if(session('success'))
                    <div class="mb-6 bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="first_name" class="block text-sm text-gray-400 mb-1">First Name</label>
                            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required
                                   class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                        </div>
                        <div>
                            <label for="last_name" class="block text-sm text-gray-400 mb-1">Last Name</label>
                            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required
                                   class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                        </div>
                    </div>
                    <div>
                        <label for="email" class="block text-sm text-gray-400 mb-1">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label for="subject" class="block text-sm text-gray-400 mb-1">Subject</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                               class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition">
                    </div>
                    <div>
                        <label for="body" class="block text-sm text-gray-400 mb-1">Message</label>
                        <textarea id="body" name="body" rows="5" required
                                  class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 transition resize-none">{{ old('body') }}</textarea>
                    </div>
                    <button type="submit" class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition">
                        Send Message →
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
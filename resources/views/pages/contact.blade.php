@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<section class="pt-24 pb-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page introduction --}}
        <div data-page-intro>
            {{-- Breadcrumb --}}
            <nav
                data-page-intro-item
                class="mb-8 text-sm text-gray-400"
                aria-label="Breadcrumb"
            >
                <a
                    href="{{ route('home') }}"
                    data-motion-link
                    class="inline-block hover:text-blue-400 transition-colors"
                >
                    {{ __('messages.breadcrumb.home') }}
                </a>

                <span class="mx-2" aria-hidden="true">›</span>
                <span class="text-gray-200">{{ __('messages.contact.breadcrumb') }}</span>
            </nav>

            {{-- Header --}}
            <div class="text-center mb-12">
                <p
                    data-page-intro-item
                    class="text-sm text-blue-400 font-medium uppercase tracking-wider mb-2"
                >
                    {{ __('messages.contact.reach_out') }}
                </p>

                <h1
                    data-page-intro-item
                    class="text-3xl sm:text-4xl font-bold text-white mb-4"
                >
                    {{ __('messages.contact.get_in_touch') }}
                </h1>

                <p
                    data-page-intro-item
                    class="text-gray-400 max-w-2xl mx-auto"
                >
                    {{ __('messages.contact.description') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 max-w-5xl mx-auto">

            {{-- Contact information --}}
            <div data-reveal class="space-y-6">
                <h2 class="text-xl font-semibold text-white mb-6">
                    {{ __('messages.contact.information') }}
                </h2>

                <div data-list-group class="space-y-4">
                    {{-- Email --}}
                    <a
                        href="mailto:twtamaa@connect.ust.hk"
                        data-list-item
                        data-hover-card
                        data-motion-icon-parent
                        class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4 hover:border-blue-500/40 transition-colors"
                    >
                        <div
                            data-motion-icon
                            class="shrink-0 w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400"
                        >
                            ✉
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm text-gray-400">{{ __('messages.contact.email_label') }}</p>
                            <p class="text-gray-200 break-all">
                                twtamaa@connect.ust.hk
                            </p>
                        </div>
                    </a>

                    {{-- GitHub --}}
                    <a
                        href="https://github.com/WINHK"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-list-item
                        data-hover-card
                        data-motion-icon-parent
                        class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4 hover:border-blue-500/40 transition-colors"
                    >
                        <div
                            data-motion-icon
                            class="shrink-0 w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400"
                        >
                            ⟨/⟩
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">{{ __('messages.contact.github') }}</p>
                            <p class="text-gray-200">github.com/WINHK</p>
                        </div>
                    </a>

                    {{-- Instagram --}}
                    <a
                        href="https://www.instagram.com/winhk520"
                        target="_blank"
                        rel="noopener noreferrer"
                        data-list-item
                        data-hover-card
                        data-motion-icon-parent
                        class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4 hover:border-blue-500/40 transition-colors"
                    >
                        <div
                            data-motion-icon
                            class="shrink-0 w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400 font-bold text-xs"
                        >
                            IG
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">{{ __('messages.contact.instagram') }}</p>
                            <p class="text-gray-200">@winhk520</p>
                        </div>
                    </a>

                    {{-- Location --}}
                    <div
                        data-list-item
                        data-hover-card
                        data-motion-icon-parent
                        class="flex items-center gap-4 bg-gray-900 border border-gray-800 rounded-xl p-4 hover:border-blue-500/40 transition-colors"
                    >
                        <div
                            data-motion-icon
                            class="shrink-0 w-10 h-10 bg-blue-500/10 rounded-lg flex items-center justify-center text-blue-400"
                        >
                            📍
                        </div>

                        <div>
                            <p class="text-sm text-gray-400">{{ __('messages.contact.location') }}</p>
                            <p class="text-gray-200">Hong Kong SAR</p>
                        </div>
                    </div>
                </div>

                <div
                    data-reveal
                    class="bg-green-500/10 border border-green-500/30 rounded-xl p-4 text-center"
                >
                    <div class="flex items-center justify-center gap-2">
                        <span class="relative flex w-3 h-3">
                            <span class="absolute inline-flex w-full h-full rounded-full bg-green-400 opacity-40"></span>
                            <span class="relative inline-flex w-3 h-3 rounded-full bg-green-400"></span>
                        </span>

                        <p class="text-green-400 text-sm font-medium">
                            {{ __('messages.contact.available') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Contact form --}}
            <div
                data-reveal
                data-hover-card
                class="bg-gray-900 border border-gray-800 rounded-xl p-6 sm:p-8 hover:border-gray-700 transition-colors"
            >
                <h2 class="text-xl font-semibold text-white mb-6">
                    {{ __('messages.contact.send_message_section') }}
                </h2>

                @if(session('success'))
                    <div
                        data-reveal
                        role="status"
                        class="mb-6 bg-green-500/10 border border-green-500/30 text-green-400 px-4 py-3 rounded-lg text-sm"
                    >
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div
                        role="alert"
                        class="mb-6 bg-red-500/10 border border-red-500/30 text-red-400 px-4 py-3 rounded-lg text-sm"
                    >
                        <p class="font-medium mb-2">
                            {{ __('messages.general.correct_errors') }}
                        </p>

                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('contact.store') }}"
                    class="space-y-4"
                >
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div data-form-field>
                            <label
                                for="first_name"
                                class="block text-sm text-gray-400 mb-1"
                            >
                                {{ __('messages.contact.first_name') }}
                            </label>

                            <input
                                type="text"
                                id="first_name"
                                name="first_name"
                                value="{{ old('first_name') }}"
                                required
                                autocomplete="given-name"
                                class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                            >
                        </div>

                        <div data-form-field>
                            <label
                                for="last_name"
                                class="block text-sm text-gray-400 mb-1"
                            >
                                {{ __('messages.contact.last_name') }}
                            </label>

                            <input
                                type="text"
                                id="last_name"
                                name="last_name"
                                value="{{ old('last_name') }}"
                                required
                                autocomplete="family-name"
                                class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                            >
                        </div>
                    </div>

                    <div data-form-field>
                        <label
                            for="email"
                            class="block text-sm text-gray-400 mb-1"
                        >
                            {{ __('messages.contact.email') }}
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                    </div>

                    <div data-form-field>
                        <label
                            for="subject"
                            class="block text-sm text-gray-400 mb-1"
                        >
                            {{ __('messages.contact.subject') }}
                        </label>

                        <input
                            type="text"
                            id="subject"
                            name="subject"
                            value="{{ old('subject') }}"
                            required
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition"
                        >
                    </div>

                    <div data-form-field>
                        <label
                            for="body"
                            class="block text-sm text-gray-400 mb-1"
                        >
                            {{ __('messages.contact.message') }}
                        </label>

                        <textarea
                            id="body"
                            name="body"
                            rows="5"
                            required
                            class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2.5 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition resize-none"
                        >{{ old('body') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        data-animated-button
                        data-arrow-link
                        class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-lg shadow-blue-600/20 transition-colors"
                    >
                        <span>{{ __('messages.contact.send_btn') }}</span>
                        <span data-arrow aria-hidden="true">→</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
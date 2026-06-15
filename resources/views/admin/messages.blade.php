@extends('layouts.admin')

@section('page-title', 'Contact Messages')

@section('content')
<div class="bg-gray-900 border border-gray-800 rounded-xl p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-lg font-semibold text-white">All Messages</h2>
        @php $unreadCount = ($messages ?? collect())->where('is_read', false)->count(); @endphp
        @if($unreadCount > 0)
            <span class="px-3 py-1 bg-red-500/10 text-red-400 text-sm rounded-full border border-red-500/30">{{ $unreadCount }} Unread</span>
        @endif
    </div>

    <div class="space-y-4">
        @foreach($messages ?? [] as $message)
            <div class="flex items-start gap-4 p-4 rounded-lg {{ $message->is_read ? 'bg-gray-800/30' : 'bg-gray-800/50 border border-gray-700' }}">
                
                {{-- User Initials Avatar --}}
                <div class="w-10 h-10 bg-blue-500/20 rounded-full flex items-center justify-center text-sm font-bold text-blue-400 flex-shrink-0">
                    {{ strtoupper(substr($message->first_name, 0, 1) . substr($message->last_name, 0, 1)) }}
                </div>
                
                {{-- Message Information Content Block --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="text-sm font-medium text-white">{{ $message->first_name }} {{ $message->last_name }}</p>
                        <span class="text-xs text-gray-500">— {{ $message->email }}</span>
                    </div>
                    
                    {{-- Subject --}}
                    <p class="text-sm font-semibold text-blue-400 mt-1">Subject: {{ $message->subject }}</p>
                    
                    {{-- Actual Message Text --}}
                    <p class="text-sm text-gray-300 mt-2 bg-gray-950/40 p-3 rounded-lg border border-gray-800 whitespace-pre-wrap">
                        {{ $message->body }}
                    </p>
                    
                    {{-- Timestamp --}}
                    <p class="text-xs text-gray-500 mt-2">{{ $message->created_at->diffForHumans() }}</p>
                </div>

                {{-- Action Buttons --}}
                <div class="flex gap-2 flex-shrink-0">
                    <a href="mailto:{{ $message->email }}" class="text-gray-400 hover:text-blue-400 transition" title="Reply">↩</a>
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="inline" onsubmit="return confirm('Are you sure?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-gray-400 hover:text-red-400 transition" title="Delete">🗑</button>
                    </form>
                </div>

            </div>
        @endforeach
    </div>
</div>
@endsection
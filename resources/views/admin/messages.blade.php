@extends('layouts.main')

@section('title', 'Contact Messages')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <div class="mb-8 flex items-center">
            <a href="{{ route('admin.dashboard') }}" class="mr-4 text-gray-600 hover:text-gray-800">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900 flex items-center">
                    <i class="fas fa-envelope text-pink-500 mr-3"></i>
                    Contact Messages
                </h1>
                <p class="text-gray-600 mt-2">Messages sent from the public contact page</p>
            </div>
        </div>

        <div class="space-y-4">
            @forelse($messages as $message)
                <div class="medical-card p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-2">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">
                                {{ $message->first_name }} {{ $message->last_name }}
                                <span class="ml-2 px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">{{ ucfirst($message->subject) }}</span>
                            </h3>
                            <p class="text-sm text-gray-600">
                                <a href="mailto:{{ $message->email }}" class="text-blue-600 hover:underline">{{ $message->email }}</a>
                                @if($message->phone) &middot; {{ $message->phone }} @endif
                                @if($message->organization) &middot; {{ $message->organization }} @endif
                            </p>
                        </div>
                        <p class="text-xs text-gray-500">{{ $message->created_at->format('M d, Y g:i A') }} ({{ $message->created_at->diffForHumans() }})</p>
                    </div>
                    <p class="mt-4 text-gray-700 whitespace-pre-line">{{ $message->message }}</p>
                    @if($message->newsletter)
                        <p class="mt-3 text-xs text-green-700"><i class="fas fa-check mr-1"></i>Subscribed to the newsletter</p>
                    @endif
                </div>
            @empty
                <div class="medical-card p-8 text-center text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3"></i>
                    <p>No messages yet.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $messages->links() }}
        </div>
    </div>
</div>
@endsection

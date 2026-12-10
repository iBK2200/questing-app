@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Notifications</h1>

    <div class="bg-white dark:bg-gray-800 p-6 rounded">
        @if ($notifications->isEmpty())
            <p>You have no notifications yet.</p>
        @else
            <ul class="space-y-4">
                @foreach ($notifications as $notification)
                    <li>
                        <p>
                            <span class="font-semibold">{{ $notification->data['commenter'] }}</span>
                            commented on
                            <a href="{{ route('quests.show', $notification->data['quest_id']) }}"
                               class="text-indigo-600 dark:text-indigo-300 hover:underline">
                                {{ $notification->data['quest_title'] }}
                            </a>
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
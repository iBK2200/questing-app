@extends('layouts.app')

@section('title', $quester->username)

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">

    <div class="bg-white dark:bg-gray-800 p-6">
        <h1 class="text-2xl font-bold">{{ $quester->username }}</h1>

        <ul class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            <li><strong>Guild:</strong> {{ $quester->guild->name }}</li>
            <li><strong>Level:</strong> {{ $quester->profile?->level ?? 'N/A' }}</li>
            <li><strong>EXP:</strong> {{ $quester->profile?->exp_points ?? 0 }}</li>
        </ul>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6">
        <h2 class="text-lg font-semibold mb-2">Quests posted ({{ $quester->user->postedQuests->count() }})</h2>
        @if ($quester->user->postedQuests->isEmpty())
            <p>No quests posted yet.</p>
        @else
            <ul class="space-y-2">
                @foreach ($quester->user->postedQuests as $quest)
                    <li>
                        <a href="{{ route('quests.show', $quest) }}" class="text-indigo-600 dark:text-indigo-300 hover:underline">
                            {{ $quest->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 p-6">
        <h2 class="text-lg font-semibold mb-2">Quests taken on ({{ $quester->quests->count() }})</h2>
        @if ($quester->quests->isEmpty())
            <p>No quests undertaken yet.</p>
        @else
            <ul class="space-y-2">
                @foreach ($quester->quests as $quest)
                    <li>
                        <a href="{{ route('quests.show', $quest) }}" class="text-indigo-600 dark:text-indigo-300 hover:underline">
                            {{ $quest->title }}
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="bg-white dark:bg-gray-800 p-6">
        <h2 class="text-lg font-semibold mb-2">Comments ({{ $quester->user->comments->count() }})</h2>
        @if ($quester->user->comments->isEmpty())
            <p class="text-gray-600 dark:text-gray-400">No comments posted yet.</p>
        @else
            @foreach ($quester->user->comments as $comment)
                <div class="mb-4">
                    <p>{{ $comment->body }}</p>
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                        commented on:
                        <a href="{{ route('quests.show', $comment->quest) }}" class="text-indigo-600 dark:text-indigo-300 hover:underline">
                            {{ $comment->quest->title }}
                        </a>
                    </span>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
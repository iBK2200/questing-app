@extends('layouts.app')

@section('title', 'Questers on ' . $quest->title)

@section('content')
<div class="max-w-4xl mx-auto p-6 space-y-6">

    <a href="{{ route('quests.show', $quest) }}" class="text-indigo-600 dark:text-indigo-300 hover:underline">
        Back to {{ $quest->title }}
    </a>

    <div class="bg-white dark:bg-gray-800 p-6">
        <h1 class="text-2xl font-bold mb-4">Questers currently on {{ $quest->title }}</h1>

        @if ($quest->questers->isEmpty())
            <p>No questers have taken on this quest yet.</p>
        @else
            <ul class="space-y-3">
                @foreach ($quest->questers as $quester)
                    <li>
                        <a href="{{ route('questers.show', $quester) }}" class="text-indigo-600 dark:text-indigo-300 hover:underline">
                            {{ $quester->username }}
                        </a>
                        <span class="text-sm text-gray-600 dark:text-gray-400">
                            · {{ $quester->guild->name }}
                            · Level {{ $quester->profile?->level ?? 'N/A' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
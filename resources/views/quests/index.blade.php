@extends('layouts.app')

@section('title', 'Quests')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Quest Board</h1>
        <a href="{{ route('quests.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">
            Post a Quest
        </a>
    </div>

    @if ($quests->isEmpty())
        <p>No quests yet.</p>
    @else
        <ul class="space-y-4">
            @foreach ($quests as $quest)
                <li class="bg-white dark:bg-gray-800 p-4 rounded">
                    <h2 class="text-lg font-semibold">
                        <a href="{{ route('quests.show', $quest) }}" class="text-indigo-700 dark:text-indigo-300 hover:underline">
                            {{ $quest->title }}
                        </a>
                    </h2>

                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Posted by
                        @if ($quest->poster->quester)
                            <a href="{{ route('questers.show', $quest->poster->quester) }}" class="hover:underline">
                                {{ $quest->poster->quester->username }}
                            </a>
                        @else
                            {{ $quest->poster->name }}
                        @endif
                    </p>

                    <p class="mt-2">{{ $quest->description }}</p>

                    <p class="mt-2 text-sm">
                        Difficulty {{ $quest->difficulty }}/5 · {{ $quest->exp_reward }} EXP ·
                        {{ $quest->comments_count }} {{ Str::plural('comment', $quest->comments_count) }}
                    </p>
                </li>
            @endforeach
        </ul>

        <div class="mt-6">
            {{ $quests->links() }}
        </div>
    @endif
</div>
@endsection
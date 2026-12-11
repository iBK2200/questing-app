@extends('layouts.app')

@section('title', $quest->title)

@section('content')
    <div class="max-w-4xl mx-auto p-6 space-y-6">

        <a href="{{ route('quests.index') }}" class="text-indigo-600 dark:text-indigo-300 hover:underline">
            Back to Quest Board
        </a>

        <div class="bg-white dark:bg-gray-800 p-6 rounded space-y-4">

            @if ($quest->image_path)
                <img src="{{ asset('storage/' . $quest->image_path) }}" alt="Image for the quest {{ $quest->title }}"
                    class="w-20 h-20 rounded">
            @endif

            <h1 class="text-2xl font-bold">{{ $quest->title }}</h1>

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

            <p>{{ $quest->description }}</p>

            <p class="text-sm">
                Difficulty {{ $quest->difficulty }}/5 · {{ $quest->exp_reward }} EXP reward
            </p>

            <p class="text-sm text-red-500">
                You may encounter: {{ $enemy }}
            <p>
                <a href="{{ route('quests.questers', $quest) }}"
                    class="text-indigo-700 dark:text-indigo-300 hover:underline">
                    View all questers on this quest ({{ $quest->questers()->count() }})
                </a>
            </p>

            <div class="flex mx-auto space-x-4">
                @can('update', $quest)
                    <a href="{{ route('quests.edit', $quest) }}" class="bg-indigo-600 text-white px-4 py-2 rounded">
                        Edit
                    </a>
                @endcan

                @can('delete', $quest)
                    <form method="POST" action="{{ route('quests.destroy', $quest) }}"
                        onsubmit="return confirm('Delete this quest?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                            Delete
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded">
            <livewire:comments :quest="$quest" />
        </div>
    </div>
@endsection
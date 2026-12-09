@extends('layouts.app')

@section('title', 'Edit Quest')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Edit Quest</h1>

    <form method="POST" action="{{ route('quests.update', $quest) }}"
          class="bg-white dark:bg-gray-800 p-6 rounded space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $quest->title) }}"
                class="w-full rounded text-white dark:bg-gray-900 dark:text-white">
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"
                class="w-full rounded text-white dark:bg-gray-900 dark:text-white">{{ old('description', $quest->description) }}</textarea>
        </div>

        <div>
            <label for="difficulty">Difficulty (1–10)</label>
            <input type="number" id="difficulty" name="difficulty" min="1" max="10" value="{{ old('difficulty', $quest->difficulty) }}"
                class="w-full rounded text-white dark:bg-gray-900 dark:text-white">
        </div>

        <div>
            <label for="exp_reward">EXP Reward</label>
            <input type="number" id="exp_reward" name="exp_reward" min="0" value="{{ old('exp_reward', $quest->exp_reward) }}"
                class="w-full rounded text-white dark:bg-gray-900 dark:text-white">
        </div>

        <p><button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Save changes</button></p>
        <p><a href="{{ route('quests.show', $quest) }}" class="mt-4 text-indigo-700 dark:text-indigo-300 hover:underline">Cancel</a></form></p>
    </form>
</div>
@endsection
@extends('layouts.app')

@section('title', 'Create Quest')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Create Quest</h1>

    <form method="POST" action="{{ route('quests.store') }}" enctype="multipart/form-data"
          class="bg-white dark:bg-gray-800 p-6 rounded space-y-4">
        @csrf
        <p> Name: <input type="text" name="title"
            value="{{ old('title') }}" class="w-full rounded text-gray-900 dark:bg-gray-900 dark:text-white"></p>
        <p> Description: <input type="text" name="description"
            value="{{ old('description') }}" class="w-full rounded text-gray-900 dark:bg-gray-900 dark:text-white"></p>
        <p> Difficulty: <input type="text" name="difficulty"
            value="{{ old('difficulty') }}" class="w-full rounded text-gray-900 dark:bg-gray-900 dark:text-white"></p>
        <p> EXP Reward: <input type="text" name="exp_reward"
            value="{{ old('exp_reward') }}" class="w-full rounded text-gray-900 dark:bg-gray-900 dark:text-white"></p>
        <p> Image: <input type="file" name="image" class="w-full"></p>
        @error('image')
            <div class="error text-sm text-red-600">{{ $message }}</div>
        @enderror
        <p> <input type="submit" value="Create Quest" class="bg-indigo-600 text-white px-4 py-2 rounded"></p>
        <p> <a href="{{ route('quests.index') }}" class="mt-10 text-indigo-700 dark:text-indigo-300 hover:underline">Cancel</a></p>
    </form>
</div>
@endsection
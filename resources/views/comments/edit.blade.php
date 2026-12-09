@extends('layouts.app')

@section('title', 'Edit Comment')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-3">Edit Comment</h1>

    <form method="POST" action="{{ route('comments.update', $comment) }}"
          class="bg-white dark:bg-gray-800 p-6 rounded space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="body">Content</label>
            <textarea id="body" name="body" rows="4"
                class="w-full rounded text-white dark:bg-gray-900">{{ old('body', $comment->body) }}</textarea>
        </div>
        @error('body')
            <div class="error text-sm text-red-600">{{ $message }}</div>
        @enderror

        <p><button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Save changes</button></p>
        <p><a href="{{ route('quests.show', $comment->quest) }}" class="mt-4 text-indigo-700 dark:text-indigo-300 hover:underline">Cancel</a></p>
    </form>
</div>
@endsection
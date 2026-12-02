@extends('layouts.app')

@section('title', $quest->title)

@section('content')
<ul>
    <li><strong>Title:</strong> {{ $quest->title }}</li>
    <li><strong>Description:</strong> {{ $quest->description }}</li>
    <li><strong>Difficulty:</strong> {{ $quest->difficulty }}</li>
    <li><strong>EXP Reward:</strong> {{ $quest->exp_reward }}</li>
    <li><strong>Posted by:</strong> {{ $quest->poster->quester->username }}</li>
</ul>

<form method="POST" action="{{ route('quests.destroy', $quest) }}">
    @csrf
    @method('DELETE')
    <button type="submit">Delete Quest</button>
</form>

<h2>Comments ({{ $quest->comments->count() }})</h2>

@if ($quest->comments->isEmpty())
    <p>No comments posted yet.</p>
@else
    @foreach ($quest->comments as $comment)
        <div>
            <strong>{{ $comment->user->quester?->username ?? $comment->user->name }}</strong>
            <span>{{ $comment->created_at->diff() }}</span>
            <p>{{ $comment->body }}</p>
        </div>
    @endforeach
@endif

<form method="POST" action="{{ route('comments.store', $quest) }}">
    @csrf
    <textarea name="body" rows="2">{{ old('body') }}</textarea>
    <button type="submit">Post comment</button>
</form>

<p><a href="{{ route('quests.edit', $quest) }}">Edit Quest</a></p>

<p><a href="{{ route('quests.index') }}">Back to Quests</a></p>
@endsection


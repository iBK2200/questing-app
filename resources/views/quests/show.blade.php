@extends('layouts.app')

@section('title', $quest->title)

@section('content')
    <ul>
        <li><strong>Title:</strong> {{ $quest->title }}</li>
        <li><strong>Description:</strong> {{ $quest->description }}</li>
        <li><strong>Difficulty:</strong> {{ $quest->difficulty }}</li>
        <li><strong>EXP Reward:</strong> {{ $quest->exp_reward }}</li>
        <li><strong>Posted by:</strong>
            @if ($quest->poster->quester)
                <a href="{{ route('questers.show', $quest->poster->quester) }}">
                    {{ $quest->poster->quester->username }}
                </a>
            @else
                {{ $quest->poster->name }}
            @endif
        </li>
    </ul>

    <p><a href="{{ route('quests.edit', $quest) }}">Edit Quest</a></p>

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
                <strong>
                    @if ($comment->user->quester)
                        <a href="{{ route('questers.show', $comment->user->quester) }}">
                            {{ $comment->user->quester->username }}
                        </a>
                    @else
                        {{ $comment->user->name }}
                    @endif
                </strong>
                <span>{{ $comment->created_at->diffForHumans() }}</span>
                <p>{{ $comment->body }}</p>
                <a href="{{ route('comments.edit', $comment) }}">Edit</a>
                <form method="POST" action="{{ route('quests.destroy', $quest) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete Quest</button>
                </form>
            </div>
        @endforeach
    @endif

    <form method="POST" action="{{ route('comments.store', $quest) }}">
        @csrf
        <textarea name="body" rows="2">{{ old('body') }}</textarea>
        <button type="submit">Post comment</button>
    </form>

    <p><a href="{{ route('quests.index') }}">Back to Quests</a></p>
@endsection
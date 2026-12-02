@extends('layouts.app')

@section('title', $quester->username)

@section('content')
<div>

    <h1>{{ $quester->username }}</h1>

    <ul>
        <li><strong>Guild:</strong> {{ $quester->guild->name }}</li>
        <li><strong>Level:</strong> {{ $quester->profile?->level ?? 'N/A' }}</li>
        <li><strong>EXP:</strong> {{ $quester->profile?->exp_points ?? 0 }}</li>
    </ul>

    <h2>Quests posted ({{ $quester->user->postedQuests->count() }})</h2>
    @if ($quester->user->postedQuests->isEmpty())
        <p>No quests posted yet.</p>
    @else
        <ul>
            @foreach ($quester->user->postedQuests as $quest)
                <li>
                    <a href="{{ route('quests.show', $quest) }}">
                        {{ $quest->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <h2>Quests taken on ({{ $quester->quests->count() }})</h2>
    @if ($quester->quests->isEmpty())
        <p>No quests undertaken yet.</p>
    @else
        <ul>
            @foreach ($quester->quests as $quest)
                <li>
                    <a href="{{ route('quests.show', $quest) }}">
                        {{ $quest->title }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <h2>Comments ({{ $quester->user->comments->count() }})</h2>
    @if ($quester->user->comments->isEmpty())
        <p>No comments posted yet.</p>
    @else
        @foreach ($quester->user->comments as $comment)
            <div>
                <p>{{ $comment->body }}</p>
                <span>
                    commented on:
                    <a href="{{ route('quests.show', $comment->quest) }}">
                        {{ $comment->quest->title }}
                    </a>
                </span>
            </div>
        @endforeach
    @endif
</div>
@endsection
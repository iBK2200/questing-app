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
        @if ($quest->image_path)
            <img src="{{ asset('storage/' . $quest->image_path) }}" alt="Quest Image" height:"400" width="400">
        @endif
    </ul>

    <p><a href="{{ route('quests.edit', $quest) }}">Edit Quest</a></p>

    <form method="POST" action="{{ route('quests.destroy', $quest) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete Quest</button>
    </form>

    <livewire:comments :quest="$quest" />

    <p>
        <a href="{{ route('quests.questers', $quest) }}">
            View all questers on this quest ({{ $quest->questers()->count() }})
        </a>
    </p>

    <p><a href="{{ route('quests.index') }}">Back to Quests</a></p>
@endsection
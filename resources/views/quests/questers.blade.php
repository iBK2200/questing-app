@extends('layouts.app')

@section('title', 'Questers on ' . $quest->title)

@section('content')

@if ($quest->questers->isEmpty())
    <p>No questers have taken on this quest yet.</p>
@else
    <ul>
        @foreach ($quest->questers as $quester)
            <li>
                <a href="{{ route('questers.show', $quester) }}">{{ $quester->username }}</a>
                · {{ $quester->guild->name }}
                · Level {{ $quester->profile?->level ?? 'N/A' }}
            </li>
        @endforeach
    </ul>
@endif

<p><a href="{{ route('quests.show', $quest) }}">Back to {{ $quest->title }}</a></p>
@endsection
@extends('layouts.app')

@section('title', 'Quests')

@section('content')
    <ul>
        @foreach ($quests as $quest)
            <li>
                <a href="{{ route('quests.show', $quest) }}">{{ $quest->title }}</a>
            </li>
        @endforeach
    </ul>
        {{ $quests->links() }}
        <a href="{{ route('quests.create') }}" >Create New Quest</a>
@endsection
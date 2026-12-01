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

<p><a href="{{ route('quests.index') }}">Back to Quests</a></p>
@endsection


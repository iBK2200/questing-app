@extends('layouts.app')

@section('title', 'Edit Quest')

@section('content')
<form method="POST" action="{{ route('quests.update', $quest) }}">
    @csrf
    @method('PUT')

    <div>
        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $quest->title) }}">
    </div>

    <div>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $quest->description) }}</textarea>
    </div>

    <div>
        <label for="difficulty">Difficulty (1–10)</label>
        <input type="number" id="difficulty" name="difficulty" min="1" max="10" value="{{ old('difficulty', $quest->difficulty) }}">
    </div>

    <div>
        <label for="exp_reward">EXP Reward</label>
        <input type="number" id="exp_reward" name="exp_reward" min="0" value="{{ old('exp_reward', $quest->exp_reward) }}">
    </div>

    <button type="submit">Save changes</button>
</form>

<p><a href="{{ route('quests.show', $quest) }}">Cancel</a></p>
@endsection
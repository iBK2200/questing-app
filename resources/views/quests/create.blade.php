@extends('layouts.app')

@section('title', 'Create Quest')

@section('content')

<form method="POST" action="{{ route('quests.store') }}">
    @csrf
    <p> Name: <input type="text" name="title"></p>
    <p> Description: <input type="text" name="description"></p>
    <p> Difficulty: <input type="text" name="difficulty"></p>
    <p> EXP Reward: <input type="text" name="exp_reward"></p>
    <p><input type="submit" value="Create Quest"></p>
    <a href="{{ route('quests.index') }}">Cancel</a>
</form>
@endsection
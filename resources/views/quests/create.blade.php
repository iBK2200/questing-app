@extends('layouts.app')

@section('title', 'Create Quest')

@section('content')

<form method="POST" action="{{ route('quests.store') }}" enctype="multipart/form-data">
    @csrf
    <p> Name: <input type="text" name="title"
        value="{{ old('title') }}"></p>
    <p> Description: <input type="text" name="description"
        value="{{ old('description') }}"></p>
    <p> Difficulty: <input type="text" name="difficulty"
        value="{{ old('difficulty') }}"></p>
    <p> EXP Reward: <input type="text" name="exp_reward"
        value="{{ old('exp_reward') }}"></p>
    <p> Image: <input type="file" name="image"></p>
    @error('image')
        <div class="error">{{ $message }}</div>
    @enderror
    <p><input type="submit" value="Create Quest"></p>
    <a href="{{ route('quests.index') }}">Cancel</a>
</form>
@endsection
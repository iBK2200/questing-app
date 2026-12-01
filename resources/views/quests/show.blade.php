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
@endsection
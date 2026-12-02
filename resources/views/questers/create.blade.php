@extends ('layouts.app')

@section('title', 'Create your Quester')

@section('content')
    <h1>Create your Quester</h1>

    <form method="POST" action="{{ route('questers.store') }}">
        @csrf
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}">
        </div>

        <div>
            <label for="age">Age</label>
            <input type="number" id="age" name="age" value="{{ old('age') }}">
        </div>

        <div>
            <label for="guild_id">Guild</label>
            <select id="guild_id" name="guild_id">
                @foreach ($guilds as $guild)
                    <option value="{{ $guild->id }}" {{ old('guild_id') == $guild->id ? 'selected' : '' }}>
                        {{ $guild->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Create Quester</button>
    </form>
@endsection
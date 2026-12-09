@extends ('layouts.app')

@section('title', 'Create your Quester')

@section('content')
<div class="max-w-4xl mx-auto p-6">

    <h1 class="text-2xl font-bold mb-6">Create your Quester</h1>

    <form method="POST" action="{{ route('questers.store') }}"
          class="bg-white dark:bg-gray-800 p-3 rounded space-y-4">
        @csrf
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}"
                   class="w-full rounded text-white dark:bg-gray-900">
        </div>

        <div>
            <label for="age">Age</label>
            <input type="number" id="age" name="age" value="{{ old('age') }}"
                   class="w-full rounded text-white dark:bg-gray-900">
        </div>

        <div>
            <label for="guild_id">Guild</label>
            <select id="guild_id" name="guild_id"
                    class="w-full rounded text-white dark:bg-gray-900">
                @foreach ($guilds as $guild)
                    <option value="{{ $guild->id }}" {{ old('guild_id') == $guild->id ? 'selected' : '' }}>
                        {{ $guild->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Create Quester</button>
    </form>
</div>
@endsection
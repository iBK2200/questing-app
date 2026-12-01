<x-app-layout>
    <ul>
        @foreach ($quests as $quest)
            <li>
                <a href="{{ route('quests.show', $quest) }}">{{ $quest->title }}</a>
                by {{ $quest->poster->quester->username }}
            </li>
        @endforeach
    </ul>

    {{ $quests->links() }}
    <a href="{{ route('quests.create') }}" >Create New Quest</a>
</x-app-layout>
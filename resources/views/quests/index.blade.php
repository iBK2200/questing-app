@foreach ($quests as $quest)
<li>
    <a href="{{ route('quests.show', $quest->id) }}">{{ $quest->title }}</a>
</li>
@endforeach

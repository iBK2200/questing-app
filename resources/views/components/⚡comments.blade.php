<?php

use App\Models\Comment;
use App\Models\Quest;
use Livewire\Component;

new class extends Component
{
    public Quest $quest;

    public string $body = '';

    public function comments()
    {
        return $this->quest->comments()->with('user.quester')->get();
    }

    public function save()
    {
        $validatedData = $this->validate([
            'body' => 'required|string|max:100',
        ]);

        $comment = new Comment();
        $comment->body = $validatedData['body'];
        $comment->quest_id = $this->quest->id;
        $comment->user_id = auth()->id();
        $comment->save();

        $this->reset('body');
    }
};
?>

<div>
    <h2>Comments ({{ $this->comments()->count() }})</h2>

    <div>
        @if ($this->comments()->isEmpty())
            <p>No comments posted yet.</p>
        @else
            @foreach ($this->comments() as $comment)
                <div wire:key="comment-{{ $comment->id }}">
                        @if ($comment->user->quester)
                            <a href="{{ route('questers.show', $comment->user->quester) }}">
                                {{ $comment->user->quester->username }}
                            </a>
                        @else
                            {{ $comment->user->name }}
                        @endif
                    <span>{{ $comment->created_at->diffForHumans() }}</span>
                    <p>{{ $comment->body }}</p>

                    @can('update', $comment)
                        <a href="{{ route('comments.edit', $comment) }}">Edit</a>
                    @endcan

                    @can('delete', $comment)
                        <form method="POST" action="{{ route('comments.destroy', $comment) }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    @endcan
                </div>
            @endforeach
        @endif
    </div>

    <form wire:submit="save">
        <label for="body">Add a comment</label>
        <textarea id="body" wire:model="body" rows="2"></textarea>
        @error('body') <p role="alert">{{ $message }}</p> @enderror
        <button type="submit">Post comment</button>
    </form>
</div>
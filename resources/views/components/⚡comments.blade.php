<?php

use App\Models\Comment;
use App\Models\Quest;
use Livewire\Component;
use App\Notifications\NewComment;

new class extends Component {
    public Quest $quest;

    public string $body = '';

    public function comments()
    {
        return $this->quest->comments()->with('user.quester')->get();
    }

    public function save()
    {
        abort_unless(auth()->user()?->quester, 403);

        $validatedData = $this->validate([
            'body' => 'required|string|max:100',
        ]);

        $comment = new Comment();
        $comment->body = $validatedData['body'];
        $comment->quest_id = $this->quest->id;
        $comment->user_id = auth()->id();
        $comment->save();
        $this->reset('body');
        $poster = $this->quest->poster;
        if ($poster->id !== auth()->id()) {
            $poster->notify(new NewComment($comment));
        }
    }
};
?>

<div>
    <h2 class="text-xl font-semibold mb-4">
        Comments ({{ $this->comments()->count() }})
    </h2>

    <div aria-live="polite" class="space-y-4 mb-6">
        @if ($this->comments()->isEmpty())
            <p class="text-white">No comments posted yet.</p>
        @else
            @foreach ($this->comments() as $comment)
                <div wire:key="comment-{{ $comment->id }}">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm">
                            @if ($comment->user->quester)
                                <a href="{{ route('questers.show', $comment->user->quester) }}"
                                    class="font-semibold hover:underline">
                                    {{ $comment->user->quester->username }}
                                </a>
                            @else
                                <span class="font-semibold">{{ $comment->user->name }}</span>
                            @endif
                            <span class="text-gray-600 dark:text-gray-400">· {{ $comment->created_at->diffForHumans() }}</span>
                        </p>

                        <div class="flex gap-2 justify-between text-sm">
                            @can('update', $comment)
                                <a href="{{ route('comments.edit', $comment) }}"
                                    class="text-indigo-700 dark:text-indigo-300 hover:underline"
                                    aria-label="Edit comment by {{ $comment->user->quester?->username ?? $comment->user->name }}">
                                    Edit
                                </a>
                            @endcan

                            @can('delete', $comment)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                    onsubmit="return confirm('Delete this comment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline"
                                        aria-label="Delete comment by {{ $comment->user->quester?->username ?? $comment->user->name }}">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>

                    <p class="mt-1">{{ $comment->body }}</p>
                </div>
            @endforeach
        @endif
    </div>

    <form wire:submit="save" class="space-y-2">
        <label for="body">Add a comment</label>
        <textarea id="body" wire:model="body" rows="3"
            class="w-full rounded text-gray-900 dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700"></textarea>
        @error('body')
        <p role="alert" class="error text-sm text-red-600">{{ $message }}</p> @enderror
        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">
            Post comment
        </button>
    </form>
</div>
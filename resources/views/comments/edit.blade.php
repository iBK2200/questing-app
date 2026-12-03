@extends ('layouts.app')

@section ('title', 'Edit Comment')

@section ('content')
    <h1>Edit Comment</h1>

    <form method="POST" action="{{ route('comments.update', $comment) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="body">Content</label>
            <textarea id="body" name="body" rows="4">{{ old('body', $comment->body) }}</textarea>
        </div>

        <button type="submit">Save changes</button>
    </form>

    <p><a href="{{ route('quests.show', $comment->quest) }}">Cancel</a></p>
@endsection
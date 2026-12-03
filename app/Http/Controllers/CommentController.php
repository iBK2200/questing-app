<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Quest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Quest $quest)
    {
        $validatedData = $request->validate([
            'body' => 'required|string|max:100',
        ]);

        $comment = new Comment();
        $comment->body = $validatedData['body'];
        $comment->quest_id = $quest->id;
        $comment->user_id = auth()->id();
        $comment->save();

        session()->flash('message', 'Comment added successfully!');
        return redirect()->route('quests.show', $quest);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Comment $comment)
    {
        if (!(Gate::allows('update', $comment))) {
            session()->flash('message', 'You are not authorized to edit this comment.');
            return redirect()->back();
        }
        return view('comments.edit', compact('comment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        if (!Gate::allows('update', $comment)) {
            session()->flash('message', 'You are not authorized to edit this comment.');
            return redirect()->route('quests.show', $comment->quest_id);
        }

        $validatedData = $request->validate([
            'body' => 'required|string|max:100',
        ]);

        $comment->body = $validatedData['body'];
        $comment->save();

        session()->flash('message', 'Comment updated successfully!');
        return redirect()->route('quests.show', $comment->quest_id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        if (!(Gate::allows('delete', $comment))) {
            session()->flash('message', 'You are not authorized to delete this comment.');
            return redirect()->route('quests.show', $comment->quest_id);
        }
        $comment->delete();
        session()->flash('message', 'Comment deleted successfully!');
        return redirect()->route('quests.show', $comment->quest_id);
    }
}

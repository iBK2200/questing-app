<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use App\Models\Quest;
use App\EnemyService;


class QuestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $quests = Quest::with('poster.quester')
            ->withCount('comments')
            ->latest('id')
            ->paginate(10);

        return view('quests.index', ['quests' => $quests]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('quests.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'difficulty' => 'required|numeric|min:1|max:10',
            'exp_reward' => 'required|numeric|min:1|max:1000',
            'image' => 'nullable|image',
        ]);

        $quest = new Quest();
        $quest->title = $validatedData['title'];
        $quest->description = $validatedData['description'];
        $quest->difficulty = $validatedData['difficulty'];
        $quest->exp_reward = $validatedData['exp_reward'];
        $quest->user_id = auth()->user()->id;

        if ($request->hasFile('image')) {
            $quest->image_path = $request->image('image')->cover(400, 400)->storeAs(path: 'quests', name: 'image.jpg', disk: 'public');
        }
        $quest->save();

        session()->flash('message', 'Quest created successfully!');
        return redirect()->route('quests.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Quest $quest)
    {
        $EnemyService = app()->make("EnemyService");
        return view('quests.show', ['quest' => $quest, 'enemy' => $EnemyService ->getEnemy($quest->difficulty)]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Quest $quest)
    {
        if (!Gate::allows('update', $quest)) {
            session()->flash('message', 'You are not allowed to edit this quest.');
            return redirect()->route('quests.index');
        }

        return view('quests.edit', ['quest' => $quest]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Quest $quest)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'difficulty' => 'required|numeric|min:1|max:10',
            'exp_reward' => 'required|numeric|min:1|max:1000',
        ]);

        $quest->title = $validatedData['title'];
        $quest->description = $validatedData['description'];
        $quest->difficulty = $validatedData['difficulty'];
        $quest->exp_reward = $validatedData['exp_reward'];
        $quest->save();

        session()->flash('message', 'Quest updated successfully!');
        return redirect()->route('quests.show', $quest);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Quest $quest): RedirectResponse
    {
        if (!Gate::allows('delete', $quest)) {
            session()->flash('message', 'You are not authorized to delete this quest.');
            return redirect()->route('quests.index');
        }

        $quest->delete();

        session()->flash('message', 'Quest deleted successfully!');
        return redirect()->route('quests.index');
    }

    public function questers(Quest $quest)
    {
        $quest->load('questers.guild', 'questers.profile');

        return view('quests.questers', compact('quest'));
    }
}

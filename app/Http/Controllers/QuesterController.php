<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quester;
use App\Models\Guild;
use App\Models\Profile;

class QuesterController extends Controller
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
        if (auth()->user()->quester) {
            return redirect()->route('questers.show', auth()->user()->quester);
        }
        $guilds = Guild::orderBy('name')->get();
        return view('questers.create', compact('guilds'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (auth()->user()->quester) {
            return redirect()->route('questers.show', auth()->user()->quester);
        }
        $validated = $request->validate([
            'username' => 'required|string|max:50|unique:questers,username',
            'age' => 'required|integer|min:18',
            'guild_id' => 'required|exists:guilds,id',
        ]);

        $quester = new Quester();
        $quester->username = $validated['username'];
        $quester->age = $validated['age'];
        $quester->guild_id = $validated['guild_id'];
        $quester->user_id = auth()->id();
        $quester->save();

        $profile = new Profile();
        $profile->level = 1;
        $profile->exp_points = 0;
        $profile->quester_id = $quester->id;
        $profile->save();

        return redirect()->route('quests.index')->with('message', 'Welcome, ' . $quester->username . '. Find your first quest.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Quester $quester)
    {
        $quester->load([
            'profile',
            'guild',
            'quests',
            'user.postedQuests',
            'user.comments',
        ]);
        return view('questers.show', compact('quester'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

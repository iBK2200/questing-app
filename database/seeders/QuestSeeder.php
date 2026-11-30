<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quest;
use App\Models\Quester;
use App\Models\User;

class QuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questers = Quester::all();
        $users = User::all();
        $me = User::where('email', 'test@example.com')->first();

        $q = new Quest();
        $q->title = 'Missing Dog!';
        $q->description = 'My little pupper has gone missing, please find him!!';
        $q->difficulty = 1;
        $q->exp_reward = 500;
        $q->user_id = $me->id;
        $q->save();
        $q->questers()->attach($me->quester->id);

        Quest::factory()
            ->count(50)
            ->recycle($users)
            ->create()
            ->each(function ($quest) use ($questers) {
                $quest->questers()->attach($questers->random(rand(1, 5)));
            });
    }
}
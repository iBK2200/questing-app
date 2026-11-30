<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Quest;
use App\Models\Quester;

class QuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questers = Quester::all();
        $q = new Quest();
        $q->title = 'Missing Dog!';
        $q->description = 'My little pupper has gone missing, please find him!!';
        $q->difficulty = 1;
        $q->exp_reward = 500;
        $q->save();
        $q->questers()->attach(1);

        Quest::factory()->count(50)->create()->each(function ($quest) use ($questers) {
            $quest->questers()->attach($questers->random(rand(1, 5)));
        });
    }
}

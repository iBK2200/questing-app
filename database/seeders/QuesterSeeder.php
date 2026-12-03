<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quester;
use App\Models\Profile;
use App\Models\User;

class QuesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
        'name' => 'iBK',
        'email' => 'test@example.com',
        'role' => 'admin',
        ]);
        
        $q = new Quester();
        $q->username = 'iBK2200';
        $q->age = 24;
        $q->guild_id = 1;
        $q->user_id = $user->id;
        $q->save();

        $p = new Profile();
        $p->exp_points = 99999;
        $p->level = 100;
        $p->quester_id = $q->id;
        $p->save();

        Quester::factory()
            ->count(10)
            ->has(Profile::factory())
            ->create();
    }
}

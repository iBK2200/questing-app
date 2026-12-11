<?php

namespace App;

use Illuminate\Support\Facades\Http;

class EnemyService
{
    private $url;

    public function __construct(string $url)
    {
        $this->url = $url;
    }

    public function getEnemy($difficulty)
    {
        $enemy = Http::get("{$this->url}/monsters", ['challenge_rating' => $difficulty])['results'][0];
        return $enemy['name'];
    }
}
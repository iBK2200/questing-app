<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quester extends Model
{
    use HasFactory;

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function guild()
    {
        return $this->belongsTo(Guild::class);
    }

    public function quests()
    {
        return $this->belongsToMany(Quest::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

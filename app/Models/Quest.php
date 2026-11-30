<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quest extends Model
{
    use HasFactory;

    public function questers()
    {
        return $this->belongsToMany(Quester::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function poster()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

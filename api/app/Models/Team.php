<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['name', 'team_admin'];

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function team_admin()
    {
        return $this->belongsTo(User::class, 'team_admin');
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}

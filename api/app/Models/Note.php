<?php

namespace App\Models;


use App\Policies\NotePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;
use Veelasky\LaravelHashId\Eloquent\HashableId;


class Note extends Model
{
    use SoftDeletes, HasFactory, HashableId, Searchable;

    protected $fillable = ['title', 'content','user_id','team_id'];

    public static function policy()
    {
        return NotePolicy::class;
    }

    public function resolveRouteBinding($value, $field = null)
    {
        // $id = $this->hashToId($value);
        // if (!$id) {return null;}
        // return $this->where('id', $id)->first() ?? abort(404);

        $id = $this->hashToId($value);
        $teamId = getPermissionsTeamId();

        if (! $id) {abort(404);}

        return $this->where('id', $id)
            ->where('team_id', $teamId)
            ->firstOrFail();
    }
    public static function findByHashOrFail($hash)
    {
        $id = (new static)->hashToId($hash);
        if (!$id) {
            abort(404);
        }
        return static::where('id', $id)
            ->where('team_id', getPermissionsTeamId())
            ->firstOrFail();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function toSearchableArray()
    {
        return [
            'title' => $this->title,
            'content' => $this->content,
        ];
    }

}

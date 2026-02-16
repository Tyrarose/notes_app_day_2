<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Veelasky\LaravelHashId\Eloquent\HashableId;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, HashableId, HasRoles, Notifiable;

    protected $appends = ['hash'];

    // const ROLE_USER = 'user';
    // const ROLE_ADMIN = 'admin';
    // const ROLE_EDITOR = 'editor';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'id',
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function getHashAttribute()
    {
        return $this->idToHash($this->id);
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $id = $this->hashToId($value);

        if (! $id) {
            return null;
        }

        return $this->where('id', $id)->first();
    }

    // public function isAdmin(): bool
    // {
    //     return $this->role === self::ROLE_ADMIN;
    // }

    // public function isEditor(): bool
    // {
    //     return $this->role === self::ROLE_EDITOR;
    // }

    public function teams()
    {
        return $this->belongsToMany(Team::class);
    }

    public function switchToTeam($team)
    {
        setPermissionsTeamId($team->id);
    }
}

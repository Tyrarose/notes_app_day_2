## Steps
laravel new api
php artisan key:generate
edit env postgress configs
php artisan make:migration create_notes_table
edit migration file
php artisan migrate
check tableplus
php artisan make: model Note
app/models
php artisan make:controller Api/NoteController --api
open Http/Api/NoteController.php
edit routes/api
test postman

php artisan make:request StoreNoteRequest
php artisan make:resource NoteResource
php artisan make:factory NoteFactory --model=Note
php artisan make:seeder NoteSeeder
php artisan db:seed

composer require laravel/tinker
php artisan tinker
Note::factory()->count(10)->create();

<!-- to clean the db -->
php artisan migrate:fresh

<!-- day 2 -->
composer require veelasky/laravel-hashid
use HashableId;
modify env the HASHID_SALT
php artisan vendor:publish --provider="Veelasky\LaravelHashId\HashIdServiceProvider"
php artisan config:clear

php artisan tinker
App\Models\Note::first()->hash_id; // idk it gets the first untouched
echo $note->getHashId();
or
App\Models\Note::find(3)->hash;
or
use App\Models\Note;
Note::find(3)->hash;

php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan make:controller Api/AuthController --model=User
php artisan tinker --execute="App\Models\User::factory()->create(['name' => 'Rose Marie', 'email' => 'rosemarie@example.com', 'password' => bcrypt('password')])"


        basic auth is you log in every time
        token/cookie you can just enter because the credentials is already valid
        if you login so many times, every single request exposes your indentity

        Tokens (Bearer): You have to store the token in the browser's "Local Storage." Hackers can read Local Storage. If a bad script (XSS) gets on your site, it can steal your token easily.
        Cookies: You set them to HttpOnly. This means JavaScript cannot read the cookie. Only the browser can "see" it to send it to the server. This makes it a "locked box" that hackers can't peek into.


php artisan make:policy NotePolicy --model=Note
App\Models\Note::find(10)->hash;
App\Models\Note::idToHash(10);

php artisan make:migration add_user_id_to_notes_table --table=notes

php artisan tinker
App\Models\User::factory()->count(6)->create();
App\Models\User::all()->each(function ($user) {
    App\Models\Note::factory()->count(2)->create([
        'user_id' => $user->id
    ]);
});

php artisan make:migration add_role_to_users_table
php artisan migrate
php artisan make:middleware CheckAdmin

composer require spatie/laravel-permission
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

php artisan make:migration remove_role_from_users_table
php artisan make:model Team -m
php artisan make:migration create_team_user_table


$adminRole = Spatie\Permission\Models\Role::create(['name' => 'admin']);
$editorRole = Spatie\Permission\Models\Role::create(['name' => 'editor']);
$viewerRole = Spatie\Permission\Models\Role::create(['name' => 'viewer']);

$blueTeam = App\Models\Team::create(['name' => 'Blue Team', 'owner_id' => 1]);
$redTeam = App\Models\Team::create(['name' => 'Red Team', 'owner_id' => 4]);

$blueTeam = App\Models\Team::where('name', 'Blue Team')->first();
$blueTeam->users()->attach([1, 2, 3]);
$redTeam = App\Models\Team::where('name', 'Red Team')->first();
$redTeam->users()->attach([4, 5, 6]);

// --- SETUP RED TEAM ROLES ---
$blueTeam = App\Models\Team::where('name', 'Blue Team')->first();
setPermissionsTeamId($blueTeam->id); 
App\Models\User::find(1)->assignRole('admin');
App\Models\User::find(2)->assignRole('editor');
App\Models\User::find(3)->assignRole('viewer');

$redTeam = App\Models\Team::where('name', 'Red Team')->first();
setPermissionsTeamId($redTeam->id); 
App\Models\User::find(4)->assignRole('admin');
App\Models\User::find(5)->assignRole('editor');
App\Models\User::find(6)->assignRole('viewer');

php artisan make:migration add_team_id_to_notes_table
php artisan make:factory TeamFactory


App\Models\Team::with('owner', 'users')->get()->map(function($team) {
    return [
        'team_id' => $team->id,
        'team_name' => $team->name,
        'owner' => $team->owner->email,
        'members' => $team->users->map(function($user) use ($team) {
            // Set team context for THIS user
            setPermissionsTeamId($team->id);
            return [
                'email' => $user->email,
                'roles' => $user->getRoleNames()->toArray()
            ];
        })
    ];
});


get all team info:
App\Models\Team::with('owner', 'users.roles')->get()->map(function($team) {
    setPermissionsTeamId($team->id);
    return [
        'team_id' => $team->id,
        'team_name' => $team->name,
        'owner' => $team->owner->email,
        'members' => $team->users->map(fn($u) => [
            'email' => $u->email,
            'roles' => $u->getRoleNames()->toArray()
        ])
    ];
});


composer require laravel/scout
php artisan vendor:publish --provider="Laravel\Scout\ScoutServiceProvider"

npm install axios pinia vue-router
composer exec pint

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $editorRole = Role::firstOrCreate(['name'  => 'editor']);
        $viewerRole = Role::firstOrCreate(['name' => 'viewer']);

        Permission::create(['name' => 'view notes']);
        Permission::create(['name' => 'create notes']);
        Permission::create(['name' => 'edit notes']);
        Permission::create(['name' => 'delete notes']);

        $adminRole->givePermissionTo(['view notes', 'create notes', 'edit notes', 'delete notes']);
        $editorRole->givePermissionTo(['view notes', 'create notes', 'edit notes']);
        $viewerRole->givePermissionTo(['view notes']);
    }
}

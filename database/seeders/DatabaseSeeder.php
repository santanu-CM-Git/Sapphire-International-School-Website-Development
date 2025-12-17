<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\School;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Roles
        $superAdminRole = Role::create(['name' => 'super_admin']);
        $schoolAdminRole = Role::create(['name' => 'school_admin']);
        $editorRole = Role::create(['name' => 'editor']);

        // Create Permissions
        $permissions = ['manage_schools', 'manage_pages', 'edit_pages', 'view_pages'];
        foreach ($permissions as $perm) {
            Permission::create(['name' => $perm]);
        }

        // Assign Permissions to Roles
        $superAdminRole->givePermissionTo(Permission::all());
        $schoolAdminRole->givePermissionTo(['manage_pages', 'edit_pages', 'view_pages']);
        $editorRole->givePermissionTo(['edit_pages', 'view_pages']);

        // Create a School
        $schoolA = School::create([
            'name' => 'School A',
            'slug' => 'school-a',
        ]);

        // Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'super@system.com',
            'password' => bcrypt('123456'),
        ]);
        $superAdmin->assignRole('super_admin');

        // School Admin
        $schoolAdmin = User::create([
            'name' => 'School Admin',
            'email' => 'admin@schoola.com',
            'password' => bcrypt('123456'),
            'school_id' => $schoolA->id,
        ]);
        $schoolAdmin->assignRole('school_admin');

        // Editor (Team Member)
        $editor = User::create([
            'name' => 'Editor User',
            'email' => 'editor@schoola.com',
            'password' => bcrypt('123456'),
            'school_id' => $schoolA->id,
        ]);
        $editor->assignRole('editor');
    }
}

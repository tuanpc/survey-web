<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create base roles if they do not exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $teacherRole = Role::firstOrCreate(['name' => 'teacher']);
        $participantRole = Role::firstOrCreate(['name' => 'participant']);

        // Assign first user as admin (adjust as needed)
        $firstUser = User::orderBy('id')->first();

        if ($firstUser && ! $firstUser->hasRole($adminRole)) {
            $firstUser->syncRoles([$adminRole]);
        }

        // Assign all other existing users as teacher if they have no role
        User::where('id', '!=', optional($firstUser)->id)
            ->get()
            ->each(function (User $user) use ($teacherRole) {
                if (! $user->roles()->exists()) {
                    $user->assignRole($teacherRole);
                }
            });
    }
}
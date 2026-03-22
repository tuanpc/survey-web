<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:assign-role {user} {role}', function (string $user, string $role) {
    /** @var \App\Models\User|null $model */
    $model = User::query()
        ->where('id', $user)
        ->orWhere('email', $user)
        ->first();

    if (! $model) {
        $this->error('User not found. Use user id or email.');

        return self::FAILURE;
    }

    $model->syncRoles([$role]);

    $this->info("Assigned role [{$role}] to user [{$model->email}] (ID: {$model->id}).");

    return self::SUCCESS;
})->purpose('Assign a Spatie role to a user by id or email');


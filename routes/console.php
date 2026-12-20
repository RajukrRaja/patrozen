<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Interactive only: no password in shell arguments or committed configuration.
Artisan::command('patrozen:admin-create', function () {
    if (!$this->input->isInteractive()) {
        $this->error('Run this command in an interactive terminal.');
        return 1;
    }
    $name = $this->ask('Administrator name');
    $email = $this->ask('Administrator email');
    $password = $this->secret('Password (at least 14 characters)', false);
    $confirmation = $this->secret('Confirm password', false);
    $validator = \Illuminate\Support\Facades\Validator::make([
        'name' => $name, 'email' => $email,
        'password' => $password, 'password_confirmation' => $confirmation,
    ], [
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:150', 'unique:users,email'],
        'password' => ['required', 'string', 'min:14', 'max:72', 'confirmed'],
    ]);
    if ($validator->fails()) {
        foreach ($validator->errors()->all() as $message) {
            $this->error($message);
        }
        return 1;
    }
    if (!$this->confirm('Create this new active administrator? This grants access to the admin dashboard.', false)) {
        $this->warn('Cancelled. No account was created.');
        return 1;
    }
    \App\Models\User::create([
        'name' => $name,
        'email' => $email,
        'password' => \Illuminate\Support\Facades\Hash::make($password),
        'role' => 'admin',
        'status' => 'active',
    ]);
    $this->info('Administrator created. Sign in at /admin/login.');
    return 0;
})->purpose('Create a new administrator interactively without exposing the password');

Artisan::command('analytics:prune', function () {
    $deleted = app(\App\Services\Analytics\AnalyticsRetention::class)->prune();
    $this->info("Removed {$deleted} expired analytics sessions.");
})->purpose('Remove expired visitor analytics');

\Illuminate\Support\Facades\Schedule::command('analytics:prune')->dailyAt('03:15')->withoutOverlapping();

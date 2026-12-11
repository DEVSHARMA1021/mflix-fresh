<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('admin:role {email : The email address of the user} {--revoke : Remove administrator access instead of granting it}')]
#[Description('Grant or revoke administrator access for a user')]
class SetAdminRole extends Command
{
    public function handle(): int
    {
        $user = User::query()->where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user was found with that email address.');

            return self::FAILURE;
        }

        $shouldBeAdmin = ! $this->option('revoke');

        if ($user->is_admin === $shouldBeAdmin) {
            $this->info($shouldBeAdmin
                ? "{$user->email} is already an administrator."
                : "{$user->email} is already a regular user.");

            return self::SUCCESS;
        }

        if (! $shouldBeAdmin && ! User::query()
            ->where('is_admin', true)
            ->where('id', '!=', $user->id)
            ->exists()) {
            $this->error('You cannot revoke the only administrator account.');

            return self::FAILURE;
        }

        $user->is_admin = $shouldBeAdmin;
        $user->save();

        $this->info($shouldBeAdmin
            ? "{$user->email} is now an administrator."
            : "Administrator access was removed from {$user->email}.");

        return self::SUCCESS;
    }
}

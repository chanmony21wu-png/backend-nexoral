<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class MakeAdmin extends Command
{
    protected $signature = 'admin:make {--email= : Admin email (or set ADMIN_EMAIL)} {--password= : Admin password (or set ADMIN_PASSWORD)}';

    protected $description = 'Create the admin account, or change its password if the email already exists';

    public function handle(): int
    {
        $email = $this->option('email') ?: getenv('ADMIN_EMAIL');
        $password = $this->option('password') ?: getenv('ADMIN_PASSWORD');

        // Postgres compares e-mails letter by letter, so always save and look up in lower case
        $email = strtolower(trim((string) $email));
        $password = trim((string) $password);

        if ($email === '' || $password === '') {
            $this->warn('No ADMIN_EMAIL / ADMIN_PASSWORD given. Skipping.');

            return self::SUCCESS;
        }

        if (strlen($password) < 10) {
            $this->error('The password must have at least 10 characters.');

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => 'Admin', 'password' => Hash::make($password)]
        );

        $this->info("Admin ready: {$user->email}");

        return self::SUCCESS;
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // A test admin ONLY on your own computer. Online, use the admin:make command instead.
        if (app()->environment('local')) {
            User::firstOrCreate(
                ['email' => 'admin@nexora.test'],
                ['name' => 'Admin', 'password' => Hash::make('admin12345')]
            );
        }

        $this->call(ProductSeeder::class);
    }
}
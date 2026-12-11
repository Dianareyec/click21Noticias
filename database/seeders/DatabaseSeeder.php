<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(NewsroomSeeder::class);

        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            return;
        }

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@click21.local')],
            [
                'name' => env('ADMIN_NAME', 'Administración Click 21'),
                'password' => Hash::make($password),
                'role' => 'admin',
            ],
        );
    }
}

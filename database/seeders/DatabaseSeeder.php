<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin252'],
            [
                'name' => 'Naupal Tistiawan',
                'email' => 'admin252@unpam.ac.id',
                'password' => Hash::make('Admin12345'),
            ]
        );

        $this->call([
            PerabotSeeder::class,
        ]);
    }
}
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
            ['email' => 'azkasr836@gmail.com'],
            [
                'name' => 'Azka Syahmi Ramadhan',
                'password' => Hash::make('PASSWORD123'),
            ]
        );

        $this->call([
            TpuSeeder::class,
        ]);
    }
}
<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'nayja',
            'email' =>'nayja@gmail.com',
            'nik' => '1234567890123456',
            'alamat' => 'Jl. Merpati No. 10, Jakarta',
            'telepon' => '081234567890',
            'password' => Hash::make('1234'),
            'role' => 'user'
        ]);
    }
}

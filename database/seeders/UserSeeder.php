<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::create([
            'name' => 'Adminnistrator',
            'email' => 'admin10@gmail.com',
            'role' => 'admin',
            'password' => Hash::make('admin') //bcrypt() cara enkripsi selain hash
        ]);
    }
}

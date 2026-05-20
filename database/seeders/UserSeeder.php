<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin'),
            'isAdmin' => true,
        ]);

        $users = ['Juan Perez', 'Maria Garcia', 'Luis Torres', 'Ana Lopez'];
        
        foreach ($users as $name) {
            User::create([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)) . '@test.com',
                'password' => Hash::make('user'),
                'isAdmin' => false,
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        // Crear al menos 2 usuarios con Hash
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrador',
                'email' => 'admin@taller.com',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['username' => 'user'],
            [
                'name' => 'Usuario Normal',
                'email' => 'user@taller.com',
                'password' => Hash::make('user123'),
            ]
        );

        // Tercer usuario opcional
        User::updateOrCreate(
            ['username' => 'maria'],
            [
                'name' => 'María Gómez',
                'email' => 'maria@taller.com',
                'password' => Hash::make('maria123'),
            ]
        );
    }
}
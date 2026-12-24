<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Eigenaar',
                'email' => 'owner@hungerfood.test',
                'role' => 'owner',
            ],
            [
                'name' => 'Keuken',
                'email' => 'kitchen@hungerfood.test',
                'role' => 'kitchen',
            ],
            [
                'name' => 'Bezorger',
                'email' => 'delivery@hungerfood.test',
                'role' => 'delivery',
            ],
            [
                'name' => 'Sara',
                'email' => 'sara@hungerfood.test',
                'role' => 'customer',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
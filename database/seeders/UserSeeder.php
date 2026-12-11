<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Sistem',
                'email' => 'admin@gmail.com',
                'previous_email' => 'admin@example.com',
                'role' => 'admin',
                'password' => 'admin123',
            ],
            [
                'name' => 'Pimpinan',
                'email' => 'pimpinan@gmail.com',
                'previous_email' => 'pimpinan@example.com',
                'role' => 'pimpinan',
                'password' => 'pimpinan123',
            ],
            [
                'name' => 'Staff',
                'email' => 'staff@gmail.com',
                'previous_email' => 'staff@example.com',
                'role' => 'staff',
                'password' => 'staff123',
            ],
        ];

        foreach ($users as $user) {
            $account = User::firstOrNew(['email' => $user['email']]);

            if (! $account->exists) {
                $account = User::firstOrNew(['email' => $user['previous_email']]);
            }

            $account->fill([
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role'],
                'password' => $user['password'],
            ])->save();
        }
    }
}

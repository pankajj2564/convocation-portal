<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accountantRole = Role::firstOrCreate(['name' => 'Accounts']);

        $accountant = User::firstOrCreate(
            ['email' => 'yogita.j3898@cgcuniversity.in'],
            [
                'name' => 'Yogita Bhatia',
                'password' => Hash::make('password123'),
            ]
        );

        if (!$accountant->hasRole($accountantRole)) {
            $accountant->assignRole($accountantRole);
        }
    }
}
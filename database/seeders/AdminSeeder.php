<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Qpay Administrator',
            'email' => 'admin@qpay.com',
            'password' => Hash::make('admin12345'),
            'is_admin' => true,
        ]);
    }
}

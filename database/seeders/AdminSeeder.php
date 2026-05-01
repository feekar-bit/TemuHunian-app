<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
        'name' => 'Admin TemuHunian',
        'email' => 'admin@temuhunian.com',
        'password' => Hash::make('THadmin@123!')
        ]);
    }
}

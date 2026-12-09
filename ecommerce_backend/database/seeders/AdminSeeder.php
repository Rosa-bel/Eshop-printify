<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run(): void
{
    $admin = User::firstOrNew(['email' => env('ADMIN_EMAIL')]);
    $admin->name = 'Admin';
    $admin->password = Hash::make(env('ADMIN_PASSWORD'));
    $admin->is_admin = true;
    $admin->save();
}
}

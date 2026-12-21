<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$email || !$password) {
            throw new RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before running AdminSeeder.');
        }

        $admin = User::where('role', 'admin')->orderBy('id')->first() ?? new User();
        $admin->fill([
            'name' => env('ADMIN_NAME', 'مدير النظام'),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin',
        ])->save();
    }
}
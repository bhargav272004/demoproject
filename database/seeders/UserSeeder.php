<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run()
    {
        // find super-admin role id (created by RoleSeeder)
        $role = Role::where('slug', 'super-admin')->first();

        if (!$role) {
            $this->command->info("Super Admin role not found. Please run RoleSeeder first.");
            return;
        }

        $email = 'superadmin@example.com';

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Super Admin',
                'user_name' => 'superadmin',
                'mobile_number' => '9999999999',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('Password123!'), // change after install
                'role_id' => $role->id,
                'is_active' => true,
                'remember_token' => Str::random(10),
            ]
        );

        $this->command->info("Super Admin created: {$email} / Password123!");
    }
}

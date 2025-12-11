<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'is_active' => true],
            ['name' => 'Admin', 'slug' => 'admin', 'is_active' => true],
            ['name' => 'User', 'slug' => 'user', 'is_active' => true],
        ];

        foreach ($roles as $r) {
            Role::updateOrCreate(
                ['slug' => $r['slug']],
                $r
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // order matters
        $this->call([
            RoleSeeder::class,
            ModuleSeeder::class,
            ActionSeeder::class,
            PermissionSeeder::class,
            UserSeeder::class,
        ]);
    }
}

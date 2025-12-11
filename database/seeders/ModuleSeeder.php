<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        $modules = [
            ['name' => 'Users', 'slug' => 'users'],
            ['name' => 'Roles', 'slug' => 'roles'],
            ['name' => 'Modules', 'slug' => 'modules'],
            ['name' => 'Actions', 'slug' => 'actions'],
            ['name' => 'Permissions', 'slug' => 'permissions'],
        ];

        foreach ($modules as $m) {
            Module::updateOrCreate(['slug' => $m['slug']], $m);
        }
    }
}

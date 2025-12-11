<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Action;

class ActionSeeder extends Seeder
{
    public function run()
    {
        $actions = [
            ['name' => 'Create', 'slug' => 'create'],
            ['name' => 'Read',   'slug' => 'read'],
            ['name' => 'Update', 'slug' => 'update'],
            ['name' => 'Delete', 'slug' => 'delete'],
            ['name' => 'Export', 'slug' => 'export'],
        ];

        foreach ($actions as $a) {
            Action::updateOrCreate(['slug' => $a['slug']], $a);
        }
    }
}

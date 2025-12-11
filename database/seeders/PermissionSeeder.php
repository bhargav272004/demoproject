<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use App\Models\Action;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $modules = Module::all();
        $actions = Action::all();

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                Permission::updateOrCreate(
                    ['module_id' => $module->id, 'action_id' => $action->id],
                    ['module_id' => $module->id, 'action_id' => $action->id]
                );
            }
        }
    }
}

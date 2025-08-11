<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $perms = [
            'projects.view:any','projects.view:own','projects.create','projects.update:any','projects.delete:any',
            'tasks.view:any','tasks.view:own','tasks.create:any','tasks.create:own','tasks.assign:any','tasks.update:any','tasks.update:own','tasks.complete:own',
            'team.manage','exports.run'
        ];
        foreach ($perms as $p) Permission::firstOrCreate(['name'=>$p]);

        $adminRoles = ['Manager','Senior Front End','Senior Back End','Senior Mobile App'];
        foreach ($adminRoles as $r) {
            $role = Role::firstOrCreate(['name'=>$r]);
            $role->syncPermissions(Permission::all());
        }

        $contribRoles = ['Front End Developer','Back End Developer','UI/UX','Mobile App Developer','SEO'];
        $own = Permission::whereIn('name', [
            'projects.view:own','tasks.view:own','tasks.create:own','tasks.update:own','tasks.complete:own','exports.run'
        ])->get();
        foreach ($contribRoles as $r) {
            $role = Role::firstOrCreate(['name'=>$r]);
            $role->syncPermissions($own);
        }
    }
}

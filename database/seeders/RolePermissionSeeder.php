<?php
namespace Database\Seeders;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'dashboard.view','users.view','users.create','users.update','users.delete',
            'roles.view','roles.manage','products.view','products.create','products.update','products.delete',
            'categories.manage','brands.manage','orders.view','orders.update','orders.cancel',
            'payments.view','payments.refund','inventory.view','inventory.manage','coupons.manage',
            'returns.manage','reviews.manage','notifications.view','settings.manage','reports.view','content.manage',
        ];
        foreach ($map as $name) Permission::firstOrCreate(['name'=>$name], ['description'=>ucwords(str_replace('.',' ',$name))]);
        $admin=Role::firstOrCreate(['name'=>'admin'],['description'=>'Full store administration','is_active'=>true]);
        $manager=Role::firstOrCreate(['name'=>'manager'],['description'=>'Store operations','is_active'=>true]);
        $customer=Role::firstOrCreate(['name'=>'customer'],['description'=>'Store customer','is_active'=>true]);
        $admin->permissions()->sync(Permission::pluck('id'));
        $manager->permissions()->sync(Permission::whereIn('name',[
            'dashboard.view','users.view','products.view','products.create','products.update','categories.manage','brands.manage',
            'orders.view','orders.update','inventory.view','inventory.manage','coupons.manage','returns.manage','reviews.manage',
            'notifications.view','reports.view','content.manage'
        ])->pluck('id'));
        $customer->permissions()->sync([]);
    }
}

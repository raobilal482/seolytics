<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class UserRolePermissionSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    app()[PermissionRegistrar::class]->forgetCachedPermissions();

    $secure_permission_arr = [
      'view-permission',
      'create-permission',
      'update-permission',
      'delete-permission',
    ];

    $permissions_arr = [
      'view-role',
      'create-role',
      'update-role',
      'delete-role',
      'view-user',
      'create-user',
      'update-user',
      'delete-user',
      'manage-settings',
      'delete-order',
      'delete-dispute',
      'delete-ticket',
      'view-category',
      'create-category',
      'update-category',
      'delete-category',
      'view-language',
      'create-language',
      'update-language',
      'delete-language',
    ];

    $sales_manager_permissions_arr = [
      'view-seller',
      'view-buyer',
      'view-order',
      'view-dispute',
    ];

    $support_manager_permissions_arr = [
      'view-ticket',
      'update-ticket',
      'create-ticket',
      'add-comment',
      'update-comment',
      'delete-comment',

    ];

    $seller_permissions_arr = [
      'view-seller-dashboard',
      'create-site',
      'view-site',
      'update-site',
      'delete-site',
      'view-chat',
      'create-ticket',
      'view-ticket',
      'update-ticket',
      'setup-receiveing-accounts',
      'view-order',
      'update-order',
      'view-dispute',
      'update-dispute',
      'create-dispute',
      'create-fund',
      'view-fund',
      'create-account-config',
      'view-account-config',
      'update-account-config',
      'delete-account-config',
      'add-comment',
      'update-comment',
      'delete-comment',
      'view-withdrawal',
      'create-withdrawal',
      'update-withdrawal',
      'delete-withdrawal',
    ];

    $buyer_permissions_arr = [
      'view-buyer-dashboard',
      'create-order',
      'update-order',
      'view-order',
      'view-dispute',
      'update-dispute',
      'create-dispute',
      'create-fund',
      'view-fund',
      'view-ticket',
      'create-ticket',
      'update-ticket',
      'view-site',
      'view-seller',
      'view-buyer',
      'buy-site',
      'view-chat',
      'start-chat',
      'create-review',
      'view-review',
      'update-review',
      'add-comment',
      'update-comment',
      'delete-comment',
    ];

    $dev_admin_permissions = array_unique(array_merge($permissions_arr, $secure_permission_arr, $sales_manager_permissions_arr, $support_manager_permissions_arr, $seller_permissions_arr, $buyer_permissions_arr));

    $admin_permission_arr = array_unique(array_merge($permissions_arr, $sales_manager_permissions_arr, $support_manager_permissions_arr, $seller_permissions_arr, $buyer_permissions_arr));

    foreach ($dev_admin_permissions as $permission_name) {
      Permission::create(['name' => $permission_name]);
    }

    $role = Role::create(['name' => User::DEV_ADMIN]);
    $role_admin = Role::create(['name' => User::ADMIN]);
    $role_sales_manager = Role::create(['name' => User::SALES_MANAGER]);
    $role_support_manager = Role::create(['name' => User::SUPPORT_MANAGER]);
    $role_seller = Role::create(['name' => User::SELLER]);
    $role_buyer = Role::create(['name' => User::BUYER]);

    foreach ($admin_permission_arr as $permission_name) {
      if ($permission_name) {
        $role_admin->givePermissionTo($permission_name);
      }
    }

    foreach ($sales_manager_permissions_arr as $permission_name) {
      if ($permission_name) {
        $role_sales_manager->givePermissionTo($permission_name);
      }
    }

    foreach ($support_manager_permissions_arr as $permission_name) {
      if ($permission_name) {
        $role_support_manager->givePermissionTo($permission_name);
      }
    }

    foreach ($buyer_permissions_arr as $permission_name) {
      if ($permission_name) {
        $role_buyer->givePermissionTo($permission_name);
      }
    }
    foreach ($seller_permissions_arr as $permission_name) {
      if ($permission_name) {
        $role_seller->givePermissionTo($permission_name);
      }
    }

    $user = \App\Models\User::factory()->create([
      'first_name' => 'Dev',
      'last_name' => 'Admin',
      'email' => 'devadmin@app.seolytics.org',
      'current_role' => $role->name,
      'password' => bcrypt('sSjhsBJkVb'),
    ]);
    $user->assignRole($role);

    $user = \App\Models\User::factory()->create([
      'first_name' => 'System',
      'last_name' => 'Admin',
      'email' => 'admin@app.soelytics.org',
      'current_role' => $role_admin->name,
      'password' => bcrypt('sSjhsBJkVb'),
    ]);
    $user->assignRole($role_admin);

    $user = \App\Models\User::factory()->create([
      'first_name' => 'Sales',
      'last_name' => 'Manager',
      'email' => 'sales@app.soelytics.org',
      'current_role' => $role_sales_manager->name,
      'password' => bcrypt('nWnFj00rNA'),
    ]);
    $user->assignRole($role_sales_manager);

    $user = \App\Models\User::factory()->create([
      'first_name' => 'Support',
      'last_name' => 'Manager',
      'email' => 'support@app.soelytics.org',
      'current_role' => $role_support_manager->name,
      'password' => bcrypt('R5ZBVut3tN'),
    ]);
    $user->assignRole($role_support_manager);

    $user = \App\Models\User::factory()->create([
      'first_name' => 'Test',
      'last_name' => 'Seller',
      'email' => 'testseller@app.soelytics.org',
      'current_role' => $role_seller->name,
      'password' => bcrypt('SC1W8QCjIp'),
    ]);
    $user->assignRole($role_seller);


    $user = \App\Models\User::factory()->create([
      'first_name' => 'Test',
      'last_name' => 'Buyer',
      'email' => 'testbuyer@app.soelytics.org',
      'current_role' => $role_buyer->name,
      'password' => bcrypt('rTboOqTr7b'),
    ]);
    $user->assignRole($role_buyer);

  }
}

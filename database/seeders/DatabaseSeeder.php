<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
  /**
   * Seed the application's database.
   */
  public function run(): void
  {
    $this->call([
      UserRolePermissionSeeder::class,
      CategorySeeder::class,
      LanguageSeeder::class,
      OrderStatusSeeder::class,
      TicketStatusSeeder::class,
      AccountTypeSeeder::class,
      SiteOwnershipTypeSeeder::class,
      SiteTypeSeeder::class,
      TicketTypeSeeder::class,
      OrderDisputeStatus::class,
      AccountConfigSeeder::class,
      SettingSeeder::class
    ]);
  }
}

<?php

namespace Database\Seeders;

use App\Models\AccountType;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountTypeSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = AccountType::getDefaultDataArr();
    $typeable = AccountType::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      AccountType::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable,
        ]
      );
    }
  }
}

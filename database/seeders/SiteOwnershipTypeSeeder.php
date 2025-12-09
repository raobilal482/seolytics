<?php

namespace Database\Seeders;

use App\Models\SiteOwnershipType;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteOwnershipTypeSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = SiteOwnershipType::getDefaultDataArr();
    $typeable = SiteOwnershipType::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      SiteOwnershipType::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable
        ]
      );
    }
  }
}

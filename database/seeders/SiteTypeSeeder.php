<?php

namespace Database\Seeders;

use App\Models\SiteType;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiteTypeSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = SiteType::getDefaultDataArr();
    $typeable = SiteType::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      SiteType::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable,
        ]
      );
    }
  }
}

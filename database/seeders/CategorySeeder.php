<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = Category::getDefaultDataArr();
    $typeable = Category::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      Category::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable
        ]
      );
    }
  }
}

<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = Language::getDefaultDataArr();
    $typeable = Language::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      Language::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable,
        ]
      );
    }
  }
}

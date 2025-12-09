<?php

namespace Database\Seeders;

use App\Models\OrderStatus;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderStatusSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = OrderStatus::getDefaultDataArr();
    $typeable = OrderStatus::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      OrderStatus::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable,
        ]
      );
    }
  }
}

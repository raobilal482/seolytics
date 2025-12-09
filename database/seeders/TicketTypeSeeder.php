<?php

namespace Database\Seeders;

use App\Models\TicketType;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = TicketType::getDefaultDataArr();
    $typeable = TicketType::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      TicketType::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable,
        ]
      );
    }
  }
}

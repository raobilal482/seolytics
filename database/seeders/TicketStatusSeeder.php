<?php

namespace Database\Seeders;

use App\Models\TicketStatus;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TicketStatusSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $data_arr = TicketStatus::getDefaultDataArr();
    $typeable = TicketStatus::TYPEABLE;
    foreach ($data_arr as $slug => $name) {
      TicketStatus::create(
        [
          'slug' => $slug,
          'name' => $name,
          'typeable' => $typeable,
        ]
      );
    }
  }
}

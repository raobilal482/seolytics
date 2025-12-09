<?php

namespace Database\Seeders;

use App\Models\DiputeStatus;
use App\Models\DisputeStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderDisputeStatus extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $data_arr = DisputeStatus::getDefaultDataArr();
      $typeable = DisputeStatus::TYPEABLE;
      foreach ($data_arr as $slug => $name) {
        DisputeStatus::create(
          [
            'slug' => $slug,
            'name' => $name,
            'typeable' => $typeable,
          ]
        );
      }
    }
}

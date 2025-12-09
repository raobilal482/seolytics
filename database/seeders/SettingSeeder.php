<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

      Setting::insert([
        [
            'setting_name' => 'site_percentage',
            'setting_value' => 50,
        ],
        [
            'setting_name' => 'set_currency',
            'setting_value' => '$',
        ],
        [
          'setting_name' => 'contributer_seller_fund',
          'setting_value' => 25,
        ],
        [
          'setting_name' => 'contributer_buyer_fund',
          'setting_value' => 25,
        ],
        [
          'setting_name' => 'contributer_seller_order_accept_days',
          'setting_value' => 5,
        ],
        [
          'setting_name' => 'contributer_buyer_delivery_accpet_days',
          'setting_value' => 5,
        ],

    ]);
    }
}

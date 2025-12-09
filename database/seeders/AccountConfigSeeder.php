<?php

namespace Database\Seeders;

use App\Models\AccountConfig;
use App\Models\AccountType;
use App\Models\Type;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AccountConfigSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      $stripe = Type::where('slug',AccountType::SLUG_PREFIX . 'stripe')->first();
      $paypal = Type::where('slug',AccountType::SLUG_PREFIX . 'paypal')->first();
      $payfast = Type::where('slug',AccountType::SLUG_PREFIX . 'payfast')->first();
        AccountConfig::createConfig([
          'type_id'=> $stripe->id,
          'client_id' => 'pk_test_51Mp5Z8AENQnGwICPxxpjV57pSYu20Pw4I2JYEsx4e6y9nHh2bq9t2ttONPwsPcQxh2UTsOOxScrYcIR6jGBMY4N400nC7eiDVx',
          'client_secret'=>'sk_test_51Mp5Z8AENQnGwICPg0y094TwSJa0WQtkIgjcOU2nHZx9rXkaRZVE95AmTnVHPgbyZMPI6nPtH0EAi6nmgiJsuSZO00xYxFmfnN',
          'details'=> 'Dummy Account Test',
        ]);
        AccountConfig::createConfig([
          'type_id'=> $paypal->id,
          'client_id' => 'Add5o1GOLAPjgnu_vlzbNGB6cg7SuyblQ4AYvh3jnrOW-UzcwE4VOKk_EvtoAdGHnEcU4oMxc7NUmX_n',
          'client_secret'=>'EO-aU2RGbZcg4F2uCVNbzG5ESlKhlVl3wjO-Ks6cNowHs68RyrA6oAwvjFyHLDsXw2QWmFDiRS07dO1J',
          'details'=> 'Dummy Account Test',
        ]);

        AccountConfig::createConfig([
          'type_id'=> $payfast->id,
          'client_id' => '10033654',//Merchant id
          'client_secret'=>'a5vwxnt70fpes', //Merchant Key:
          'details'=> '123456789asad', //Salt Passphrase:
        ]);


    }
}

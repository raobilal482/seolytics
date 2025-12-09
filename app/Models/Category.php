<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class Category extends Type
{
  use HasFactory;
  protected $table = 'types';
  const TYPEABLE = 'category';
  const SLUG_PREFIX = 'category_';

  public static function getDefaultDataArr()
  {
      return [
          self::SLUG_PREFIX . 'apk' => 'APK',
          self::SLUG_PREFIX . 'technology' => 'Technology',
          self::SLUG_PREFIX . 'travel' => 'Travel',
          self::SLUG_PREFIX . 'food' => 'Food',
          self::SLUG_PREFIX . 'business' => 'Business',
          self::SLUG_PREFIX . 'sports' => 'Sports',
          self::SLUG_PREFIX . 'pets' => 'Pets',
          self::SLUG_PREFIX . 'automotive' => 'Automotive',
          self::SLUG_PREFIX . 'fashion' => 'Fashion',
          self::SLUG_PREFIX . 'real_state' => 'Real State',
          self::SLUG_PREFIX . 'gaming' => 'Gaming',
          self::SLUG_PREFIX . 'entertainment' => 'Entertainment',
          self::SLUG_PREFIX . 'tracking' => 'Tracking',
          self::SLUG_PREFIX . 'billing' => 'Billing',
          self::SLUG_PREFIX . 'parenting' => 'Parenting',
          self::SLUG_PREFIX . 'education' => 'Education',
          self::SLUG_PREFIX . 'gardening' => 'Gardening',
          self::SLUG_PREFIX . 'lifestyle' => 'Lifestyle',
          self::SLUG_PREFIX . 'govt_funds' => 'Govt Funds',
          self::SLUG_PREFIX . 'quotes_and_wishes' => 'Quotes and Wishes',
      ];
  }


  public static function createCategory($input_request)
  {
    DB::beginTransaction();
    try {
      $permission = self::create($input_request);
      DB::commit();
      return $permission;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }

  public static function updateCategory($input_request, $id)
  {
    DB::beginTransaction();
    try {

      $role = self::updateOrCreate(
        ['id' => $id],
        $input_request
      );

      DB::commit();
      return $role;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }
}

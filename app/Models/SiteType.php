<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SiteType extends Type
{
  use HasFactory;
  protected $table = 'types';
  const TYPEABLE = 'site_type';
  const SLUG_PREFIX = 'sitetype_';

  public static function getDefaultDataArr()
  {
    return [
      self::SLUG_PREFIX . 'single_atricle' => 'Single Article',
      self::SLUG_PREFIX . 'complete_site' => 'Complete Site',
    ];
  }
  public static function createSiteType($input_request)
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

  public static function updateSiteType($input_request, $id)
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

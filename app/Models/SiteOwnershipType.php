<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SiteOwnershipType extends Type
{
  use HasFactory;
  protected $table = 'types';
  const TYPEABLE = 'site_ownership_type';
  const SLUG_PREFIX = 'siteownershiptype_';

  public static function getDefaultDataArr()
  {
    return [
      self::SLUG_PREFIX . 'owner' => 'Owner',
      self::SLUG_PREFIX . 'contributer' => 'Contributer',
    ];
  }
  public static function createSiteOwnershipType($input_request)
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

  public static function updateSiteOwnershipType($input_request, $id)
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

  /**
   * findSiteOwnerShip
   *
   * @param  mixed $siteOwnershipType
   * @return bool
   */
  public static function findSiteOwnerShip(self $siteOwnershipType): bool
  {
    // dd($siteOwnershipType);
        if($siteOwnershipType->slug == self::SLUG_PREFIX . 'contributer'){
          return true;
        }
        return false;
  }
}

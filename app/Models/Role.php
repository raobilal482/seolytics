<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
  use HasFactory;

  public function getPermissionIdsAttribute()
  {
    return $this->permissions()->pluck('permission_id')->toArray();
  }

  public static function createRole($input_request)
  {
    DB::beginTransaction();
    try {
      $role = self::create($input_request);
      if (!empty($input_request['permission'])) {
        $role->permissions()->sync($input_request['permission']);
      }
      DB::commit();
      return $role;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }

  public static function updateRole($input_request, $id)
  {
    DB::beginTransaction();
    try {

      $role = Role::updateOrCreate(
        ['id' => $id],
        $input_request
      );
      if (!empty($input_request['permission'])) {
        $role->permissions()->sync($input_request['permission']);
      }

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

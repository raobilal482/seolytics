<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AccountConfig extends Model
{
  use HasFactory;
  const TYPEABLE = 'account_type';

  protected $fillable = [
    'type_id',
    'client_id',
    'client_secret',
    'details',
  ];


  public function account_type()
  {
    return $this->belongsTo(AccountType::class,'type_id','id');
  }


  public static function createConfig($input_request)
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

  public static function updateConfig($inpayment_methodput_request, $id)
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

  public function orders(): HasMany
  {
    return $this->hasMany(Order::class,'payment_id','id');

  }

}

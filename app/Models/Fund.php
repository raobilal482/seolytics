<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Fund extends Model
{
  use HasFactory;

  const FUND_TYPES = [
    'addition' => 'Addition',
    'purchased' => 'Purchased',
    'refund' => 'Refund'
  ];

  protected $fillable = [
    'type',
    'amount',
    'user_id',
    'is_useable',
    'reference_id',
    'reference_type',
  ];

  // Relationships
  public function user()
  {
    return $this->belongsTo(User::class);
  }

  public function reference()
  {
    return $this->morphTo('reference');
  }

  public static function createFund($input_request)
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

  public static function updateFund($input_request, $id)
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

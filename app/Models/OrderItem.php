<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderItem extends Model
{
  use HasFactory;
  protected $fillable = [
    'title' ,
    'with_articles',
    'url',
    'keywords',
    'domain_name',
    'order_id',
    'site_id',
    'price_with_admin_percentage',
    'price_without_admin_percentage',
    'docs_url',
    'moz_da',
    'semrush_as',
    'semrush_trafic',
    'ahref_dr',
    'ahref_trafic',
    'ahref_reffering_domain',
    'ahref_linked_domains',
  ];


  public function order()
  {
    return $this->belongsTo(Order::class);
  }

  public static function createOrderitem($input_request)
  {
    DB::beginTransaction();
    try {
      $object = self::create($input_request);
      DB::commit();
      return $object;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }
}

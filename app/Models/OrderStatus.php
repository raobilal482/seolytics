<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderStatus extends Type
{
  use HasFactory;
  protected $gaurded = [];
  protected $table = 'types';
  const TYPEABLE = 'order_status';
  const SLUG_PREFIX = 'orderstatus_';

  public static function getDefaultDataArr()
  {
    return [
      self::SLUG_PREFIX . 'order_placed' => 'Order Placed',
      self::SLUG_PREFIX . 'seller_confirmed' => 'Seller Confirmed',
      self::SLUG_PREFIX . 'order_processing' => 'Order Processing',
      self::SLUG_PREFIX . 'order_delivered' => 'Order Delivered',
      self::SLUG_PREFIX . 'order_completed' => 'Order Completed',
      self::SLUG_PREFIX . 'order_cancelled' => 'Order Cancelled',
      self::SLUG_PREFIX . 'order_refunded' => 'Order Refunded',
      self::SLUG_PREFIX . 'order_accept' => 'Order Accept',
      self::SLUG_PREFIX . 'buyer_delivery_accept' => 'Buyer Delivery Accept',

    ];
  }
  public function Order()
  {
    return $this->belongsToMany(Order::class, 'order_status', 'status_id', 'order_id')->withPivot('user_id')->withTimestamps();
  }
  public static function getOrderStatus()
  {
    return self::where('typeable', self::TYPEABLE)->get();
  }
  /**
   * get_placed_status
   *
   * @return void
   */
  public static function get_placed_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'order_placed')->first();
  }

  /**
   * get_seller_confirmed_status
   *
   * @return void
   */
  public static function get_seller_confirmed_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'seller_confirmed')->first();
  }
  public static function get_processing_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'order_processing')->first();
  }
  public static function get_completed_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'order_completed')->first();
  }
  public static function get_accept_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'order_accept')->first();
  }
  public static function get_reject_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'reject')->first();
  }
  public static function get_buyer_delivery_accept_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'buyer_delivery_accept')->first();
  }
  public static function get_delivery_status()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'order_delivered')->first();
  }
  public static function cancelled()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'order_cancelled')->first();
  }

  public static function createOrderStatus($input_request)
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

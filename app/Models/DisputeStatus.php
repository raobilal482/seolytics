<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DisputeStatus extends Model
{
  use HasFactory;
  protected $table = 'types';
const TYPEABLE = 'dispute_status';
const SLUG_PREFIX = 'disputestatus_';

public static function getDefaultDataArr()
{
  return [
    self::SLUG_PREFIX . 'dispute_open' => 'Open',
    self::SLUG_PREFIX . 'dispute_inprogress' => 'Inprogress',
    self::SLUG_PREFIX . 'dispute_completed' => 'Completed',
  ];
}

public function OrderDispute()
{
  return $this->belongsToMany(OrderDispute::class, 'dispute_status', 'status_id', 'order_dispute_id')->withPivot('user_id')->withTimestamps();
}


public static function getDisputeStatus()
{
  return self::where('typeable', self::TYPEABLE)->get();
}

public static function getOpenDisputeStatus()
{
  return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'dispute_open')->first();
}
public static function getcloseDisputeStatus()
{
  return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'dispute_completed')->first();
}
}

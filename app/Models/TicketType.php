<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketType extends Type
{
  use HasFactory;

  protected $table = 'types';
  const TYPEABLE = 'ticket_type';
  const SLUG_PREFIX = 'tickettype_';

  public static function getDefaultDataArr()
  {
    return [
      self::SLUG_PREFIX . 'general' => 'General',
      self::SLUG_PREFIX . 'technical' => 'Technical',
      self::SLUG_PREFIX . 'billing' => 'Funds/Billing',
      self::SLUG_PREFIX . 'withdrawal' => 'Withdrawal',
      self::SLUG_PREFIX . 'refund' => 'Refund',
    ];
  }

  public function tickets()
  {
    return $this->hasMany(Ticket::class, 'ticket_type_id');
  }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TicketStatus extends Type
{
  use HasFactory;

  protected $table = 'types';
  const TYPEABLE = 'ticket_status';
  const SLUG_PREFIX = 'ticketstatus_';

  public static function getDefaultDataArr()
  {
    return [
      self::SLUG_PREFIX . 'processing' => 'Processing',
      self::SLUG_PREFIX . 'resolved' => 'Resolved',
      self::SLUG_PREFIX . 'closed' => 'Closed',
      self::SLUG_PREFIX . 'open' => 'Open',
    ];
  }
  public static function getTicketStatus()
  {
    return self::where('typeable', self::TYPEABLE)->get();
  }

  public static function getOpenTicketStatus()
  {
    return self::where('typeable', self::TYPEABLE)->where('slug', self::SLUG_PREFIX . 'open')->first();
  }

  public function tickets()
  {
    return $this->belongsToMany(Ticket::class, 'ticket_status', 'status_id', 'ticket_id')->withPivot('user_id')->withTimestamps();
  }

  public function comments()
  {
    return $this->belongsToMany(TicketComment::class, 'ticket_status', 'status_id', 'ticket_id')->withPivot('user_id')->withTimestamps();
  }
}

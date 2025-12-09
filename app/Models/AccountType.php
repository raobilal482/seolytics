<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountType extends Type
{
  use HasFactory;
  protected $table = 'types';
  const TYPEABLE = 'account_type';
  const SLUG_PREFIX = 'accounttype_';

  public static function getDefaultDataArr()
  {
    return [
      self::SLUG_PREFIX . 'jazzcash' => 'Jazzcash',
      self::SLUG_PREFIX . 'stripe' => 'Stripe',
      self::SLUG_PREFIX . 'paypal' => 'Paypal',
      self::SLUG_PREFIX . 'payfast' => 'Payfast',
      self::SLUG_PREFIX . 'easypesa' => 'Easypesa',
      self::SLUG_PREFIX . 'bank_account' => 'Bank Account',
    ];
  }

  public function account_config(){
    return $this->hasOne(AccountConfig::class,'type_id','id');
  }
}

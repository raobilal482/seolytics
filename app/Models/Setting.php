<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
  use HasFactory;

  protected $fillable = [
    'setting_name',
    'setting_value'
  ];

  public static function getSettingByKey($key, $type = 'string')
  {
    $setting_value = self::where('setting_name', $key)->pluck('setting_value')->first();
    if ($type == 'array') {
      return collect(json_decode($setting_value));
    }
    return $setting_value;
  }

  public static function setSetting($key, $value)
  {
    $data_arr = array(
      'setting_name' => $key,
      'setting_value' => $value,
    );
    self::updateOrCreate(
      ['setting_name'=>$key],
      $data_arr
    );
  }
}

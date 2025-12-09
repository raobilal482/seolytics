<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Language extends Type
{
  use HasFactory;
  protected $table = 'types';
  const TYPEABLE = 'language';
  const SLUG_PREFIX = 'language_';

  public static function getDefaultDataArr()
  {
      return [
          self::SLUG_PREFIX . 'urdu' => 'Urdu',
          self::SLUG_PREFIX . 'arabic' => 'Arabic',
          self::SLUG_PREFIX . 'english' => 'English',
          self::SLUG_PREFIX . 'spanish' => 'Spanish',
          self::SLUG_PREFIX . 'german' => 'German',
          self::SLUG_PREFIX . 'portuguese' => 'Portuguese',
          self::SLUG_PREFIX . 'russian' => 'Russian',
          self::SLUG_PREFIX . 'french' => 'French',
          self::SLUG_PREFIX . 'indonesian' => 'Indonesian',
          self::SLUG_PREFIX . 'turkish' => 'Turkish',
          self::SLUG_PREFIX . 'hindi' => 'Hindi',
          self::SLUG_PREFIX . 'dutch' => 'Dutch',
          self::SLUG_PREFIX . 'vietnamese' => 'Vietnamese',
          self::SLUG_PREFIX . 'romanian' => 'Romanian',
          self::SLUG_PREFIX . 'italian' => 'Italian',
      ];
  }

  public function site(){
    $this->hasMany(Site::class);
  }
  public static function createLanguage($input_request)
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

  public static function updateLanguage($input_request, $id)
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

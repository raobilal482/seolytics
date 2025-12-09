<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
    'created_for',
    'created_by',
    'reference_type',
    'reference_id',
    'content',
    'is_read',
    ];

    public $timestamps = true;

    const UNREAD = 0;
    const READ = 1;
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function createdFor()
    {
        return $this->belongsTo(User::class, 'created_for');
    }

    public static function notificationCreate($input_request)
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

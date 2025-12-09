<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DisputeComment extends Model
{
    use HasFactory;
    protected $fillable = [
      'user_id',
      'order_dispute_id',
      'comment'
    ];

    public function attachments()
    {
      return $this->morphToMany(Attachment::class, 'attachmentable');
    }
    public function dispute_statuses()
  {
    return $this->belongsToMany(DisputeStatus::class, 'dispute_status', 'order_dispute_id', 'status_id')->withPivot('user_id')->withTimestamps();
  }
    public function users(){
      return $this->belongsTo(User::class,'user_id');
    }

    public function order_dispute()
    {
      return $this->belongsTo(OrderDispute::class);
    }

    public function user()
    {
      return $this->belongsTo(User::class);
    }
    public static function commentCreates($input_request)
    {

      DB::beginTransaction();
      try {
        $object = self::create($input_request);
        // $object->statuses()->attach($status_id, ['user_id' => Auth::user()->id]);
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

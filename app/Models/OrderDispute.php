<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderDispute extends Model
{
  use SoftDeletes;
    use HasFactory;
    protected $fillable = [
      'reason',
      'description',
      'created_by',
      'order_id',
    ];

public function attachments(){
  return $this->morphToMany(Attachment::class, 'attachmentable');
}
public function dispute_statuses()
  {
    return $this->belongsToMany(DisputeStatus::class, 'dispute_status', 'order_dispute_id', 'status_id')->withPivot('user_id')->withTimestamps();
  }
public function order(){
  return $this->belongsTo(Order::class);
}

public function users(){
  return $this->belongsTo(User::class, 'created_by');
}

    public static function createDispute($input_request){
      DB::beginTransaction();
      try {
        $object = self::create($input_request);
        $status_id = DisputeStatus::getOpenDisputeStatus()->id;
        $user_id = Auth::user()->id;
        $object->dispute_statuses()->attach($status_id, ['user_id' => $user_id]);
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

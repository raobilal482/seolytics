<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TicketComment extends Model
{
  use HasFactory;

    const IS_PRIVATE = 1;
    const NOT_PRIVATE = 0;
    protected $fillable = ['user_id','ticket_id','comment','is_private'];
    public function isPrivate()
    {
        return $this->is_private == self::IS_PRIVATE;
    }

    public function notPrivate()
    {
        return $this->is_private == self::NOT_PRIVATE;
    }
    public function attachments()
    {
      return $this->morphToMany(Attachment::class, 'attachmentable');
    }
    public function statuses()
    {
      return $this->belongsToMany(TicketStatus::class, 'ticket_status', 'ticket_id', 'status_id')->withPivot('user_id')->withTimestamps();
    }
    public function users(){
      return $this->belongsTo(User::class,'user_id');
    }

    public function ticket()
    {
      return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
      return $this->belongsTo(User::class);
    }
    public static function commentCreate($input_request)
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

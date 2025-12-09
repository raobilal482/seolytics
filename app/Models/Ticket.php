<?php

namespace App\Models;

use Composer\XdebugHandler\Status;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Ticket extends Model
{
  use SoftDeletes;
  use HasFactory;
  protected $fillable = [
    'subject',
    'ticket_type_id',
    'status_id',
    'description',
    'created_by',
    'assigned_to'
  ];
  public function attachments()
  {
    return $this->morphToMany(Attachment::class, 'attachmentable');
  }

  public function type()
  {
    return $this->belongsTo(Type::class, 'ticket_type_id');
  }
  public function statuses()
  {
    return $this->belongsToMany(TicketStatus::class, 'ticket_status', 'ticket_id', 'status_id')->withPivot('user_id')->withTimestamps();
  }
  public function creator()
  {
    return $this->belongsTo(User::class, 'created_by');
  }
  public function assignee()
  {
    return $this->belongsTo(User::class, 'assigned_to');
  }


  public static function ticketCreate($input_request,$status_id,$images)
  {
    DB::beginTransaction();
    try {
      $object = self::create($input_request);
      $object->statuses()->attach($status_id, ['user_id' => Auth::user()->id]);
      if($images){
        foreach ($images as $image) {
          $imagetype = $image->getClientMimeType();
          $imagename = $image->getClientOriginalName();
          $path = $image->storeAs('TikcetImages/'. sha1($object->id),$imagename);
          $object->attachments()->create([
            'file_path' => $path,
            'file_type' => $imagetype,
            'document_type' => 'ticket_image',
            'user_id' => $object->created_by,
            'relatable_id' => $object->assigned_to
          ]);
        }
      }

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

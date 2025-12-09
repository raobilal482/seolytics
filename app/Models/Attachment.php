<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
  use HasFactory;
  protected $fillable = [
    'file_path',
    'file_type',
    'document_type',
    'user_id',
    'relatable_id'
  ];
  // public function order(){
  //   $this->belongsTo(Order::class);
  // }
  public function user()
  {
      return $this->belongsTo(User::class);
  }
}

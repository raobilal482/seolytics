<?php

namespace App\Http\Controllers\RegisteredUser\Common;

use App\Events\MessageEvent;
use App\Events\MessagePushEvent;
use App\Http\Controllers\Controller;
use App\Models\Attachment;
use App\Models\Chat;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{

  public function index()
  {
    $allchats = Chat::with('messages.attachments')->with('receiver', 'sender')->where('receiver_id', Auth::user()->id)
      ->orWhere('sender_id', Auth::user()->id)->get();
    return response()->json([
      'status' => 'success',
      'code' => 200,
      'data' => $allchats
    ]);
  }

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {

    // Handling files
    $files = $request->file('files');

    $existingChat = Chat::where('sender_id', Auth::user()->id)
      ->where('receiver_id', $request->receiver_id)
      ->orWhere('sender_id', $request->receiver_id)
      ->where('receiver_id', Auth::user()->id)
      ->first();

    if (!$existingChat) {
      $chat = new Chat();
      $chat->sender_id = Auth::user()->id;
      $chat->receiver_id = $request->receiver_id;
      $chat->save();
    }

    $data = new Message();
    $data->message = $request->message;
    $data->sender_id = Auth::user()->id;
    $data->receiver_id = $request->receiver_id;
    $data->chat_id = isset($chat) ? $chat->id : $existingChat->id;
    $data->save();
    if($data){
      if($files){
        foreach ($files as $file) {
          $filetype = $file->getClientMimeType();
          $original_filename = $file->getClientOriginalName();
          $path = $file->storeAs('MessageImages/' . sha1($data->id), $original_filename);
          $data->attachments()->create([
            'file_path' => $path,
            'file_type' => $filetype,
            'document_type' => 'message_image',
            'user_id' => $data->sender_id,
            'relatable_id' => $data->receiver_id
          ]);
        }
      }
    }
    $message = Message::with(['sender', 'receiver', 'chats', 'attachments'])->latest()->first();


    // Fetch messages related to the chat
    $messages = Message::with(['sender', 'receiver', 'chats'])
      ->where(function ($query) use ($request) {
        $query->where('sender_id', Auth::user()->id)
          ->where('receiver_id', $request->receiver_id);
      })
      ->orWhere(function ($query) use ($request) {
        $query->where('sender_id', $request->receiver_id)
          ->where('receiver_id', Auth::user()->id);
      })
      ->get();
      // MessageEvent::dispatch($data);
      broadcast(new MessageEvent($message));



    return response()->json([
      'status' => 'success',
      'code' => 200,
      'data' => $message,
    ]);
  }






  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    $senderId = $id;
    $receiverId = Auth::user()->id;

    $messages = Message::where(function ($query) use ($senderId, $receiverId) {
      $query->where('sender_id', $senderId)
        ->where('receiver_id', $receiverId);
    })->orWhere(function ($query) use ($senderId, $receiverId) {
      $query->where('sender_id', $receiverId)
        ->where('receiver_id', $senderId);
    })->get();

    // MessageEvent::dispatch($messages);

    return response()->json([
      'status' => 'success',
      'code' => 200,
      'data' => $messages,
    ]);
  }


  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
    //
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }
}

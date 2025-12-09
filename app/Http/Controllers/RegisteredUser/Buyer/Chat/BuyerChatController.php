<?php

namespace App\Http\Controllers\RegisteredUser\Buyer\Chat;

use App\Events\MessageEvent;
use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerChatController extends Controller
{
  public function GetInitalChat($buyer_id, $seller_id){

    $chatHistory = Chat::where('sender_id', $buyer_id)
    ->where('receiver_id', $seller_id)
    ->orWhere('sender_id', $seller_id)
    ->where('receiver_id', $buyer_id)
        ->with('receiver', 'sender')

        ->get();
    if($chatHistory->isEmpty()){
        $newChat = new Chat();
        $newChat->sender_id = $buyer_id;
        $newChat->receiver_id = $seller_id;
        $newChat->save();

        $chatHistory = Chat::where('sender_id', $buyer_id)
            ->with('receiver', 'sender')

            ->get();
    }
    $seller = User::find($seller_id);
    $buyer = User::find(auth()->id());
    return response()->json([
          'buyer' => $buyer,
          'seller' => $seller,
          'chats' => $chatHistory,
    ]);
  }

  public function ChatManagement($buyer_id, $seller_id)
  {


      $chatHistory = Chat::where('sender_id', $buyer_id)
      ->where('receiver_id', $seller_id)
      ->orWhere('sender_id', $seller_id)
      ->where('receiver_id', $buyer_id)
          ->with('receiver', 'sender')

          ->get();
      if($chatHistory->isEmpty()){
          $newChat = new Chat();
          $newChat->sender_id = $buyer_id;
          $newChat->receiver_id = $seller_id;
          $newChat->save();

          $chatHistory = Chat::where('sender_id', $buyer_id)
              ->with('receiver', 'sender')

              ->get();
      }
      $seller = User::find($seller_id);
      $buyer = User::find(auth()->id());

      return view('content.registered-user.buyer.chat.index', [
          'buyer' => $buyer,
          'seller' => $seller,
          'chats' => $chatHistory,
      ]);
  }

  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    $chatHistory = Chat::where('sender_id', Auth::user()->id)
    ->orWhere('receiver_id', Auth::user()->id)
    ->with('receiver', 'sender')

    ->get();
    $buyer = User::find(auth()->id());

    return view('content.registered-user.buyer.chat.index', [
      'buyer' => $buyer,
      'chats' => $chatHistory,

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
    $data = new Message();
    $data->message = $request->message;
    $data->sender_id = Auth::user()->id;
    $data->receiver_id = $request->receiver_id;
    $data->save();

    $existingChat = Chat::where('sender_id', $data->sender_id)
      ->where('receiver_id', $data->receiver_id)
      ->with('attachments')
      ->exists();

    if (!$existingChat) {
      $chat = new Chat();
      $chat->sender_id = $data->sender_id;
      $chat->receiver_id = $data->receiver_id;
      $chat->message_id = $data->id;
      $chat->save();
    }

    $messages = Message::where(function ($query) use ($request) {
      $query->where('sender_id', Auth::user()->id)
        ->where('receiver_id', $request->receiver_id);
    })->orWhere(function ($query) use ($request) {
      $query->where('sender_id', $request->receiver_id)
        ->where('receiver_id', Auth::user()->id);
    })->get();

    MessageEvent::dispatch($messages);

    return response()->json([
      'status' => 'success',
      'code' => 200,
      'data' => $messages,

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

    MessageEvent::dispatch($messages);

    return response()->json([
        'status' => 'success',
        'code' => 200,
        'data' => $messages,
        ''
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

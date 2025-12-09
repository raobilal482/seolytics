<?php

namespace App\Http\Controllers\RegisteredUser\Seller\Chat;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerChatController extends Controller
{ // Import the User model if not already imported

public function ChatManagement($buyer_id,$seller_id)
{


  $chatHistory = Chat::where('sender_id', $seller_id)
  ->where('receiver_id', $buyer_id)
  ->orWhere('sender_id', $buyer_id)
  ->where('receiver_id', $seller_id)
      ->with('receiver', 'sender')
      ->get();
  if($chatHistory->isEmpty()){
      $newChat = new Chat();
      $newChat->sender_id = $seller_id;
      $newChat->receiver_id = $buyer_id;
      $newChat->save();

      $chatHistory = Chat::where('sender_id', $seller_id)
          ->with('receiver', 'sender')
          ->get();
  }
  $buyer = User::find($buyer_id);
  $seller = User::find(auth()->id());

  return view('content.registered-user.seller.chat.index', [
      'buyer' => $buyer,
      'seller' => $seller,
      'chats' => $chatHistory,
  ]);
}

  public function index()
  {
    $chatHistory = Chat::where('sender_id', Auth::user()->id)
  ->orWhere('receiver_id', Auth::user()->id)

    ->with('receiver', 'sender')
    ->get();

    $seller = User::find(auth()->id());

    return view('content.registered-user.seller.chat.index', [
      'seller' => $seller,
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
      //
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
      //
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

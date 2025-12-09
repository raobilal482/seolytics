<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function ChatManagement($buyer_id, $seller_id)
  {

    $userId = auth()->id();

    $chatHistory = Chat::where('sender_id', $userId)->with('receiver', 'sender')
      ->get();
    // return $users;
    $seller = User::where('id', $seller_id)->first();
    $buyer = User::where('id', $buyer_id)->first();
    return view('content.registered-user.buyer.chat.index', [
      'buyer' => $buyer,
      'seller' => $seller,
      'chats' => $chatHistory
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

   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }
}

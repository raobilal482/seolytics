<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $admin = User::where('current_role', '!=', User::ADMIN)->first();
  $super_admin = User::where('current_role',User::ADMIN)->first();
     $read_notification=  Notification::where('created_by', Auth::user()->id)
                    ->where('created_for', $super_admin->id)
                    ->where('is_read', Notification::READ)
                    ->where( function ($query) {
                      $query->where('reference_type', 'seller_account_switch_request')
                      ->orWhere('reference_type', 'buyer_account_switch_request');
                    })
                    ->get();
                    $notification =  Notification::where('created_by', Auth::user()->id)
                    ->where('created_for', $super_admin->id)
                    ->where( function ($query) {
                      $query->where('reference_type', 'seller_account_switch_request')
                      ->orWhere('reference_type', 'buyer_account_switch_request');
                    })
                    ->get();


      return view('content.admin.users.profile',
      [
        'user' => Auth::user(),
        'read_notification' => $read_notification,
        'notification' => $notification,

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
      $userData = User::find($request->user_id);
      if($userData->current_role == User::SELLER){
        $userData->update(['current_role' => User::BUYER]);
      }elseif($userData->current_role == User::BUYER){
        $userData->update(['current_role' => User::SELLER]);
      }
      return redirect()->back()->with(['success' => 'Logout and login back for get access.']);
    }

    // public function store(Request $request)
    // {
    //     $userData = User::find($request->user_id);


    //     if ($userData->current_role == User::SELLER) {
    //         $userData->update(['current_role' => User::BUYER]);
    //     } elseif ($userData->current_role == User::BUYER) {
    //         $userData->update(['current_role' => User::SELLER]);
    //     }

    //     return redirect()->back()->with(['success' => 'Logout and login back to get access.']);
    // }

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
        $object = User::updateUser($request->all(), $id);

    if (!$object instanceof User) {
      return redirect()->back()->withInput()->with('error', 'Failed to update Profile');
    }

    return redirect()->back()->with(['success' => 'Profile updated successfully.']);

  }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

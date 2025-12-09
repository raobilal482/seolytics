<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use App\Http\Requests\NotificationRequest;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $notifications = Notification::with('createdBy')
                       ->with('createdFor')
                       ->where('created_for', Auth::user()->id)
                       ->where('is_read', Notification::UNREAD)
                       ->orderBy('created_at', 'desc')
                       ->get();
      return response()->json([
        'status' => 'success',
        'code' => 200,
        'data' => $notifications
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
    public function store(NotificationRequest $request)
    {
      $admin_id = User::where('current_role', User::ADMIN)->first()->id;
      $requestedbefore = Notification::where('reference_type', $request->reference_type)
      ->where('reference_id', auth()->user()->id)
      ->where('created_for', $admin_id)
      ->exists();
      if($requestedbefore){
        return redirect()->back()->with('error', 'You have already requested.Please wait for admin response');
      }else{
        $notification = Notification::create([
          'created_by' => Auth::user()->id,
          'created_for' => $admin_id,
          'content' => $request->content,
          'is_read' => Notification::UNREAD,
          'reference_type' => $request->reference_type,
          'reference_id' => auth()->user()->id
        ]);
          // return response()->json([
          //   'status' => 'success',
          //   'code' => 200,
          //   'data' => $notification
          // ]);
          return redirect()->back()->with('success', 'Request for Switching Account has been sent to the Administrator');
      }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return 'show';
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return 'edit';
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $notification = Notification::findOrFail($id);
    $notification->update([
        'is_read' => Notification::READ
    ]);
    return response()->json(['message' => 'Notification updated successfully']);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

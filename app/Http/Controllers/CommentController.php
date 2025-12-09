<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Notifications\TicketResolvedNotifications;
use App\Notifications\TicketUpdateNotifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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

      $status_id =  $request->ticketStatus;
      $images = $request->file('comment_file');
      $auth_user = Auth::user();
      if($request->is_private == 'on'){
        $request['is_private'] = true;
      }else{
        $request['is_private'] = false;
      }
      if (!$this->authorize('add-comment')) {
        abort(403, 'Unauthorized action.');
      }
      $commentData = [
        'user_id' => $request->user_id,
        'ticket_id' => $request->ticket_id,
        'comment' => $request->comment,
        'is_private' => $request->is_private,
      ];
      $comment = TicketComment::commentCreate($commentData);
      $ticket = Ticket::find($comment->ticket_id);
      // dd($ticket);
      if($status_id){
        $ticket->statuses()->attach($status_id,['user_id' => Auth::id()]);
        $auth_user->notify(new TicketUpdateNotifications($ticket));

        if($ticket->statuses()->latest()->first()->name == 'Resloved'){
          $ticket->assignee->notify(new TicketResolvedNotifications($ticket));
        }
    }
    if($images){
      foreach ($images as $image) {
        $imagetype = $image->getClientMimeType();
        $imagename = $image->getClientOriginalName();
        $path = $image->storeAs('ticket-commemt-files/'. sha1($comment->id),$imagename);
        $comment->attachments()->create([
          'file_path' => $path,
          'file_type' => $imagetype,
          'document_type' => 'ticket_comment_files',
          'user_id' => $ticket->assigned_to,
          'relatable_id' => $ticket->created_by
        ]);
      }
    }
      if (!$comment instanceof TicketComment) {
        return redirect()->back()->withInput()->with('error', 'Failed to create comment');
      }
      return redirect()->back()->with('success', 'Comment created successfully');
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

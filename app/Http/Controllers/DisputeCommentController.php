<?php

namespace App\Http\Controllers;

use App\Models\DisputeComment;
use App\Models\OrderDispute;
use App\Models\TicketComment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisputeCommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return 'index';
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
      return 'create';
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      // return $request->all();
      $status_id =  $request->dispute_status_id;
      $images = $request->file('comment_file');

      if (!$this->authorize('add-comment')) {
        abort(403, 'Unauthorized action.');
      }
      $commentData = [
        'user_id' => $request->user_id,
        'order_dispute_id' => $request->dispute_id,
        'comment' => $request->comment,
      ];
      $comment = DisputeComment::commentCreates($commentData);
      $order_dispute = OrderDispute::find($comment->order_dispute_id);
      // dd($order_dispute->order);
      if($status_id){
        $order_dispute->dispute_statuses()->attach($status_id,['user_id' => Auth::id()]);
    }
    if($images){
      foreach ($images as $image) {
        $imagetype = $image->getClientMimeType();
        $imagename = $image->getClientOriginalName();
        $path = $image->storeAs('dispute-commemt-files/'. sha1($comment->id),$imagename);
        $comment->attachments()->create([
          'file_path' => $path,
          'file_type' => $imagetype,
          'document_type' => 'dispute_comment_files',
          'user_id' => $order_dispute->order->buyer_id,
          'relatable_id' => $order_dispute->order->seller_id

        ]);
      }
    }
      if (!$comment instanceof DisputeComment) {
        return redirect()->back()->withInput()->with('error', 'Failed to create comment');
      }
      return redirect()->back()->with('success', 'Comment created successfully');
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
    public function update(Request $request, string $id)
    {
      return 'update';
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
      return 'destroy';
    }
}

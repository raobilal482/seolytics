<?php

namespace App\Http\Controllers;

use App\Models\Dispute;
use App\Models\DisputeComment;
use App\Models\DisputeStatus;
use App\Models\Order;
use App\Models\OrderDispute;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\User;
use App\Notifications\AdminDisputesCreateNotifications;
use App\Notifications\UserDisputesCreateNotifications;
use GuzzleHttp\RetryMiddleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderDisputeController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function DisputeManagement()
  {
    $disputes = OrderDispute::with('dispute_statuses')->with('order')->get();
    $disputestatues = DisputeStatus::getDisputeStatus();
    return view('content.registered-user.disputes.index', [
      'disputes' => $disputes,
      'disputestatues' => $disputestatues
    ]);
  }
  public function index(Request $request)
{

  $draw = $request->get('draw'); //this contains page number for draw the page with first records
  $start = $request->get('start'); // Where to start displaying records of each page
  $rowPerPage = $request->get("length"); // How many recods needed per page for pagination
  $orderArray = $request->get('order');
  $allColumn = $request->get('columns'); // It will give us columns array
  $searchArray = $request->get('search');
  $columnIndex = $orderArray[0]['column'];  // This will let us know,
                                                     // which column index should be sorted
                                                     // 0 = id, 1 = name, 2 = email , 3 = created_at
  $columnName = $allColumn[$columnIndex]['data']; // Here we will get column name,
                                                                 // Base on the index we get
  $columnSortOrder = $orderArray[0]['dir']; // This will get us order direction(ASC/DESC)
  $searchValue = $searchArray['value']; // This is search value

    $data = [];

    $userId = Auth::user()->id;
    $disputes = OrderDispute::whereHas('order', function ($query) use ($userId) {
        $query->where('buyer_id', $userId)
            ->orWhere('seller_id', $userId);
    });

    if ($request->reason) {
        $disputes->where('reason', 'LIKE', '%' . $request->reason . '%');
    }

    if ($request->description) {
        $disputes->where('description', 'LIKE', '%' . $request->description . '%');
    }

    if ($request->dispute_status) {
        $disputes->whereHas('dispute_statuses', function ($query) use ($request) {
            $query->where('name', $request->dispute_status);
        });
    }

    $role = strtolower(Auth::user()->current_role) . '_id';
    $orders = Order::where($role, $userId)->get();

    if ($request->user_filter) {
        if ($request->user_filter == $userId) {
            $disputes->whereIn('order_id', $orders->pluck('id'))
                ->where('created_by', $userId);
        } else {
            $disputes->whereIn('order_id', $orders->pluck('id'))
                ->whereNotIn('created_by', [$userId]);
        }
    }

    $disputes = $disputes->with('dispute_statuses','order');
    $total = $disputes->count();
    $totalFilter = $total;
    $disputes = $disputes->skip($start)->take($rowPerPage);

    $disputes = $disputes->orderBy($columnName,$columnSortOrder);

    if(!empty($searchValue)){
        $disputes = $disputes->where('reason', 'like', '%' .$searchValue. '%');
        $disputes = $disputes->orWhere('description', 'like', '%' .$searchValue. '%');
    }
    // Retrieve disputes where the user is either the buyer or the seller
    $disputes = $disputes->get();
// dump($disputes);
    foreach ($disputes as $dispute) {
        $nestedData['id'] = $dispute->id;
        $nestedData['reason'] = $dispute->reason;
        $nestedData['description'] = $dispute->description;
        $nestedData['status'] = $dispute->dispute_statuses->last()->name;
        $nestedData['order'] = $dispute->order_id;
        $nestedData['action'] = '<a class="btn btn-primary btn-sm mx-2" href="' .
            route('authenticated.user.disputes.show', $dispute->id) . '">View</a>';
        if ($dispute->created_by == Auth::user()->id) {
            $nestedData['action'] .= '<button class="btn btn-danger btn-sm delete-record" data-id="' . $dispute->id . '">Delete</button>';
        }
        $data[] = $nestedData;
    }


    if ($data) {
      return response()->json([
        'draw' => intval($draw),
        'recordsTotal' => $total,
        'recordsFiltered' => $totalFilter,
        'status' => 'success',
        'code' => 200,
        'data' => $data,

      ]);
    } else {
        return response()->json([
            'message' => 'No data found',
            'code' => 404,
            'data' => [],
        ]);
    }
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
    // return $request->all();

    $files = $request->file('dispute_file');
    $userid = Auth::user()->id;
    $status = DisputeStatus::getOpenDisputeStatus()->id;
    $disputeData = [
      'reason' => $request->reason,
      'created_by' => $userid,
      'order_id' => $request->order_id,
      'description' => $request->description,
    ];
    $dispute = OrderDispute::createDispute($disputeData);
    if ($files) {
      foreach ($files as $file) {
        $filetype = $file->getClientMimeType();
        $filename = $file->getClientOriginalName();
        $path = $file->storeAs('dispute-files/' . sha1($dispute->id) . $filename);
        $dispute->attachments()->create([
          'file_path' => $path,
          'file_type' => $filetype,
          'document_type' => 'dispute_file',
          'user_id' => $dispute->order->buyer_id,
          'relatable_id' => $dispute->order->seller_id

        ]);
      }
    }

    if ($dispute) {
      Auth::user()->notify(new UserDisputesCreateNotifications($dispute));
      $admin =  User::where('current_role', User::ADMIN)->first();
      $admin->notify(new AdminDisputesCreateNotifications($dispute));
      return redirect()->back()->with('success', 'Dispute created successfully');
    } else {
      return response()->json(['message' => 'Failed to create dispute', 'code' => 500, 'data' => []]);
    }
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    $disputes = OrderDispute::with('order')->with('dispute_statuses')->where('id', $id)->first();
    $attachments = OrderDispute::with('attachments')->find($disputes->id);
    $disputestatues = DisputeStatus::getDisputeStatus();
    $comments = DisputeComment::with('users')->with('attachments')->where('order_dispute_id', $disputes->id)->orderBy('created_at', 'DESC')->get();
    return view('content.registered-user.disputes.show', [
      'dispute' => $disputes,
      'attachments' => $attachments,
      'disputestatues' => $disputestatues,
      'comments' => $comments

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
    $disputes = OrderDispute::where('id', $id)->delete();
  }
}

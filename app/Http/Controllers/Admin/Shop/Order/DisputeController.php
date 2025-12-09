<?php

namespace App\Http\Controllers\Admin\Shop\Order;

use App\Http\Controllers\Controller;
use App\Models\DisputeComment;
use App\Models\DisputeStatus;
use App\Models\Order;
use App\Models\OrderDispute;
use App\Models\TicketStatus;
use App\Notifications\AdminDisputesCreateNotifications;
use App\Notifications\UserDisputesCreateNotifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DisputeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function DisputeManagement(){
      $dispute = OrderDispute::with('dispute_statuses')->with('order')->get();
            $disputestatues = DisputeStatus::getDisputeStatus();
      return view('content.admin.disputes.index',[
        'dispute' => $dispute,
        'disputestatues' => $disputestatues
      ]);
    }
    public function index(Request $request)
    {
      // return 'index';
      // dd($request->all());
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

      $disputes = OrderDispute::with('dispute_statuses')->with('order');

      if($request->reason){
        $disputes = OrderDispute::where('reason','LIKE','%'.$request->reason.'%');
      }
      if($request->description){
        $disputes = OrderDispute::where('description','LIKE','%'.$request->description.'%');
      }
      if ($request->dispute_status) {
        $disputes = OrderDispute::whereHas('dispute_statuses', function ($query) use ($request) {
          $query->where('name','LIKE','%'.$request->dispute_status.'%');
        });
    }
      // if($request->user_filter){
      //   if($request->user_filter == 'seller'){
      //     $disputes = OrderDispute::where('user_id',$userId);
      //   }else{
      //     $disputes = OrderDispute::where('user_id','!=',$userId);
      //   }
      // }
      $role = strtolower(Auth::user()->current_role) . '_id';

      if ($request->user_filter) {
    if ($request->user_filter == 'seller') {
        $seller_orders = Order::whereHas('Seller', function ($query) {
            $query->where('current_role', 'Seller');
        })->pluck('id');
        $disputes = OrderDispute::whereIn('order_id', $seller_orders);

        // Retrieve seller data or perform any other operations
    } elseif ($request->user_filter == 'buyer') {
        $buyer_orders = Order::whereHas('Buyer', function ($query) {
            $query->where('current_role', 'Buyer');
        })->pluck('id');
        $disputes = OrderDispute::whereIn('order_id', $buyer_orders);

        // Retrieve buyer data or perform any other operations
    }
}
      // $disputes = $disputes->with('dispute_statuses');
      $total = $disputes->count();
      $totalFilter = $total;
      $disputes = $disputes->offset($start)->limit($rowPerPage);

      $disputes = $disputes->orderBy($columnName,$columnSortOrder);

      if(!empty($searchValue)){
          $disputes = $disputes->where('reason', 'like', '%' .$searchValue. '%');
          $disputes = $disputes->orWhere('description', 'like', '%' .$searchValue. '%');
      }
      // Retrieve disputes where the user is either the buyer or the seller
      if ($request->show_trash_disputes == 1) {
        $disputes = $disputes->orderBy('created_at','ASC')->withTrashed()->get();
     }else{
      $disputes =  $disputes->orderBy('created_at','asc')->get();
     }
      // $disputes = $disputes->get();
      // return $disputes;
      if (!empty($disputes)) {

        foreach ($disputes as $dispute) {
          // $nestedData['id'] = $site->id;
          $nestedData['id'] = $dispute->id;
          $nestedData['reason'] = $dispute->deleted_at != NUll ? '<strong class="text-danger">' . $dispute->reason . '</strong> <br><small class="text-danger">Dispute is deleted by creator' : $dispute->reason;
          $nestedData['description'] = $dispute->description;
          // $nestedData['type'] = $dispute->type->name;
          $nestedData['status'] = $dispute->dispute_statuses->last()->name;
          $nestedData['order'] = $dispute->order_id;
          $nestedData['action'] = '<a class="btn btn-primary btn-sm mx-2" href="' .
          route('authenticated.admin.general.disputes.show', $dispute->id) . '">View</a>';
          $data[] = $nestedData;
        }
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
          'message' => 'Internal Server Error',
          'code' => 500,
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
        $status = TicketStatus::getOpenTicketStatus()->id;
        $disputeData = [
          'reason' => $request->reason,
          'description' => $request->description,
          'status_id' => $status,
          'user_id' => $userid,
          'order_id' => $request->order_id
        ];
        $dispute = OrderDispute::createDispute($disputeData);

        if($files){
          foreach ($files as $file) {
            $filetype = $file->getClientMimeType();
            $filename = $file->getClientOriginalName();
            $path = $file->storeAs('dispute-files/'.sha1($dispute->id).$filename);
            $dispute->attachments()->create([
              'file_path' => $path,
              'file_type' => $filetype,
              'document_type' => 'dispute_file',
            ]);
          }

        }
        if($dispute){
          // Auth::user()->notify(new UserDisputesCreateNotifications($dispute));

          // Auth::user()->notify(new AdminDisputesCreateNotifications($dispute));
          return redirect()->back()->with('success', 'Dispute created successfully');

        }else{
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
      $comments = DisputeComment::with('users')->with('attachments')->where('order_dispute_id', $disputes->id)->orderBy('created_at','DESC')->get();

      return view('content.admin.disputes.show',[
        'dispute'=>$disputes,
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

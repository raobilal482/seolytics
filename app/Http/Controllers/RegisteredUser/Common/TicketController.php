<?php

namespace App\Http\Controllers\RegisteredUser\Common;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketRequest;
use App\Models\Comment;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketStatus;
use App\Models\TicketType;
use App\Models\User;
use App\Notifications\AdminTicketCreateNotifications;
use App\Notifications\TicketNotifications;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
  public function TicketManagement()
  {
    $ticket_types = DB::table('types')
      ->where('typeable', TicketType::TYPEABLE)->get();
    $ticket_status = DB::table('types')
    ->where('typeable',TicketStatus::TYPEABLE)->get();
    $user  =  Auth::user();
    $usertype =  strtolower($user->current_role);
    return view('content.registered-user.tickets.index',
    [
      'ticket_types' => $ticket_types,
      'usertype' => $usertype,
      'ticket_status' => $ticket_status
    ]);

  }


  public function index(Request $request)
  {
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
    $ticket = Auth::user()->ticketsCreated();

    $ticket = $ticket->with(['type', 'statuses', 'creator', 'assignee']);

    if($request->subject){
      $ticket = Ticket::where('subject','LIKE','%'.$request->subject.'%')->where('created_by',Auth::user()->id);
    }
    if($request->description){
      $ticket = Ticket::where('description','LIKE','%'.$request->description.'%')->where('created_by',Auth::user()->id);
    }
    if($request->ticket_type){
      $ticket = Ticket::where('ticket_type_id',$request->ticket_type)->where('created_by',Auth::user()->id);
    }
    if($request->order_status){
      $ticket = Ticket::whereHas('statuses',function($query) use ($request){
        $query->where('name','LIKE','%'.$request->order_status.'%')->where('created_by',Auth::user()->id);
      });
    }


    $total = $ticket->count();
    $totalFilter = $total;
    $ticket = $ticket->skip($start)->take($rowPerPage);

    $ticket = $ticket->orderBy($columnName,$columnSortOrder);
    if(!empty($searchValue)){
      $ticket = $ticket->where('reason', 'like', '%' .$searchValue. '%');
      $ticket = $ticket->orWhere('description', 'like', '%' .$searchValue. '%');
  }
    // Fetch data
    $tickets = $ticket->get();
    if (!empty($tickets)) {

      foreach ($tickets as $ticket) {
        // $nestedData['id'] = $site->id;
        $nestedData['id'] = $ticket->id;
        $nestedData['subject'] = $ticket->subject;
        $nestedData['description'] = $ticket->description;
        $nestedData['type'] = $ticket->type->name;
        $nestedData['status'] = $ticket->statuses->last()->name;
        $nestedData['assigned_to'] = $ticket->assignee->displayName();
        $nestedData['action'] = '<a class="btn btn-primary btn-sm mx-2" href="' .
        route('authenticated.user.tickets.show', $ticket->id) . '">View</a>'.
        '<button class="btn btn-danger btn-sm delete-record" data-id="' . $ticket->id . '">Delete</button>';
        $data[] = $nestedData;
      }
    }
    // dd($data);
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

// dd($request->all());

      $images = $request->file('ticket_image');

    $auth_user = Auth::user();
    $status_id = TicketStatus::getOpenTicketStatus()->id;

    $ticketData = [
      'ticket_type_id' => $request->ticket_type_id,
      'subject' => $request->subject,
      'description' => $request->description,
      'assigned_to' => User::getSupportUser()->id,
      'created_by' => $auth_user->id,
    ];

    $ticket = Ticket::ticketCreate($ticketData,$status_id,$images);
    if (!$ticket instanceof Ticket) {
      return redirect()->back()->withInput()->with('error', 'Failed to create ticket');
    }

    $auth_user->notify(new TicketNotifications($ticket));
    $admin = User::where('current_role', User::ADMIN)->first();
    $admin->notify(new AdminTicketCreateNotifications($ticket->with('creator')->find($ticket->id)));
    return response()->json("Created");
  }

  /**
   * Display the specified resource.
   */
  public function show(Request $request, string $id)
  {
    $ticket = Ticket::with(['type', 'statuses', 'creator', 'assignee'])->where('id', $id)->first();
    $attachments = Ticket::with('attachments')->find($ticket->id);
    $comments = TicketComment::with('users')->with('attachments')->where('ticket_id', $ticket->id)->orderBy('created_at','DESC')->get();

    return view('content.registered-user.tickets.show',[
      'ticket'=>$ticket,
      'attachments' => $attachments,
      'comments' => $comments,
  ]);
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $ticket)
  {
    $ticket = Ticket::where('id', $ticket)->get();
    dd($ticket->all());
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
    //
  }
  public function destroy(string $id)
  {
    $ticket = Ticket::where('id', $id)->delete();
  }
}

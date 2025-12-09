<?php

namespace App\Http\Controllers\Admin\General;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketRequest;
use App\Models\Comment;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketStatus;
use App\Models\TicketType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use function PHPUnit\Framework\returnCallback;

class AdminTicketController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function ticketmanagement()
    {
      $ticket_types = DB::table('types')
        ->where('typeable', TicketType::TYPEABLE)->get();
      $ticket_status = DB::table('types')
      ->where('typeable',TicketStatus::TYPEABLE)->get();
      $user  =  Auth::user();
      $usertype =  strtolower($user->current_role);
      return view('content.admin.tickets.index',
      [
        'ticket_types' => $ticket_types,
        'usertype' => $usertype,
        'ticket_status' => $ticket_status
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

      $ticket = Ticket::with(['type', 'statuses', 'creator', 'assignee']);

      if($request->subject){
        $ticket = Ticket::where('subject','LIKE','%'.$request->subject.'%');
      }
      if($request->description){
        $ticket = Ticket::where('description','LIKE','%'.$request->description.'%');
      }
      if($request->ticket_type){
        $ticket = Ticket::where('ticket_type_id',$request->ticket_type);
      }
      if($request->order_status){
        $ticket = Ticket::whereHas('statuses',function($query) use ($request){
          $query->where('name','LIKE','%'.$request->order_status.'%');
        });
      }
    //   if ($request->user_type) {
    //     if ($request->user_type == 'seller') {
    //         $ticket = Ticket::whereHas('user', function ($query) use ($request) {
    //             $query->where('current_role', 'LIKE', '%' . $request->user_type . '%');
    //         });
    //     } elseif ($request->user_type == 'buyer') {
    //         $ticket = Ticket::whereHas('user', function ($query) use ($request) {
    //             $query->where('current_role', 'LIKE', '%' . $request->user_type . '%');
    //         });
    //     }
    // }


    $total = $ticket->count();
    $totalFilter = $total;
    $ticket = $ticket->offset($start)->limit($rowPerPage);

    $ticket = $ticket->orderBy($columnName,$columnSortOrder);
    if(!empty($searchValue)){
      $ticket = $ticket->where('reason', 'like', '%' .$searchValue. '%');
      $ticket = $ticket->orWhere('description', 'like', '%' .$searchValue. '%');
  }
      // Fetch data
      if ($request->show_trash_tickets == 1) {
        $tickets = $ticket->orderBy('created_at','ASC')->withTrashed()->get();
     }else{
      $tickets =  $ticket->orderBy('created_at','asc')->get();
     }
      // $tickets = $ticket->get();
      if (!empty($tickets)) {

        foreach ($tickets as $ticket) {
          // $nestedData['id'] = $site->id;
          $nestedData['id'] = $ticket->id;
          $nestedData['subject'] = $ticket->deleted_at ? '<strong class="text-danger">' . $ticket->subject . '</strong> <br><small class="text-danger">Ticket is deleted by creator' : $ticket->subject;
          $nestedData['description'] = $ticket->description;
          $nestedData['type'] = $ticket->type->name;
          $nestedData['status'] = $ticket->statuses->last()->name;
          $nestedData['assigned_to'] = $ticket->assignee->displayName();
          $nestedData['action'] = '<a class="btn btn-primary btn-sm mx-2" href="' .
          route('authenticated.admin.general.tickets.show', $ticket->id) . '">View</a>';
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
//   public function index(Request $request)
// {
//     $columns = ['id', 'subject', 'description', 'type', 'status', 'assigned_to'];

//     $totalData = Ticket::count();
//     $totalFiltered = $totalData;

//     $limit = $request->input('length');
//     $start = $request->input('start');
//     $order = $columns[$request->input('order.0.column')];
//     $dir = $request->input('order.0.dir');

//     if (empty($request->input('search.value'))) {
//         $tickets = Ticket::offset($start)
//             ->limit($limit)
//             ->orderBy($order, $dir)
//             ->get();
//     } else {
//         $search = $request->input('search.value');

//         $tickets = Ticket::where('subject', 'LIKE', "%{$search}%")
//             ->orWhere('description', 'LIKE', "%{$search}%")
//             ->orWhere('type', 'LIKE', "%{$search}%")
//             ->orWhere('status', 'LIKE', "%{$search}%")
//             ->orWhere('assigned_to', 'LIKE', "%{$search}%")
//             ->offset($start)
//             ->limit($limit)
//             ->orderBy($order, $dir)
//             ->get();

//         $totalFiltered = Ticket::where('subject', 'LIKE', "%{$search}%")
//             ->orWhere('description', 'LIKE', "%{$search}%")
//             ->orWhere('type', 'LIKE', "%{$search}%")
//             ->orWhere('status', 'LIKE', "%{$search}%")
//             ->orWhere('assigned_to', 'LIKE', "%{$search}%")
//             ->count();
//     }

//     $data = [];
//     if (!empty($tickets)) {
//         foreach ($tickets as $ticket) {
//             $nestedData['id'] = $ticket->id;
//             $nestedData['subject'] = $ticket->deleted_at ? '<strong class="text-danger">' . $ticket->subject . '</strong>' : $ticket->subject;
//             $nestedData['description'] = $ticket->description;
//             $nestedData['type'] = $ticket->type;
//             $nestedData['status'] = $ticket->status;
//             $nestedData['assigned_to'] = $ticket->assigned_to;
//             $nestedData['action'] = '<button class="btn btn-primary">Action</button>';
//             $data[] = $nestedData;
//         }
//     }

//     $json_data = [
//         "draw"            => intval($request->input('draw')),
//         "recordsTotal"    => intval($totalData),
//         "recordsFiltered" => intval($totalFiltered),
//         "data"            => $data
//     ];

//     return response()->json($json_data);
// }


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
    public function store(TicketRequest $request)
    {

        $ticket = new Ticket();
        $ticket->type_id = $request->type_id;
        $ticket->status_id = 1;
        $ticket->description= $request->description;
        $ticket->resolved_at = now();
        $ticket->assigned_to = Auth::id();
        $ticket->created_by = Auth::id();
        $ticket->save();
        if($ticket){
            return redirect()->back()->with('status','Ticket Added Successfully');
        }

    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request,string $id)
    {
      $ticket = Ticket::with(['type', 'statuses', 'creator', 'assignee'])->where('id', $id)->first();
      $attachments = Ticket::with('attachments')->find($ticket->id);
      $comments = TicketComment::where('ticket_id', $ticket->id)->orderBy('created_at', 'DESC')->get();
     $ticketstatus = TicketStatus::getTicketStatus();
      return view('content.admin.tickets.show',[
        'ticket'=>$ticket,
        'attachments' => $attachments,
        'comments' => $comments,
        'ticketstatus' => $ticketstatus
      ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $ticket)
    {
        $ticket = Ticket::where('id',$ticket)->get();
        dd($ticket->all());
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
    // public function destroy($ticket)
    // {

    //     $ticket = Ticket::findOrFail($ticket);
    //     $ticket->delete();
    //     return redirect()->back()->with('delete', 'Ticket Deleted Successfully');
    // }

    public function delete($id)  {
            $ticket = Ticket::findOrFail($id);
            $ticket->delete();
            return redirect()->back()->with('delete', 'Ticket Deleted Successfully');

    }
}

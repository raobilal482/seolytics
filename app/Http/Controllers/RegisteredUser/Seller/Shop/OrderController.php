<?php

namespace App\Http\Controllers\RegisteredUser\Seller\Shop;

use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderDispute;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\User;
use App\Notifications\OrderStatusNotifications;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Digikraaft\ReviewRating\Models\Review;
use Exception;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
  public function OrderManagement()
  {
    if (!$this->authorize('view-order')) {
      abort(403);
    }
    $order = Order::with('OrderItems')->with('statuses')->with('buyer')->with('seller')->get();
    $order_status = OrderStatus::where('typeable', OrderStatus::TYPEABLE)->whereNotIn('slug', [
      OrderStatus::SLUG_PREFIX . 'order_accept',
      OrderStatus::SLUG_PREFIX . 'buyer_delivery_accept',
      OrderStatus::SLUG_PREFIX . 'order_refunded',
      OrderStatus::SLUG_PREFIX . 'order_cancelled',
    ])->get();
    $min_price_order = OrderItem::min('price_without_admin_percentage');
    $max_price_order = OrderItem::max('price_without_admin_percentage');
    return view('content.registered-user.seller.orders.index', [
      'orders' => $order,
      'min_price_order' => $min_price_order,
      'max_price_order' => $max_price_order,
      'order_status' => $order_status
    ]);
  }
  public function index(Request $request)
  {


    if (!$this->authorize('view-order')) {
      abort(403);
    }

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
    $order = Order::where('seller_id', Auth::user()->id)->with('OrderItems')->with('statuses')->with('buyer')->with('seller');

    if ($request->order_status) {
      $order = $order->whereHas('statuses', function ($query) use ($request) {
        $query->where('status_id', $request->order_status);
      });
    }

    if ($request->price) {
      $order = $order->whereHas('OrderItems', function ($query) use ($request) {
        $query->whereBetween('price_without_admin_percentage', [$request->price, OrderItem::max('price_without_admin_percentage')]);
      });
    }

    if ($request->created_at) {
      $createdAt = Carbon::createFromFormat($request->created_at, $request->created_at)->format('Y-m-d');
      $order = $order->whereDate('created_at', $createdAt);
    }

    $total = $order->count();
    $totalFilter = $total;
    $order = $order->skip($start)->take($rowPerPage);
    $order = $order->orderBy($columnName, $columnSortOrder);

    if (!empty($searchValue)) {
      $order = $order->where('id', 'like', '%' . $searchValue . '%');
      $order = $order->orWhere('total_items_price', 'like', '%' . $searchValue . '%');
      // $order = $order->orWhere('status', 'like', '%' .$searchValue. '%');
    }


    $orders = $order->with('OrderItems')->get();
    // dd($order);
    if (!empty($orders)) {
      foreach ($orders as $order) {
        // return $orders;
        try {
          // Initialize nested data array
          $nestedData = [];
          // Populate nested data
          $nestedData['id'] = $order->id;
          $nestedData['order_placed_at'] = $order->created_at->format('Y-m-d');
          // Accessing the last OrderItem's price_without_admin_percentage safely
          if (!empty($order->OrderItems) && $order->OrderItems->last() !== null) {
            $nestedData['total_price'] = $order->OrderItems->last()->price_without_admin_percentage;
          } else {
            throw new Exception('OrderItem or price_without_admin_percentage is null');
          }
          $nestedData['status'] = $order->statuses->last()->name;
          $nestedData['action'] = '<a class="btn btn-primary btn-sm" href="' .
            route('authenticated.user.seller.orders.show', $order->id) . '">View</a>';
          $data[] = $nestedData;
        } catch (Exception $e) {
          // Log the error
          // Log::debug('Error processing order ID: ' . $order->id . ' - ' . $e->getMessage());
        }
      }
    }
    // dd($data);
    if ($data) {
      return response()->json([
        'draw' => intval($data),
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
  public function create(Request $request)
  {
    dd($request->all());
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    $order = Order::orderStatus($request);
    return redirect()->back()->with('status', 'Order status updated');
  }



  /**
   * Display the specified resource.
   */
  public function show(Order $order)
  {
    if (!$this->authorize('view-order')) {
      abort(403);
    }
    $attachments = Order::with('attachments')->find($order->id);
    $orderstatus = OrderStatus::where('typeable', OrderStatus::TYPEABLE)->whereNotIn('slug', [
      OrderStatus::SLUG_PREFIX . 'order_accept',
      OrderStatus::SLUG_PREFIX . 'buyer_delivery_accept',
      OrderStatus::SLUG_PREFIX . 'order_refunded',
      OrderStatus::SLUG_PREFIX . 'order_cancelled',
    ])->get();
    // dd($orderstatus);
    $latestStatus = $order->last_status();
    // dd(OrderStatus::get_accept_status());
    $order_placed_id = OrderStatus::get_placed_status()->id;
    $seller_confirmed_id = OrderStatus::get_seller_confirmed_status()->id;
    $order_delivered_id = OrderStatus::get_delivery_status()->id;
    $accept_id = OrderStatus::get_accept_status()->id;
    $processing_id = OrderStatus::get_processing_status()->id;
    $delivery_id = OrderStatus::get_delivery_status()->id;
    $buyer_delivery_id = OrderStatus::get_buyer_delivery_accept_status()->id;
    $completed_id = OrderStatus::get_completed_status()->id;
    $order_palaced_time = Helpers::formatDateTime($order->created_at);
    $orderdispute = OrderDispute::where('order_id', $order->id)->first();

    // $orderdisputestatus = $orderdispute->with('dispute_statuses')->find($order->id)->dispute_statuses->last()->name;
    $orderdisputestatus = null;


    $buyer_orders = Auth::user()->seller_orders()->where('id', $order->id)->first();
    $reviews = null;
    if (!empty($buyer_orders->reviews)) {
      $reviews = Auth::user()->seller_orders()->where('id', $order->id)->first()->reviews;
    }
    // dump($reviews);
    // $reviews = Auth::user()->seller_orders()->where('id',$order->id)->reviews;
    // dd($reviews);
    return view('content.registered-user.seller.orders.show', [
      'order' => $order,
      'latestStatus' => $latestStatus,
      'order_placed_id' => $order_placed_id,
      'seller_confirmed_id' => $seller_confirmed_id,
      'accept_id' => $accept_id,
      'processing_id' => $processing_id,
      'order_delivered_id' => $order_delivered_id,
      'order_palaced_time' => $order_palaced_time,
      'orderstatus' => $orderstatus,
      'delivery_id' => $delivery_id,
      'buyer_delivery_id' => $buyer_delivery_id,
      'completed_id' => $completed_id,
      'reviews' => $reviews,
      'orderdispute' => $orderdispute,
      'orderdisputestatus' => $orderdisputestatus,
      'attachments' => $attachments

    ]);
  }
  public function status(Order $order, Request $request)
  {
    if (!$this->authorize('update-order')) {
      abort(403);
    }
    $seller = auth()->user();
    $order->article_links = $request->article_links;
    $order->save();
    $order->statuses()->attach($request->order_status, ['user_id' => $seller->id]);
    // $seller->notify(new OrderStatusNotifications($order, $order->statuses()->latest()->first()->name));
    // $order->buyer->notify(new OrderStatusNotifications($order, $order->statuses()->latest()->first()->name));
    return redirect()->back()->with('status', 'Order status updated');
  }
  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    dd('edit');
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, string $id)
  {
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    dd('destroy');
  }
  public function delete()
  {
    dd('delete');
  }
}

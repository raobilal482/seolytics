<?php

namespace App\Http\Controllers\RegisteredUser\Buyer\Shop;

use AKCybex\JazzCash\Facades\JazzCash;
use App\Events\AdminOrderPlaceEvent;
use App\Events\BuyerOrderPlaceEvent;
use App\Events\SellerOrderPlaceEvent;
use App\Helpers\Helpers;
use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Models\Attachment;
use App\Models\AccountConfig;
use App\Models\AccountType;
use App\Models\DisputeStatus;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderDispute;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\Site;
use App\Models\User;
use App\Notifications\AdminOrderNotifiations;
use App\Notifications\AdminOrderNotifications0;
use App\Notifications\BuyerOrderNotifications;
use App\Notifications\orderNotification;
use App\Notifications\OrderNotifications;
use App\Notifications\OrderStatusNotifications;
use App\Notifications\SellerOrderNotifications;
use App\Payment\PaypalHandler;
use App\Payment\StripeHandler;
use Carbon\Carbon;
use Database\Seeders\OrderDisputeStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use PhpCsFixer\Fixer\Operator\LongToShorthandOperatorFixer;
use Stripe;
use Stripe\Exception\CardException;
use Stripe\StripeClient;
use Digikraaft\ReviewRating\Models\Review;
use Exception;
use Illuminate\Support\Facades\Broadcast;

use function Laravel\Prompts\error;

class OrderController extends Controller
{

  public function OrderManagement()
  {
    if (!$this->authorize('view-order')) {
      abort(403);
    }
    $order = Order::with('OrderItems')->with('statuses')->with('buyer')->with('seller')->get();
    $order_status = OrderStatus::where('typeable', OrderStatus::TYPEABLE)->whereIn('slug',[
      // OrderStatus::SLUG_PREFIX . 'order_accept',
      OrderStatus::SLUG_PREFIX . 'buyer_delivery_accept',
      OrderStatus::SLUG_PREFIX . 'order_refunded',
      // OrderStatus::SLUG_PREFIX . 'order_cancelled',
    ])->get();
    $min_price_order = OrderItem::min('price_with_admin_percentage');
    $max_price_order = OrderItem::max('price_with_admin_percentage');

    return view('content.registered-user.buyer.orders.index', [
      'orders' => $order,
      'min_price_order' => $min_price_order,
      'max_price_order' => $max_price_order,
      'order_status' => $order_status,

    ]);
  }
  public function index(Request $request)
  {
    if (!$this->authorize('view-order')) {
      abort(403);
    }
    $columns= [
      // columns according to JSON
     1 => 'id',
     2 => 'id',
     3 => 'order_placed_at',
     4 => 'total_price',
     5 => 'status',
     6 => 'action',
    ];

    $data = [];
    $order = Order::where('buyer_id',Auth::user()->id)->with('OrderItems')->with('statuses')->with('buyer')->with('seller');

    if ($request->order_status) {
      $order = $order->whereHas('statuses', function ($query) use ($request) {
        $query->where('status_id', $request->order_status);
      });
    }

    if ($request->price) {
      $order = $order->whereHas('OrderItems', function ($query) use ($request) {
        $query->whereBetween('price_with_admin_percentage', [$request->price, OrderItem::max('price_with_admin_percentage')]);
      });
    }

    if ($request->created_at) {
      $createdAt = Carbon::createFromFormat($request->created_at, $request->created_at)->format('Y-m-d');
      $order = $order->whereDate('created_at', $createdAt);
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

    $total = $order->count();
    $totalFilter = $total;
    $order = $order->skip($start)->take($rowPerPage);
    $order = $order->orderBy($columnName,$columnSortOrder);

    if(!empty($searchValue)){
      $order = $order->where('id', 'like', '%' .$searchValue. '%');
      $order = $order->orWhere('total_items_price', 'like', '%' .$searchValue. '%');
      // $order = $order->orWhere('status', 'like', '%' .$searchValue. '%');
    }

    $orders = $order->get();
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
            $nestedData['total_price'] = $order->OrderItems->last()->price_with_admin_percentage;
          } else {
            throw new Exception('OrderItem or price_with_admin_percentage is null');
          }
          $nestedData['status'] = $order->statuses->last()->name;
          $nestedData['action'] = '<a class="btn btn-primary btn-sm" href="' .
            route('authenticated.user.buyer.orders.show', $order->id) . '">View</a>';
          $data[] = $nestedData;
        } catch (Exception $e) {
          // Log the error
          // Log::debug('Error processing order ID: ' . $order->id . ' - ' . $e->getMessage());
        }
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
    }  else {
      return response()->json([
        'message' => 'Internal Server Error',
        'code' => 500,
        'data' => [],
      ]);
    }
  }



  /**
   * Display the specified resource.
   */
  public function show(Order $order)
  {
    if (!$this->authorize('view-order')) {
      abort(403);
    }
    // return Attachment::all();
    $attachments = Order::with('attachments')->find($order->id);
    $orderstatus = OrderStatus::where('typeable', OrderStatus::TYPEABLE)->whereIn('slug',[
      // OrderStatus::SLUG_PREFIX . 'order_accept',
      OrderStatus::SLUG_PREFIX . 'buyer_delivery_accept',
      OrderStatus::SLUG_PREFIX . 'order_refunded',
      // OrderStatus::SLUG_PREFIX . 'order_cancelled',
    ])->get();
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
    $orderdisputestatus = null;
    if ($orderdispute) {
      $orderdisputestatus = $orderdispute->dispute_statuses->last()->name ?? null;
    }

    // $review = Review::where('order_id',$order->id)->first();

    $buyer_orders = Auth::user()->buyer_orders()->where('id', $order->id)->first();
    $reviews=null;
    if(!empty($buyer_orders->reviews)){
      $reviews = Auth::user()->buyer_orders()->where('id', $order->id)->first()->reviews;
    }
    // dump('sfd');
    // dd($reviews);
    return view('content.registered-user.buyer.orders.show', [
      'order' => $order,
      'latestStatus' => $latestStatus,
      'order_placed_id'=> $order_placed_id,
      'seller_confirmed_id'=> $seller_confirmed_id,
      'accept_id' => $accept_id,
      'processing_id' => $processing_id,
      'order_delivered_id' => $order_delivered_id,
      'order_palaced_time' => $order_palaced_time,
      'orderstatus' => $orderstatus,
      'delivery_id' => $delivery_id,
      'buyer_delivery_id' => $buyer_delivery_id,
      'completed_id' => $completed_id,
      'attachments' => $attachments,
      'reviews' => $reviews,
      'orderdispute' => $orderdispute,
      'orderdisputestatus' => $orderdisputestatus
    ]);
  }

  /**
   * Show the form for creating a new resource.
  */
  public function create()
  {
    abort(404);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(OrderRequest $request)
  {
// dd($request->all());
    if (!$this->authorize('create-order')) {
      abort(403);
    }

    if (!$request->has('links_file')) {
      $files = null;
    } else {
      $files = $request->file('links_file');
    }

    $siteinfo = Site::findOrFail($request->site_id);
    $keywords = $request->keywords;
    $url = $request->url;
    $price_with_admin_percentage = $request->price_with_admin_percentage;
    $price_without_admin_percentage = $request->price_without_admin_percentage;
    $site_article_included = $request->site_article_included;
    $docs_url = $request->docs_url;


    $buyer = auth()->user();
    $orderData =  [
      'additional_description' => $request->additonal_info,
      'seller_id' => $siteinfo->seller_id,
      'buyer_id' => Auth::id(),
      'payment_id' => $request->payment_id,
    ];


    try {
      $account_config = AccountConfig::findOrfail($request->payment_id);
      $method = AccountType::getDefaultDataArr();
      // dump($account_config);
      // dump($method);

    } catch (\Throwable $e) {
      Log::info('Error', [$e]);
    }

    if ($account_config->account_type->name == $method['accounttype_stripe']) {

      $stripe = new StripeHandler();
      $charge = $stripe->createCharge($request->stripeToken, $request->price_with_admin_percentage);
      // dd($charge);
      if (!empty($charge) && $charge['status'] == 'succeeded') {
        $orderData = array_merge($orderData, [
          'request' => json_encode($request->all()),
          'response' => json_encode($charge),
          // 'payment_id' => $request->payment_id
        ]);
      } else {
        Log::debug('Stripe Error', [$charge]);
      }
    } else if ($account_config->account_type->name == $method['accounttype_paypal']) {
      // dd($request->all());
      $paypal = new PayPalHandler($request->payment_id);
      $paypal->accessTokenPaypal();
      $response = $paypal->createOrderPaypal($request->price_with_admin_percentage);
      $orderData = array_merge($orderData, [
        'request' => json_encode($request->all()),
        'response' => json_encode($response),
        // 'payment_id' => $request->payment_id
      ]);
    }
    // else if($account_config->account_type->name==$method['accounttype_jazzcash']){
    //   // dd('fds');
    //   // $jazzcash = \AKCybex\JazzCash\Facades\JazzCash::response();
    //   // Log::error('Error JZ',[$jazzcash]);
    //   // if ($jazzcash->code() == 000) {
    //   //     $order = $jazzcash->order();
    //   //     Log::debug('message From Order JazzCash Successfully',[$order]);
    //   //     $orderData = array_merge($orderData, [
    //   //       'request' => json_encode($request->all()),
    //   //       'response' => json_encode($order),
    //   //       // 'payment_id' => $request->payment_id
    //   //     ]);

    //   // } else {
    //   //     $error = $jazzcash->message();
    //   //     Log::debug('message Error Jazzcash===> ',[$error]);

    //   // }
    //   try{
    //   $object = Order::orderCreate($orderData, $siteinfo,$files);
    //   $seller = User::find($siteinfo->seller_id);
    //   $seller->notify(new SellerOrderNotifications);
    //   $buyer->notify(new BuyerOrderNotifications);
    //   if (!$object instanceof Order) {
    //     return back()->with('error', 'Something went wrong while placing order');
    //   }
    // }catch(\Throwable $e){
    //   Log::info('Error Creating Order',[$e->getMessage()]);
    // }
    // $admin = User::where('current_role', User::ADMIN)->first();
    // $admin->notify(new AdminOrderNotifiations);
    // return redirect()->route('authenticated.user.buyer.jazz.payment',[
    //     'order'=>$object,
    //     'site'=>$siteinfo
    // ]);

    // }
    else {
    }

    try {

      $object = Order::orderCreate($orderData, $siteinfo,$keywords,$url,$docs_url,$files,$price_with_admin_percentage,
      $price_without_admin_percentage,$site_article_included);
      $totalprice = $object->OrderItems()->sum('price_with_admin_percentage');
      $object->total_items_price = $totalprice;
      $object->save();
      if (!$object instanceof Order) {
        return back()->with('error', 'Something went wrong while placing order');
      }
    } catch (\Throwable $e) {
      Log::info('Error Creating Order', [$e->getMessage()]);
    }
    $seller = User::find($siteinfo->seller_id);

    $seller->notify(new SellerOrderNotifications($object));
    $object->buyer->notify(new BuyerOrderNotifications($object));
    $admin = User::where('current_role', User::ADMIN)->first();
    $admin->notify(new AdminOrderNotifiations($object,$buyer,$seller));

    return redirect()->back()->with('success', 'Congratulations! Your order has been placed');
  }
  public function status(Order $order, Request $request)
  {
    if (!$this->authorize('update-order')) {
      abort(403);
    }
    $buyer = auth()->user();
    // dd($order->last_status()->id);
    $order->statuses()->attach($request->order_status, ['user_id' => $buyer->id]);
    $lastStatus = $order->statuses()->latest()->first()->name;
    $previousStatus =$order->statuses()->latest()->skip(1)->first()->name;

    $accept_order_status_id = OrderStatus::where('slug',OrderStatus::SLUG_PREFIX.'buyer_delivery_accept')->first();
    // dump($accept_order_status_id->id);
    // dd(gettype(intval($request->order_status)));
    // dd(intval($request->order_status) == $accept_order_status_id->id);
    if(intval($request->order_status) == $accept_order_status_id->id){
      // dump('dsf');
      Log::debug("message");
      $order->is_eligible_withdrawal_amount = true;
      $order->save();
    }
    $buyer->notify(new OrderStatusNotifications($order, $lastStatus,$previousStatus));
    $order->seller->notify(new OrderStatusNotifications($order, $lastStatus,$previousStatus));
    return redirect()->back()->with('status', 'Order status updated');
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(string $id)
  {
    abort(404);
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
    abort(404);
  }

  // public function orderConfirmed(Order $order,Site $site){
  //     // dump($order);
  //     // dump($site);
  //     $data = \AKCybex\JazzCash\Facades\JazzCash::request()->setAmount($site->price)->setTransactionCurrency('USD')->toArray($site);
  //     return view('content.registered-user.buyer.orders.jazzcash-form',[
  //       'data'=>$data

  //     ]);
  // }

  // public function orderConfirmedJazz(Request $request)
  // {
  //   $jazzcash = \AKCybex\JazzCash\Facades\JazzCash::response();
  //   if ($jazzcash->code() == 000) {
  //       // Checkout form details you can get here
  //       $order = $jazzcash->order();
  //       Log::debug('Order JZ',[$order]);

  //       // ...
  //   } else {
  //       $error = $jazzcash->message();
  //      Log::info('Error',[$error]);
  //   }
  // }

}

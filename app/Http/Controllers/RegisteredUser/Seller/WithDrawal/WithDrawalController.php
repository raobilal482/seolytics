<?php

namespace App\Http\Controllers\RegisteredUser\Seller\WithDrawal;

use App\Http\Controllers\Controller;
use App\Models\Balance;
use App\Models\BalanceDeposit;
use App\Models\BalanceWithdraw;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatus;
use App\Models\PaymentTransaction;
use App\Models\User;
use App\Notifications\AdminApprovedAmmountSeller;
use App\Notifications\SellerPaymentWithdrawRequestNotifications;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class WithDrawalController extends Controller
{

  public function withDrawalManagement(): View
  {
    if (!$this->authorize('view-withdrawal')) {
      abort(403);
    }
    // $order = Order::where('seller_id', Auth::user()->id)->with('OrderItems')->with('statuses')->with('buyer')->with('seller')->get();
    $eligible_amount = 0;
    $requested_amount = 0;
    $received_amount = 0;
    $eligible_orders = Order::where([
      'seller_id' => Auth::user()->id,
      'is_eligible_withdrawal_amount' => true,
      'is_request_withdrawal_amount' => false,

    ])->whereHas('statuses', function ($query) {
      $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
    })->get();

    foreach ($eligible_orders as $eligible_order) {
      $eligible_amount += $eligible_order
        ->OrderItems()->sum('price_without_admin_percentage');
    }
    $requested_orders = Order::where([
      'seller_id' => Auth::user()->id,
      'is_eligible_withdrawal_amount' => true,
      'is_request_withdrawal_amount' => true,
      'is_sending_withdrawal_amount' => false

    ])->whereHas('statuses', function ($query) {
      $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
    })->get();
    foreach ($requested_orders as $requested_order) {
      $requested_amount += $requested_order
        ->OrderItems()->sum('price_without_admin_percentage');
    }

    $received_orders = Order::where([
      'seller_id' => Auth::user()->id,
      'is_eligible_withdrawal_amount' => true,
      'is_request_withdrawal_amount' => true,
      'is_sending_withdrawal_amount' => true
    ])->whereHas('statuses', function ($query) {
      $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
    })->get();
    foreach ($received_orders as $received_order) {
      $received_amount += $received_order
        ->OrderItems()->sum('price_without_admin_percentage');
    }


    $order_status = OrderStatus::where('typeable', OrderStatus::TYPEABLE)->whereNotIn('slug', [
      OrderStatus::SLUG_PREFIX . 'order_accept',
      OrderStatus::SLUG_PREFIX . 'buyer_delivery_accept',
      OrderStatus::SLUG_PREFIX . 'order_refunded',
      OrderStatus::SLUG_PREFIX . 'order_cancelled',
    ])->get();
    $min_price_order = OrderItem::min('price_with_admin_percentage');
    $max_price_order = OrderItem::max('price_with_admin_percentage');
    return view('content.registered-user.seller.withdrawal.index', [
      // 'orders' => $order,
      'min_price_order' => $min_price_order,
      'max_price_order' => $max_price_order,
      'order_status' => $order_status,
      'eligible_amount' => $eligible_amount,
      'requested_amount' => $requested_amount,
      'received_amount' => $received_amount,
      'balance' => Auth::user()->balance ? Auth::user()->balance->amount : 0 ,
    ]);
  }
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {

    // dd($request->input('order_status'));
    if (!$this->authorize('view-withdrawal')) {
      abort(403);
    }

    $data = [];

    // $payment_transaction = PaymentTransaction::where(
    //   'seller_id', Auth::user()->id,
    // );
    $order = Order::where([
      'seller_id' => Auth::user()->id,
      'is_eligible_withdrawal_amount' => true,
    ])->whereHas('statuses', function ($query) {
      $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
    });

    $count_query = clone $order;
    // $count_query = clone $payment_transaction;
    $totalData = $count_query->count();
    // dd($totalData);
    $totalFiltered = $totalData;

    // if ($request->order_status) {
    //   $order = $order->whereHas('statuses', function ($query) use ($request) {
    //     $query->where('status_id', $request->order_status);
    //   });
    // }

    // if ($request->price) {
    //   $order = $order->whereHas('OrderItems', function ($query) use ($request) {
    //     $query->whereBetween('price_with_admin_percentage', [$request->price, OrderItem::max('price_with_admin_percentage')]);
    //   });
    // }

    // if ($request->created_at) {
    //   $createdAt = Carbon::createFromFormat($request->created_at, $request->created_at)->format('Y-m-d');
    //   $order = $order->whereDate('created_at', $createdAt);
    // }


    $orders = $order->get();
    // if (empty($payment_transaction)) {
    //   $payment_transactions = $payment_transaction;
    // } else {
    //   $payment_transactions = $payment_transaction->get();
    // }
    // $payment_transactions = $payment_transaction->get();
    // dd($payment_transactions);
    // dd($orders);
    if (!empty($orders)) {


      foreach ($orders as $order) {
        // $nestedData['id'] = $site->id;
        $nestedData['id'] = $order->id;
        $nestedData['order_placed_at'] = $order->created_at->format('Y-m-d');
        $nestedData['total_price'] = $order->OrderItems->sum('price_without_admin_percentage');
        $nestedData['is_eligible_withdrawal_amount'] = $order->is_eligible_withdrawal_amount ? '<span class="badge  bg-label-primary">Eligible</span>' : '<span class="badge  bg-label-primary">Not Eligible</span>';
        $nestedData['is_request_withdrawal_amount'] = $order->is_request_withdrawal_amount ? '<span class="badge  bg-label-warning">Requested Amount</span>' : '<span class="badge  bg-label-warning">Not Requested </span>';
        $nestedData['is_sending_withdrawal_amount'] = $order->is_sending_withdrawal_amount ? '<span class="badge  bg-label-success">Approved by Admin</span>' : '<span class="badge  bg-label-danger">Not Approved</span>';
        $nestedData['status'] = $order->statuses->last()->name;
        $nestedData['action'] = '<a class="btn btn-primary btn-sm" href="' .
          route('authenticated.user.buyer.orders.show', $order->id) . '">View</a>';
        $data[] = $nestedData;
      }
    }

    // if($payment_transactions->isNotEmpty()){

    //       foreach ($payment_transactions as $transaction) {
    //         $nestedData['id'] = $transaction->id;
    //         $nestedData['amount'] = $transaction->amount;
    //         $nestedData['seller_id'] = $transaction->seller_id;
    //         $nestedData['order_id'] = $transaction->order_id;
    //         $nestedData['payment_id'] = $transaction->order_payment_id;
    //         $nestedData['is_approve'] = $transaction->is_approve;
    //         $nestedData['is_admin'] = $transaction->is_admin;
    //          $data[] = $nestedData;


    //       }
    // }

    if ($data) {
      return response()->json([
        'draw' => intval($request->input('draw')),
        'recordsTotal' => intval($totalData),
        'recordsFiltered' => intval($totalFiltered),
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
      // dd($request->amount);
      if(!$this->authorize('create-withdrawal')){
          abort(403);
      }
      $balance = Auth::user()->balance;
      $old_amount=$balance->amount;
      if($old_amount >= $request->amount){
          $balance->amount = $old_amount - $request->amount;
          $balance->save();

          BalanceWithdraw::create([
            "amount" => $request->amount,
            "user_id" => Auth::user()->id
          ]);
          return response()->json([
            "message" => "Your withDrawal amount is ".$request->amount,
            "status" => true,
            "amount" => $balance->amount
          ],201);

      }else{
        return response()->json([
          "message" => 'Your Balance is insufucient '.$request->amount,
          "status" => false,
          "amount" => $balance->amount
        ],201);
      }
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

  public function withDrawalRequestToAdmin(Request $request)
  {
    // dd($request->all());
    $seller_id = $request->seller_id;
    $eligible_orders = Order::where([
      'seller_id' => Auth::user()->id,
      'is_eligible_withdrawal_amount' => true,
      'is_request_withdrawal_amount' => false,
    ])->whereHas('statuses', function ($query) {
      $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
    })->update([
      'is_request_withdrawal_amount' => true
    ]);

    $orders = Order::where([
      'seller_id' => Auth::user()->id,
      'is_eligible_withdrawal_amount' => true,
      'is_request_withdrawal_amount' => true,
      'is_sending_withdrawal_amount' => false
    ])->whereHas('statuses', function ($query) {
      $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
    })->get();
    $user = Auth::user();
    $user->notify(new SellerPaymentWithdrawRequestNotifications($orders));

    if ($eligible_orders) {
      $users = User::role([User::ADMIN])->get();
      foreach ($users as $user) {
        $user->notify(new AdminApprovedAmmountSeller($seller_id, $user));
      }
    }
    return redirect()->back();
  }
  // public function adminApprovedAmmountSellerView(User $seller_id)
  // {

  //   if (!$this->authorize('view-role')) {
  //     abort(403);
  //   }

  //   return view('content.admin.payments.form',[
  //       'seller' => $seller_id
  //   ]);
  // }

  public function withdrawalHistory()
  {
    // dump(timezone_identifiers_list());
      return view('content.registered-user.seller.withdrawal.history');
  }

  public function withdrawalHistoryList(Request $request)
  {
    if (!$this->authorize('view-withdrawal')) {
      abort(403);
    }
    $data = [];
    $history = Auth::user()->withdrawals;

    $count_query = clone $history;
    $totalData = $count_query->count();
    $totalFiltered = $totalData;
    $histories = $history;


    if (!empty($histories)) {

      foreach ($histories as $history) {
        // $nestedData['id'] = $site->id;
        $nestedData['id'] = $history->id;
        $nestedData['amount'] = $history->amount;
        $nestedData['created_at'] = $history->created_at->format('M d, Y h:i');
        $data[] = $nestedData;
      }
    }


    if ($data) {
      return response()->json([
        'draw' => intval($request->input('draw')),
        'recordsTotal' => intval($totalData),
        'recordsFiltered' => intval($totalFiltered),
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
}

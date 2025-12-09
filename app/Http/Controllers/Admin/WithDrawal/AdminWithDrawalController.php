<?php

namespace App\Http\Controllers\Admin\WithDrawal;

use App\Http\Controllers\Controller;
use App\Models\Balance;
use App\Models\BalanceDeposit;
use App\Models\BalanceWithdraw;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminWithDrawalController extends Controller
{
    public function adminApprovedAmmountSellerManagement(User $seller_id): View
    {
      $requested_amount = 0;
      $requested_orders = Order::where([
        'seller_id' => $seller_id->id,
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

        return view('content.admin.payments.form',[
          'seller' => $seller_id,
          'requested_amount' => $requested_amount,

      ]);
    }

    public function index(Request $request, User $seller)
    {
          // dd($seller);
          if (!$this->authorize('view-withdrawal')) {
            abort(403);
          }

          $data = [];


          $order = Order::where([
            'seller_id' => $seller->id,
            'is_eligible_withdrawal_amount' => true,
            'is_request_withdrawal_amount' => true,
            'is_sending_withdrawal_amount' => false
          ])->whereHas('statuses', function ($query) {
            $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
          });

          $count_query = clone $order;

          $totalData = $count_query->count();

          $totalFiltered = $totalData;

          $orders = $order->get();

          if (!empty($orders)) {

            foreach ($orders as $order) {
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
    public function approvedAdminSellerPaymentVerify(Request $request)
    {
      $dev_admin = User::role(User::DEV_ADMIN)->first();
      $balance = $dev_admin->balance;

      $seller_id= User::findOrfail($request->seller_id);
      // if ($balance != null) {

        $approved_orders = Order::where([
          'seller_id' => $request->seller_id,
          'is_eligible_withdrawal_amount' => true,
          'is_request_withdrawal_amount' => true,
          'is_sending_withdrawal_amount' => false,
        ])->whereHas('statuses', function ($query) {
          $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
        })->update([
          'is_sending_withdrawal_amount' => true
        ]);
        $approved_amount = 0;
        if ($approved_orders) {
          $received_orders = Order::where([
            'seller_id' => $request->seller_id,
            'is_eligible_withdrawal_amount' => true,
            'is_request_withdrawal_amount' => true,
            'is_sending_withdrawal_amount' => true
          ])->whereHas('statuses', function ($query) {
            $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
          })->get();
          foreach ($received_orders as $received_order) {
            $approved_amount += $received_order
              ->OrderItems()->sum('price_without_admin_percentage');
          }
          // dd($received_orders);

          BalanceDeposit::create([
            'amount' => $approved_amount,
            'user_id' => $seller_id->id
          ]);

          Balance::updateOrCreate([
            'user_id' => $seller_id->id
          ], [
            'amount' => $seller_id->balance ? $seller_id->balance->amount + $approved_amount : $approved_amount
          ]);

          //Admin


          // $balance = Auth::user()->balance;
          // dd($balance);
          // if ($balance->amount >= $approved_amount) {
            // BalanceWithdraw::create([
            //   'amount' => $approved_amount,
            //   'user_id' => Auth::user()->id
            // ]);
            // $oldAmount = $balance->amount;
            // $balance->amount = $oldAmount - $approved_amount;
            // $balance->save();
          // }
          // else {
          //   Balance::updateOrCreate([
          //     'user_id' => Auth::user()->id
          //   ], [
          //     'amount' => User::checkAdminBalance() - $approved_amount
          //   ]);
          // }
        }
        return redirect()->route('authenticated.admin.dashboard')->with('success','Seller Amount Is Release.');
      // }else{

      //   return redirect()->route('authenticated.admin.dashboard')->with('error','Your Balance Is Insufuciant');
      // }

    }

}

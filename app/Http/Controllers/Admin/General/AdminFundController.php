<?php

namespace App\Http\Controllers\Admin\General;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class AdminFundController extends Controller
{

    public function fundHistoryManage(): View
    {
      return view('content.admin.funds.index',[]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      if (!$this->authorize('view-fund')) {
        abort(403);
      }

      $data = [];
      // $fund = Auth::user()->fund;
      $orders = Order::all();


      // if ($request->order_status) {
      //   $orders = $orders->whereHas('statuses', function ($query) use ($request) {
      //     $query->where('status_id', $request->order_status);
      //   });
      // }

      // if ($request->price) {
      //   $orders = $orders->whereHas('OrderItems', function ($query) use ($request) {
      //     $query->whereBetween('price', [$request->price, OrderItem::max('price')]);
      //   });
      // }

      if ($request->created_at) {
        $createdAt = Carbon::createFromFormat($request->created_at, $request->created_at)->format('Y-m-d');
        $orders = $orders->whereDate('created_at', $createdAt);
      }

      if (empty($orders)) {
        $orders = $orders;
      } else {
        $orders = $orders;
      }
      if (!empty($orders)) {
        foreach ($orders as $order) {
          $nestedData['id'] = $order->id;
          $nestedData['additional_description'] = $order->additional_description;
          $nestedData['total_items_price'] = $order->total_items_price;
          $nestedData['seller_id'] = $order->seller->displayName() ;
          $nestedData['buyer_id'] = $order->buyer->displayName();
          $nestedData['pay_for_seller'] = $order->OrderItems()->sum('price_without_admin_percentage');
          $nestedData['admin_profit'] = $order->OrderItems()->sum('price_with_admin_percentage') - $order->OrderItems()->sum('price_without_admin_percentage');
          $data[] = $nestedData;
        }
      }
      // dd($data);
      if ($data) {
        return response()->json([
          'draw' => intval($request->input('draw')),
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
        //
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

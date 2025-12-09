<?php

namespace App\Http\Controllers\RegisteredUser\Buyer\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuyerFundRequest;
use App\Models\Fund;
use App\Models\User;
use App\Notifications\AdminBuyerFundAddNotifications;
use App\Notifications\BuyerFundAddNotifications;
use App\Payment\StripeHandler;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FundController extends Controller
{
  public function FundManagement()
  {

    return view('content.registered-user.buyer.funds.index', []);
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
    $fund = Fund::where('user_id',Auth::user()->id);

    // if ($request->order_status) {
    //   $fund = $fund->whereHas('statuses', function ($query) use ($request) {
    //     $query->where('status_id', $request->order_status);
    //   });
    // }

    // if ($request->price) {
    //   $fund = $fund->whereHas('OrderItems', function ($query) use ($request) {
    //     $query->whereBetween('price', [$request->price, OrderItem::max('price')]);
    //   });
    // }

    if ($request->created_at) {
      $createdAt = Carbon::createFromFormat($request->created_at, $request->created_at)->format('Y-m-d');
      $fund = $fund->whereDate('created_at', $createdAt);
    }

    if(empty($fund)){
      $funds = $fund;
    }else{
      $funds = $fund->get();
    }
    if (!empty($funds)) {
      foreach ($funds as $fund) {
        $nestedData['id'] = $fund->id;
        $nestedData['type'] = $fund->type;
        $nestedData['amount'] = $fund->amount;
        // $nestedData['user_id'] = $fund->user->displayName();
        $nestedData['is_useable'] = $fund->is_useable ? 'Yes' : 'No';
        $nestedData['reference_id'] = $fund->reference_id;
        $nestedData['reference_type'] = $fund->reference_type;
        $data[] = $nestedData;
      }
    }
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


  public function create(): View
  {
    return view('content.registered-user.buyer.funds.form',[]);
  }
  public function store(Request $request)
  {
    // dd($request->all());
    if (!$this->authorize('create-fund')) {
      abort(403);
    }
     $data=[
        'type'=>$request->type,
        'amount' => $request->amount,
        'user_id' => Auth::user()->id,
        'is_useable' => $request->is_useable=='on' ? true : false,
        'reference_id' => $request->reference_id,
        'reference_type' => $request->reference_type
      ];

      $id = $request->id;
      // $input_request_fields['typeable'] = Category::TYPEABLE;
      if ($id) {
        if (!$this->authorize('update-fund')) {
          return response()->json(['message' => 'Unauthorized'], 403);
        }

        $role = Fund::updateFund($data, $id);
        if (!$role instanceof Fund) {
          return response()->json(['message' => 'Failed to update Fund']);
        }
        return response()->json('Updated');
      } else {
          if(empty(Auth::user()->fund)){

            if (!$this->authorize('create-fund')) {
                return response()->json(['message' => 'Unauthorized'], 403);
              }
              $stripe = new StripeHandler();
              $charge = $stripe->createCharge($request->stripeToken, $request->amount);
              Log::debug('$message',[$charge]);
              $category = Fund::createFund($data);
              if (!$category instanceof Fund) {

                return response()->json(['message' => 'Failed to create Fund']);

              }
              $admin = User::where('current_role', User::ADMIN)->first();
              $admin->notify(new AdminBuyerFundAddNotifications($category,$category->user));
              $category->user->notify(new BuyerFundAddNotifications($category));
              // dd($category);
              return redirect()->back()->with('success', 'Congratulations! Your Fund are added and your account is also verified');

        }else{
          // return response()->json('Already exit Funded');
          return redirect()->back()->with('success', 'You are already funded and don\'t again submit your funded ');

        }
      }

  }
}

<?php

namespace App\Http\Controllers\RegisteredUser\Seller\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuyerFundRequest;
use App\Models\AccountConfig;
use App\Models\AccountType;
use App\Models\Fund;
use App\Models\OrderItem;
use App\Models\SiteOwnershipType;
use App\Models\SiteType;
use App\Models\Type;
use App\Models\User;
use App\Payment\PayfastHandler;
use App\Payment\PaypalHandler;
use App\Payment\StripeHandler;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use PayFast\Auth as PayFastAuth;
use PayFast\PayFastPayment;

class FundController extends Controller
{

  public function FundManagement()
  {

    return view('content.registered-user.seller.funds.index', []);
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
    $fund = Fund::where('user_id', Auth::user()->id);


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

    if (empty($fund)) {
      $funds = $fund;
    } else {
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

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    $account_configs=AccountConfig::all();
    return view('content.registered-user.seller.funds.form', [
      'account_configs' => $account_configs
    ]);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(Request $request)
  {
    // dd($request->all());
    if (!$this->authorize('create-fund')) {
      abort(403);
    }
    $data = [
      'type' => $request->type,
      'amount' => $request->amount,
      'user_id' => Auth::user()->id,
      'is_useable' => $request->is_useable == 'on' ? true : false,
      'reference_id' => $request->reference_id,
      'reference_type' => $request->reference_type
    ];


    Log::debug('================ Start ============= ');
    Log::debug('Data:=-==> ',$data);
    Log::debug('Request:=-==> ',["Request" => $request->all()]);
    Log::debug('Funds Add or not ',["Fund=>  "=>Auth::user()->fund]);
    Log::debug('Funds Add or not ',["Okay Or Not Fund=>  "=> empty(Auth::user()->fund)]);

    // $id = $request->id;
    // $input_request_fields['typeable'] = Category::TYPEABLE;

    // if ($id) {
    //   if (!$this->authorize('update-fund')) {
    //     return response()->json(['message' => 'Unauthorized'], 403);
    //   }

    //   $role = Fund::updateFund($data, $id);
    //   if (!$role instanceof Fund) {
    //     return response()->json(['message' => 'Failed to update Fund']);
    //   }
    //   return response()->json('Updated');
    // } else {

    // $type = Type::where('slug', SiteOwnershipType::SLUG_PREFIX . 'contributer')->first();
    // $sites = Auth::user()->seller_sites()->where('site_ownership_type_id', $type->id);
      // dd($sites->get());
      $account_config = AccountConfig::findOrfail(1);
      $method = AccountType::getDefaultDataArr();

      Log::debug('Account',[
        "Account Config =>  "=> $account_config,
        "Method" => $method
      ]);


    if (empty(Auth::user()->fund)) {

      if (!$this->authorize('create-fund')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      // $stripe = new StripeHandler();
      // $charge = $stripe->createCharge($request->stripeToken, $request->amount);
      // Log::debug('$message', [$charge]);
      // if (!empty($sites->get())) {
      //   // $sites->update(['is_active'=>true]);
      // }

      Log::debug('Into Fund ');

      if ($account_config->account_type->name == $method['accounttype_stripe']) {

        $stripe = new StripeHandler();
        $charge = $stripe->createCharge($request->stripeToken, $request->amount);
        // dd($charge);
        Log::debug('Stripe Condition',$charge);
        $charge['status'] = false;
        if (!empty($charge) && $charge['status'] == 'succeeded') {
            Log::debug('Fund amount added into Stripe: ',[$charge]);

        } else {
          Log::debug('Stripe Error', [$charge]);
        }
      } else if ($account_config->account_type->name == $method['accounttype_paypal']) {
        $paypal = new PaypalHandler($request->payment_id);
        $paypal->accessTokenPaypal();
        $response = $paypal->createOrderPaypal($request->amount);
        Log::debug('Fund amount added into Paypal Account: ',[$response]);

      }else if($account_config->account_type->name == $method['accounttype_payfast']){
              $payfastdata = [
                  'amount' => $request->amount,
                  'item_name' => 'FundSeller#'.Auth::user()->id
              ];
              // create signature
              $signature         = PayFastAuth::generateSignature($data, '123456789asad');
              $payfastdata['signature'] = $signature;

              $payfast =new PayfastHandler($request->payment_id);
              $payfast->customPostRequest($payfastdata);
              // $payfast->customPayfastIntegrate($payfastdata);
              $category = Fund::createFund($data);
              return redirect()->back()->with('success', 'Congratulations! Your Fund are added into payfast and Your account is also verified');

      }else{

      }


      $fund = Fund::createFund($data);
      Log::debug('Fund',[$fund]);
      Log::debug('********************* End ********************** ');

      if (!$fund instanceof Fund) {
        return response()->json(['message' => 'Failed to create Fund']);
      }
      return redirect()->back()->with('success', 'Congratulations! Your Fund are added and Your account is also verified');
    } else {
      // return response()->json('Already exit Funded');
      return redirect()->back()->with('success', 'You are already funded and don\'t again submit your funded ');
    }
    // }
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

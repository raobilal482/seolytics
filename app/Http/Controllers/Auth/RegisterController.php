<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRegisterRequest;
use App\Models\User;
use App\Notifications\BuyerSignupNotifications;
use App\Notifications\SellerSignupNotifications;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
  /*
      |--------------------------------------------------------------------------
      | Register Controller
      |--------------------------------------------------------------------------
      |
      | This controller handles the registration of new users as well as their
      | validation and creation. By default this controller uses a trait to
      | provide this functionality without requiring any additional code.
      |
      */

  use RegistersUsers;

  /**
   * Where to redirect users after registration.
   *
   * @var string
   */
  protected $redirectTo = '';

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->middleware('guest');
  }

  /**
   * Show the application registration form.
   *
   * @return \Illuminate\View\View
   */
  public function showRegistrationForm()
  {
    $pageConfigs = ['myLayout' => 'blank'];
    return view('auth.register', ['pageConfigs' => $pageConfigs]);
  }

  public function register(UserRegisterRequest $request)
  {
    $input_request_fields = $request->all();
    $input_request_fields['current_role'] = $input_request_fields['register_type'];
    $input_request_fields['password'] = Hash::make($input_request_fields['password']);
    $user = User::createUser($input_request_fields);
    if (!$user instanceof User) {
      return redirect()->back()->withInput()->with('error', 'Failed to create user');
    }
    if ($input_request_fields['register_type'] == User::BUYER) {
    $user->notify(new BuyerSignupNotifications($user));
    }
    if ($input_request_fields['register_type'] == User::SELLER) {
      $user->notify(new SellerSignupNotifications($user));
    }

    return redirect()->back()->with('success', 'Registered succresfully, Please check your email for activation');
  }
}

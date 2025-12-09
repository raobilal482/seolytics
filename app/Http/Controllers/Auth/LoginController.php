<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
  /*
      |--------------------------------------------------------------------------
      | Login Controller
      |--------------------------------------------------------------------------
      |
      | This controller handles authenticating users for the application and
      | redirecting them to your home screen. The controller uses a trait
      | to conveniently provide its functionality to your applications.
      |
      */

  use AuthenticatesUsers;

  /**
   * Where to redirect users after login.
   *
   * @var string
   */
  // protected $redirectTo = '/home';

  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    $this->middleware('guest')->except('logout');
  }

  /**
   * Show the application's login form.
   *
   * @return \Illuminate\View\View
   */
  public function showLoginForm()
  {
    $pageConfigs = ['myLayout' => 'blank'];
    return view('auth.login', ['pageConfigs' => $pageConfigs]);
  }

  protected function authenticated(Request $request, $user)
  {
    if (!$user->status) {
      auth()->logout();
      return redirect()->route('login')->withErrors(['message' => 'Oops! Your account has been disabled. Please contact with admin']);
  }
    switch (true) {

      case $user->hasRole(User::SELLER):
        $redirect = 'authenticated.user.seller.dashboard';
        break;
      case $user->hasRole(User::BUYER):
        $redirect = 'authenticated.user.buyer.dashboard';
        break;
      default:
        $redirect = 'authenticated.admin.dashboard';
        break;
    }

    return redirect()->route($redirect);
  }
  // protected function sendFailedLoginResponse(Request $request)
  //   {
  //       throw ValidationException::withMessages([
  //           $this->username() => [trans('auth.failed')],
  //       ])->redirectTo($request->expectsJson() ? route('login') : route('login'))->withErrors(['message' => 'Your account has been disabled.']);
  //   }
}

<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RegisteredUserMiddleware
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next): Response
  {
    if (!Auth::User()->hasRole(User::SELLER) && !Auth::User()->hasRole(User::BUYER)) {

          // dump(url()->current() == route('authenticated.user.profile.profile.index'));
          // dd(Auth::User()->hasRole(User::DEV_ADMIN) && $request->getPathInfo()=="user/profile/profile");
          if(
            ((Auth::User()->hasRole(User::DEV_ADMIN)) && url()->current() == route('authenticated.user.profile.profile.index')) ||

            ((Auth::User()->hasRole(User::ADMIN)) && url()->current() == route('authenticated.user.profile.profile.index'))
            ){
            return $next($request);

          }
      return abort(403, 'Unauthorized action.');
    }
    return $next($request);
  }
}

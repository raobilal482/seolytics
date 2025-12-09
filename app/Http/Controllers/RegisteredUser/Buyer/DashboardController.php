<?php

namespace App\Http\Controllers\RegisteredUser\Buyer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
  public function index()
  {
    return view('content.registered-user.buyer.dashboard');
  }
}

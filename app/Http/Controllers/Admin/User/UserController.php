<?php

namespace App\Http\Controllers\Admin\User;

use Illuminate\Auth\Events\Registered;
use App\Http\Controllers\Controller;
use App\Http\Requests\UserRegisterRequest;
use App\Models\Notification;
use App\Models\Role;
use App\Models\User;
use App\Notifications\UserActiveNotification;
use App\Notifications\UserDisableNotification;
use App\OAuth\FacebookOAuth;
use App\OAuth\GoogleOauth;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Laravel\Socialite\Facades\Socialite;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
// use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class UserController extends Controller
{
  public function toggleStatus(Request $request)
  {
      $user = User::find($request->user_id);
      if ($user) {
          $user->status = $request->status;
          $user->save();
        if($user->status){
          $user->notify(new UserActiveNotification());
        }else{
          $user->notify(new UserDisableNotification());

        }
          return response()->json(['success' => true, 'message' => 'User status updated successfully.']);
      }

      return response()->json(['success' => false, 'message' => 'User not found.']);
  }


  public function fb_redirect(FacebookOAuth $facebook)
  {
    $url = $facebook->oauthRedirect();
    return redirect($url);
  }

  public function fb_callback(FacebookOAuth $facebook, Request $req)
  {

    $result = $facebook->oauthcallback($req);

    if ($result) {
      // toast('Facebook Account Added Successfully', 'success');
    } else {
      if (Session::has('oauth_code_error')) {
        // toast(Session::get('oauth_code_error'), 'error');
      } else {
        // toast("Something went wrong! Please Contact Your administrator", 'error');
      }
    }
    return redirect()->route('authenticated.admin.dashboard');
  }
  /**
   * Redirect to user-management view.
   *
   */
  public function firstrequest(GoogleOauth $google)
  {
    // dd($facebook);
    $url = $google->googleLogin();
    return redirect($url);
  }

  public function handleCallback(Request $request, GoogleOauth $google)
  {
    $token = $google->handleCallback($request);
    return redirect()->route('getuserdata', ['access_token' => $token]);
  }
  public function getuserdata(Request $request, GoogleOauth $google)
  {

    $info = $google->getUserInfo($request);
    return $info;
  }

  public function UserManagement()
  {
    $users = User::whereHas(
      'roles',
      function ($q) {
        $q->where('name', '!=', User::DEV_ADMIN);
      }
    );
    $user_roles = Role::all();
    $verified_users = clone $users;
    $non_verified_users = clone $users;
    $non_admin_users = clone $users;
    $userCount = $users->get()->count();
    // dd($userCount);
    $verified = $verified_users->whereNotNull('email_verified_at')->get()->count();
    $notVerified = $non_verified_users->whereNull('email_verified_at')->get()->count();
    $nonAdminUsers = $non_admin_users->whereHas(
      'roles',
      function ($q) {
        $q->where('name', '=', User::SELLER);
        $q->orWhere('name', '=', User::BUYER);
      }
    )->get()->count();
    $roles = Role::where('name', '!=', User::DEV_ADMIN)->get()->pluck('name');

    return view('content.admin.users.index', [
      'totalUser' => $userCount,
      'verified' => $verified,
      'notVerified' => $notVerified,
      'nonAdminUsers' => $nonAdminUsers,
      'roles' => $roles
    ]);
  }


  public function index(Request $request)
  {

    $data = [];
    $user = User::whereHas(
      'roles',
      function ($q) {
        $q->where('name', '!=', User::DEV_ADMIN);
      }
    );

    if ($request->user_role) {
      $user = $user->whereHas(
        'roles',
        function ($q) use ($request) {
          $q->where('name', $request->user_role);
        }
      );
    }

    if ($request->user_verified) {
      if ($request->user_verified == 'true') {
        $user = $user->whereNotNull('email_verified_at');
      } elseif ($request->user_verified == 'false') {
        $user = $user->whereNull('email_verified_at');
      }
    }
    $users = $user->get();
if (!empty($users)) {
    foreach ($users as $user) {
        // $nestedData['id'] = $site->id;
        $nestedData['id'] = $user->id;
        $nestedData['name'] = $user->displayName();
        $nestedData['email'] = $user->email;
        $nestedData['roles'] = $user->getRoleNames()->implode(',');

        $emailVerifiedIcon = $user->email_verified_at
            ? '<div class="d-flex justify-content-center"><i class="fas fa-check-circle text-success"></i></div>'
            : '<div class="d-flex justify-content-center"><i class="fas fa-times-circle text-danger"></i></div>';
        $nestedData['email_verified_at'] = $emailVerifiedIcon;

        if ($user->hasRole('admin')) {
            $statusSwitch = '<input type="checkbox" name="user_status" class="switch-input dt-input show_filters" data-user-id="' . $user->id . '" disabled>';
        } else {
            $statusSwitch = '<input type="checkbox" name="user_status" class="switch-input dt-input show_filters" data-user-id="' . $user->id . '" ' . ($user->status ? 'checked' : '') . '>';
        }

        $nestedData['status'] = '
            <label class="switch switch-primary">
                ' . $statusSwitch . '
                <span class="switch-toggle-slider"></span>
                <span class="switch-label">Active/Deactive User</span>
            </label>';

        $nestedData['action'] =
            '<div class="d-inline-block text-nowrap">' .
            '<button class="btn btn-sm btn-icon edit-record" data-id="' . $user->id .
            '" data-bs-toggle="offcanvas" data-bs-target="#offcanvasEditUser"><i class="bx bx-edit"></i></button>' .
            '<button class="btn btn-sm btn-icon delete-record" data-id="' . $user->id .
            '"><i class="bx bx-trash"></i></button>' .
            '<button class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>' .
            '<div class="dropdown-menu dropdown-menu-end m-0">' .
            '<a href="' .
            route('authenticated.admin.manage.users.show', $user->id) . '" class="dropdown-item">View</a>' .
            '</div>' .
            '</div>';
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
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    //
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(UserRegisterRequest $request)
  {

    $userID = $request->user_id;

    if ($userID) {
      if (!$this->authorize('update-user')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $input_request_fields = $request->all();
      if (isset($input_request_fields['password'])) {
        $input_request_fields['password'] = Hash::make($input_request_fields['password']);
      }
      if (isset($input_request_fields['register_type'])) {
        $input_request_fields['current_role'] = $input_request_fields['register_type'];
      }
      $user = User::updateUser($input_request_fields, $userID);
      if (!$user instanceof User) {
        return response()->json(['message' => 'Failed to create user']);
      }
      return response()->json('Updated');
    } else {
      if (!$this->authorize('create-user')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $input_request_fields = $request->all();
      $input_request_fields['current_role'] = $input_request_fields['register_type'];
      $input_request_fields['password'] = Hash::make($input_request_fields['password']);
      $user = User::createUser($input_request_fields);

      // event(new Registered($user));
      if (!$user instanceof User) {
        return response()->json(['message' => 'Failed to create user']);
      }
      return response()->json('Created');
    }
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show(Request $request, User $user)
  {
    $roles = Role::where('name', '!=', User::DEV_ADMIN)->get()->pluck('name');
    $notification =  Notification::where([
      'created_by' => $user->id,
      'created_for' => Auth::user()->id,

    ])
      ->where(function ($query) {
        $query->where('reference_type', 'seller_account_switch_request')
          ->orWhere('reference_type', 'buyer_account_switch_request');
      })
      ->get();
    $roless = $user->getRoleNames();
    return view('content.admin.users.show', [
      'user' => $user,
      'roles' => $roles,
      'notification' => $notification,
      'roles' => $roless
    ]);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    if (!$this->authorize('update-user')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $where = ['id' => $id];

    $users = User::where($where)->first();

    return response()->json($users);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
  {
    $user = User::find($id);

    $notification = Notification::where('id', $request->notification_id);
    $notification->update(['is_read' => Notification::READ]);
    if ($user) {
      $role = ($user->current_role == User::BUYER) ? User::SELLER : User::BUYER;
      $user->assignRole($role);
      return redirect()->back()->with('success', 'User role updated successfully');
    } else {
      return redirect()->route('authenticated.admin.manage.users.index')->with('error', 'User not found');
    }
  }


  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    if (!$this->authorize('delete-user')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $users = User::where('id', $id)->delete();
  }
}

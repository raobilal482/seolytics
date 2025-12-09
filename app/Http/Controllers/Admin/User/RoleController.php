<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
  /**
   * Display a listing of the resource.
   */
  public function index()
  {
    if (auth()->user()->hasRole(User::DEV_ADMIN)) {
      $roles = Role::query();
    } else {
      $roles = Role::where('name', '!=', User::DEV_ADMIN);
    }
    $roles = $roles->withCount('users')->get();
    if (auth()->user()->hasRole(User::DEV_ADMIN)) {
      $permissions = Permission::all();
    } else {
      $permissions = auth()->user()->getAllPermissions();
    }

    $permission_title = '';
    $permission_arr = array();
    foreach ($permissions as $permission) {
      $exploded = explode('-', $permission->name);
      if ($permission_title != $exploded[1]) {
        $permission_title = $exploded[1];
      }
      $permission_arr[$permission_title][] = $permission;
    }
    $checked = [];
    return view(
      'content.admin.roles.index',
      [
        'roles' => $roles,
        'permissions' => $permission_arr,
        'checked' => $checked
      ]
    );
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
    $roleID = $request->role_id;
    if ($roleID) {
      if (!$this->authorize('update-role')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $input_request_fields = $request->all();
      $role = Role::updateRole($input_request_fields, $roleID);
      if (!$role instanceof Role) {
        return response()->json(['message' => 'Failed to update role']);
      }
      return response()->json('Updated');
    } else {
      if (!$this->authorize('create-role')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $input_request_fields = $request->all();
      $role = Role::createRole($input_request_fields);
      if (!$role instanceof Role) {
        return response()->json(['message' => 'Failed to create role']);
      }
      return response()->json('Created');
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
    if (!$this->authorize('update-role')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $where = ['id' => $id];

    $role = Role::where($where)->first();
    $permission_arr = $role->permissions()->pluck('permission_id')->toArray();
    $data_arr = [
      'role' => $role,
      'permissions' => $permission_arr
    ];

    return response()->json($data_arr);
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
    if (!$this->authorize('delete-role')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $roles = Role::where('id', $id)->delete();
  }
}

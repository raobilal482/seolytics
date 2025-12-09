<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
  public function PermissionManagement()
  {
    if (!$this->authorize('view-permission')) {
      abort(403);
    }
    return view('content.admin.permissions.index');
  }
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $columns = [
      1 => 'id',
      2 => 'name',
      3 => 'assigned_to',
      4 => 'created_date',
    ];

    $search = [];

    $totalData = Permission::all()->count();

    $totalFiltered = $totalData;

    $limit = $request->input('length');
    $start = $request->input('start');
    $order = $columns[$request->input('order.0.column')];
    $dir = $request->input('order.0.dir');

    if (empty($request->input('search.value'))) {
      $permissions = Permission::offset($start)
        ->limit($limit)
        ->orderBy($order, $dir)
        ->get();
    } else {
      $search = $request->input('search.value');

      $permissions = Permission::where('id', 'LIKE', "%{$search}%")
        ->orWhere('name', 'LIKE', "%{$search}%")
        ->offset($start)
        ->limit($limit)
        ->orderBy($order, $dir)
        ->get();

      $totalFiltered = Permission::where('id', 'LIKE', "%{$search}%")
        ->orWhere('name', 'LIKE', "%{$search}%")
        ->count();
    }

    $data = [];

    if (!empty($permissions)) {
      // providing a dummy id instead of database ids
      $ids = $start;

      foreach ($permissions as $permission) {
        $nestedData['id'] = $permission->id;
        $nestedData['name'] = $permission->name;
        $nestedData['assigned_to'] = $permission->getRoleNames()->implode(',');
        $nestedData['created_date'] = $permission->created_at->format('d-m-Y');

        $data[] = $nestedData;
      }
    }

    if ($data) {
      return response()->json([
        'draw' => intval($request->input('draw')),
        'recordsTotal' => intval($totalData),
        'recordsFiltered' => intval($totalFiltered),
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
    $id = $request->id;
    if ($id) {
      if (!$this->authorize('update-permission')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $input_request_fields = $request->all();
      $role = Permission::updatePermission($input_request_fields, $id);
      if (!$role instanceof Permission) {
        return response()->json(['message' => 'Failed to update permission']);
      }
      return response()->json('Updated');
    } else {
      if (!$this->authorize('create-permission')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $input_request_fields = $request->all();
      $permission = Permission::createPermission($input_request_fields);
      if (!$permission instanceof Permission) {
        return response()->json(['message' => 'Failed to create permission']);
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
    if (!$this->authorize('update-permission')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $where = ['id' => $id];

    $role = Permission::where($where)->first();

    return response()->json($role);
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
    if (!$this->authorize('delete-permission')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $permissions = Permission::where('id', $id)->delete();
  }
}

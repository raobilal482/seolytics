<?php

namespace App\Http\Controllers\Admin\General;

use App\Http\Controllers\Controller;
use App\Http\Requests\AccountConfigRequest;
use App\Models\AccountConfig;
use App\Models\AccountType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountConfigController extends Controller
{

  /**
   * CategoryManagement
   *
   * @return void
   */
  public function AccountConfigManagement()
  {
    if (!$this->authorize('view-account-config')) {
      abort(403);
    }
    $account_type=AccountType::where('typeable',AccountConfig::TYPEABLE)->get();
    return view('content.admin.account-config.index',[
      'account_type'=>$account_type
    ]);
  }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      $columns = [
        1 => 'id',
        2 => 'type_id',
      ];

      $search = [];

      $query = DB::table('account_configs');
        // ->where('typeable', AccountConfig::TYPEABLE);
      $empty_search_query = clone $query;
      $search_query = clone $query;
      $totalData = $query->count();

      $totalFiltered = $totalData;

      $limit = $request->input('length');
      $start = $request->input('start');
      $order = $columns[$request->input('order.0.column')];
      $dir = $request->input('order.0.dir');

      if (empty($request->input('search.value'))) {
        $account_configs = $empty_search_query->offset($start)
          ->limit($limit)
          ->orderBy($order, $dir)
          ->get();
      } else {
        $search = $request->input('search.value');

        $account_configs = $search_query->where('id', 'LIKE', "%{$search}%")
          ->orWhere('type_id', 'LIKE', "%{$search}%")
          ->offset($start)
          ->limit($limit)
          ->orderBy($order, $dir)
          ->get();

        $totalFiltered = $search_query->where('id', 'LIKE', "%{$search}%")
          ->orWhere('type_id', 'LIKE', "%{$search}%")
          ->count();
      }

      $data = [];

      if (!empty($account_configs)) {
        // providing a dummy id instead of database ids
        $ids = $start;

        foreach ($account_configs as $account_config) {
          $account_type=AccountType::find($account_config->type_id);
          $nestedData['id'] = $account_config->id;
          $nestedData['type_id'] = $account_type->name;
          $nestedData['client_id'] = $account_config->client_id;
          $nestedData['client_secret'] = $account_config->client_secret;
          $nestedData['details'] = $account_config->details;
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
    public function store(AccountConfigRequest $request)
    {
      $id = $request->id;
      $input_request_fields = $request->all();
      // $input_request_fields['typeable'] = Category::TYPEABLE;
      if ($id) {
        if (!$this->authorize('update-category')) {
          return response()->json(['message' => 'Unauthorized'], 403);
        }

        $role = AccountConfig::updateConfig($input_request_fields, $id);
        if (!$role instanceof AccountConfig) {
          return response()->json(['message' => 'Failed to update Account Config']);
        }
        return response()->json('Updated');
      } else {
        if (!$this->authorize('create-category')) {
          return response()->json(['message' => 'Unauthorized'], 403);
        }
        $category = AccountConfig::createConfig($input_request_fields);
        if (!$category instanceof AccountConfig) {
          return response()->json(['message' => 'Failed to create Accoount']);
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
      if (!$this->authorize('update-account-config')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $where = ['id' => $id];

      $query = DB::table('account_configs')
        // ->where('typeable', Categor/y::TYPEABLE)
        ->where($where)->first();

      return response()->json($query);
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
      if (!$this->authorize('delete-account-config')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $config = AccountConfig::where('id', $id)->delete();
    }
}

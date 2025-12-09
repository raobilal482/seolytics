<?php

namespace App\Http\Controllers\Admin\General;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
  public function CategoryManagement()
  {
    if (!$this->authorize('view-category')) {
      abort(403);
    }
    return view('content.admin.categories.index');
  }
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    $columns = [
      1 => 'id',
      2 => 'name',
    ];

    $search = [];

    $query = DB::table('types')
      ->where('typeable', Category::TYPEABLE);
    $empty_search_query = clone $query;
    $search_query = clone $query;
    $totalData = $query->count();

    $totalFiltered = $totalData;

    $limit = $request->input('length');
    $start = $request->input('start');
    $order = $columns[$request->input('order.0.column')];
    $dir = $request->input('order.0.dir');

    if (empty($request->input('search.value'))) {
      $categories = $empty_search_query->offset($start)
        ->limit($limit)
        ->orderBy($order, $dir)
        ->get();
    } else {
      $search = $request->input('search.value');

      $categories = $search_query->where('id', 'LIKE', "%{$search}%")
        ->orWhere('name', 'LIKE', "%{$search}%")
        ->offset($start)
        ->limit($limit)
        ->orderBy($order, $dir)
        ->get();

      $totalFiltered = $search_query->where('id', 'LIKE', "%{$search}%")
        ->orWhere('name', 'LIKE', "%{$search}%")
        ->count();
    }

    $data = [];

    if (!empty($categories)) {
      // providing a dummy id instead of database ids
      $ids = $start;

      foreach ($categories as $category) {
        $nestedData['id'] = $category->id;
        $nestedData['name'] = $category->name;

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
  public function store(CategoryRequest $request)
  {
    $id = $request->id;
    $input_request_fields = $request->all();
    $input_request_fields['typeable'] = Category::TYPEABLE;
    if ($id) {
      if (!$this->authorize('update-category')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }

      $role = Category::updateCategory($input_request_fields, $id);
      if (!$role instanceof Category) {
        return response()->json(['message' => 'Failed to update category']);
      }
      return response()->json('Updated');
    } else {
      if (!$this->authorize('create-category')) {
        return response()->json(['message' => 'Unauthorized'], 403);
      }
      $category = Category::createCategory($input_request_fields);
      if (!$category instanceof Category) {
        return response()->json(['message' => 'Failed to create category']);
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
    if (!$this->authorize('update-category')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $where = ['id' => $id];

    $query = DB::table('types')
      ->where('typeable', Category::TYPEABLE)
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
    if (!$this->authorize('delete-category')) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }
    $categories = Category::where('id', $id)->delete();
  }
}

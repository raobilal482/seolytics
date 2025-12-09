<?php

namespace App\Http\Controllers\RegisteredUser\Seller\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewRequest;
use App\Models\User;
use Digikraaft\ReviewRating\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    public function reviewManagement(): View
    {
      // $author = User::find(6);
      // $model=Auth::user();
      // $review = "Awesome package! I highly recommend it!!";
      // // $model->review($review, $author);

      // // write a review and include a rating
      // $model->review($review, $author, 3.5);

      $results = DB::table('reviews')
    ->select(
             DB::raw('SUM(IF(WEEKDAY(created_at) = 0, 1, 0)) AS monday'),
             DB::raw('SUM(IF(WEEKDAY(created_at) = 1, 1, 0)) AS tuesday'),
             DB::raw('SUM(IF(WEEKDAY(created_at) = 2, 1, 0)) AS wednesday'),
             DB::raw('SUM(IF(WEEKDAY(created_at) = 3, 1, 0)) AS thursday'),
             DB::raw('SUM(IF(WEEKDAY(created_at) = 4, 1, 0)) AS friday'),
             DB::raw('SUM(IF(WEEKDAY(created_at) = 5, 1, 0)) AS saturday'),
             DB::raw('SUM(IF(WEEKDAY(created_at) = 6, 1, 0)) AS sunday'))
    ->where('created_at', '>=', DB::raw('DATE_SUB(NOW(), INTERVAL 14 DAY)'))
    ->where(function($query) {
        $query->whereRaw('WEEK(created_at) = WEEK(NOW())')
              ->orWhereRaw('WEEK(created_at) = WEEK(DATE_SUB(NOW(), INTERVAL 7 DAY))');
    })
    // ->groupBy(DB::raw('WEEK(created_at)'))
    // ->orderBy(DB::raw('WEEK(created_at)'))
    ->first();
    $data = [];
    foreach ($results as $value) {
      $data = array_merge($data,[(int)$value]);
    }
      return view('content.registered-user.seller.reviews.index',[
        'buyers'=>User::role([User::BUYER])->get(),
        'data'=>$data
      ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      // dd($request->all());
      if (!$request->ajax()) {
        abort(404);
      }
      $user_id = auth()->user()->id;
      $columns = [
        1 => 'id',
        2 => 'title',
        3 => 'review',
        4 => 'rating',
        5 => 'author_id',
        6 => 'email',
        7 => 'created_at',
      ];

      $search = [];
      $reviews = Review::query()->where('model_id', $user_id);
      $count_query = clone $reviews;
      $totalData = $count_query->count();

      $totalFiltered = $totalData;

      $limit = $request->input('length');
      $start = $request->input('start');
      $order = $columns[$request->input('order.0.column')];
      $dir = $request->input('order.0.dir');

      if (empty($request->input('search.value'))) {
        $reviews = $reviews->offset($start)
          ->limit($limit)
          ->orderBy($order, $dir)
          ->get();
      } else {
        $search = $request->input('search.value');
        // dd($reviews);
        $reviews = $reviews
          ->where('model_id', $user_id)
        // ->where('id', 'LIKE', "%{$search}%")
          ->where('title', 'LIKE', "%{$search}%")
          ->offset($start)
          ->limit($limit)
          ->orderBy($order, $dir)
          ->get();

        $totalFiltered = $reviews->count();

      }

      $data = [];

      if (!empty($reviews)) {
        // providing a dummy id instead of database ids
        $ids = $start;

        foreach ($reviews as $review) {
          $nestedData['id'] = $review->id;
          $nestedData['fake_id'] = ++$ids;
          $nestedData['title'] = $review->title;
          $nestedData['review'] = $review->review;
          $nestedData['rating'] = $review->rating;
          $nestedData['author_id'] = $review->author->displayName();
          $nestedData['email'] = $review->author->displayEmail();
          $nestedData['created_at'] = $review->created_at;
          $data[] = $nestedData;
        }
      }
      if ($data) {
        return response()->json([
          'draw' => intval($request->input('draw')),
          'recordsTotal' => intval($totalData),
          'recordsFiltered' => intval($totalFiltered),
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
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewRequest $request)
    {
      // dd($request->all());
         $author = User::findOrfail($request->user_id);
         $model=Auth::user();
         $review = $request->review;
        //  dd($request->title);

      // write a review and include a rating
      try{
        $model->review($review, $author,round((float)$request->rating),$request->title,$request->order_id);

      }catch (\Throwable $e) {
        Log::debug('Checker Review',[$e]);
      }
        return redirect()->back();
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

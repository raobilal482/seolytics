<?php

namespace App\Http\Controllers\RegisteredUser\Buyer\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteRequest;
use App\Models\AccountConfig;
use App\Models\Category;
use App\Models\Language;
use App\Models\Setting;
use App\Models\Site;
use App\Models\SiteOwnershipType;
use App\Models\SiteType;
use App\Models\Type;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Stringable;

class SiteController extends Controller
{

  public function SiteManagement(Request $request)
  {

      $category = $request->category;
      $language = $request->language;
      $query = Site::with('language', 'category', 'siteOwnershipType', 'siteType');
      if (!is_null($language)) {
          $query->where('language_id', $language);
      }
      if (!is_null($category)) {
          $query->where('category_id', $category);
      }
      $sites = $query->get();
      $price_with_articles_min = Site::min('price_with_articles_with_admin_percentage');
      $price_with_articles_max = Site::max('price_with_articles_with_admin_percentage');
      $price_without_articles_min = Site::min('price_without_articles_with_admin_percentage');
      $price_without_articles_max = Site::max('price_without_articles_with_admin_percentage');
      $moz_da_min = Site::min(DB::raw("CAST(moz_da AS UNSIGNED)"));
      $moz_da_max = Site::max(DB::raw("CAST(moz_da AS UNSIGNED)"));
      $semrush_as_min = Site::min(DB::raw("CAST(semrush_as AS UNSIGNED)"));
      $semrush_as_max = Site::max(DB::raw("CAST(semrush_as AS UNSIGNED)"));
      $semrush_trafic_min = Site::min(DB::raw("CAST(semrush_trafic AS UNSIGNED)"));
      $semrush_trafic_max = Site::max(DB::raw("CAST(semrush_trafic AS UNSIGNED)"));
      $ahref_dr_min = Site::min(DB::raw("CAST(ahref_dr AS UNSIGNED)"));
      $ahref_dr_max = Site::max(DB::raw("CAST(ahref_dr AS UNSIGNED)"));
      $ahref_trafic_min = Site::min(DB::raw("CAST(ahref_trafic AS UNSIGNED)"));
      $ahref_trafic_max = Site::max(DB::raw("CAST(ahref_trafic AS UNSIGNED)"));
      $ahref_reffering_domain_min = Site::min(DB::raw("CAST(ahref_reffering_domain AS UNSIGNED)"));
      $ahref_reffering_domain_max = Site::max(DB::raw("CAST(ahref_reffering_domain AS UNSIGNED)"));
      $ahref_linked_domain_min = Site::min(DB::raw("CAST(ahref_linked_domains AS UNSIGNED)"));
      $ahref_linked_domain_max = Site::max(DB::raw("CAST(ahref_linked_domains AS UNSIGNED)"));
      $languages = Type::where('typeable', 'language')->get();
      $categories = Type::where('typeable', 'category')->get();
      //getting colums names
      $tableName =  with(new Site)->getTable();
      $columns = Schema::getColumnListing($tableName);
      $slicedvalues = array_slice($columns, 1, -4);
      $unwantedcolumns = ['language_id', 'category_id','sku', 'site_ownership_type_id', 'site_type_id', 'seller_id','order_completion_days','with_articles'];
      $columns = array_diff($slicedvalues, $unwantedcolumns);
      $admin_percentage = Setting::getSettingByKey('site_percentage');



      return view('content.registered-user.buyer.sites.index', [
          'sites' => $sites,
          'categories' => $categories,
          'languages' => $languages,
          'price_with_articles_min' => $price_with_articles_min,
          'price_with_articles_max' => $price_with_articles_max,
          'price_without_articles_min' => $price_without_articles_min,
          'price_without_articles_max' => $price_without_articles_max,
          'moz_da_min' => $moz_da_min,
          'moz_da_max' => $moz_da_max,
          'semrush_as_min' => $semrush_as_min,
          'semrush_as_max' => $semrush_as_max,
          'semrush_trafic_min' => $semrush_trafic_min,
          'semrush_trafic_max' => $semrush_trafic_max,
          'ahref_dr_min'  => $ahref_dr_min,
          'ahref_dr_max' => $ahref_dr_max,
          'ahref_trafic_min' => $ahref_trafic_min,
          'ahref_trafic_max' => $ahref_trafic_max,
          'ahref_reffering_domain_min'  => $ahref_reffering_domain_min,
          'ahref_reffering_domain_max' => $ahref_reffering_domain_max,
          'ahref_linked_domains_min' => $ahref_linked_domain_min,
          'ahref_linked_domains_max' => $ahref_linked_domain_max,
          'columns' => $columns,
          'admin_percentage' => $admin_percentage

      ]);
  }

  /**
   * Display a listing of the resource.
   */
  // public function index(Request $request){
  //   $data = [];
  //   $sites = Site::with('language', 'category', 'siteOwnershipType', 'siteType');
  //   if($request->category){
  //     $sites->where('category_id', $request->category);
  //   }
  //   if($request->language){
  //     $sites->where('language_id', $request->language);
  //   }

  //  return response()->json([
  //    'status' => 'success',
  //    'data' => $sites,
  //    'message' => 'Sites fetched successfully',
  //  ]);
  // }


  public function index(Request $request)
  {
    // dd($request->all());

    $columns = [
      1 => 'id',
      2 => 'title',
      3 => 'rank',
      4 => 'price',
      5 => 'language',
      6 => 'category',
      7 => 'verified',
      8 => 'actions',
    ];
    $draw = $request->get('draw'); //this contains page number for draw the page with first records
    $start = $request->get('start'); // Where to start displaying records of each page
    $rowPerPage = $request->get("length"); // How many recods needed per page for pagination
    $orderArray = $request->get('order');
    $allColumn = $request->get('columns'); // It will give us columns array
    $searchArray = $request->get('search');
    $columnIndex = $orderArray[0]['column'];  // This will let us know,
                                                       // which column index should be sorted
                                                       // 0 = id, 1 = name, 2 = email , 3 = created_at
    $columnName = $allColumn[$columnIndex]['data']; // Here we will get column name,
                                                                   // Base on the index we get
    $columnSortOrder = $orderArray[0]['dir']; // This will get us order direction(ASC/DESC)
    $searchValue = $searchArray['value']; // This is search value
    // dd($searchValue);

    $data = [];
    $sites = Site::with('language', 'category', 'siteOwnershipType', 'siteType');
    if($request->category){
      $sites->where('category_id', $request->category);
    }
    if($request->language){
      $sites->where('language_id', $request->language);
    }
    if($request->title){
      $sites->where('title', 'like', '%'.$request->title.'%')
      ->orWhere('domain_article_link', 'like', '%'.$request->title.'%');
    }
    if ($request->is_active) {
      $sites->where('is_active', 1);
    }
    if ($request->with_articles) {
      $sites->where('with_articles',1);
    }
    if($request->price_with_article){
      $sites->whereBetween('price_with_articles_with_admin_percentage', [$request->price_with_article, Site::max('price_with_articles_with_admin_percentage')]);
    }
    if($request->price_without_article){
      $sites->whereBetween('price_without_articles_with_admin_percentage', [$request->price_without_article, Site::max('price_without_articles_with_admin_percentage')]);
    }
    if($request->moz_da){
      $sites->whereBetween('moz_da', [$request->moz_da, Site::max(DB::raw('CAST(moz_da AS UNSIGNED)'))]);
    }
    if($request->semrush_as){
      $sites->whereBetween('semrush_as', [$request->semrush_as, Site::max(DB::raw("CAST(semrush_as AS UNSIGNED)"))]);
    }
    if($request->semrush_trafic){
      $sites->whereBetween('semrush_trafic', [$request->semrush_trafic, Site::max(DB::raw("CAST(semrush_trafic AS UNSIGNED)"))]);
    }
    if($request->ahref_dr){
      $sites->whereBetween('ahref_dr', [$request->ahref_dr, Site::max(DB::raw("CAST(ahref_dr AS UNSIGNED)"))]);
    }
    if($request->ahref_trafic){
      $sites->whereBetween('ahref_trafic', [$request->ahref_trafic, Site::max(DB::raw("CAST(ahref_trafic AS UNSIGNED)"))]);
    }
    if($request->ahref_referring_domains){
      $sites->whereBetween('ahref_reffering_domain', [$request->ahref_referring_domains, Site::max(DB::raw("CAST(ahref_reffering_domain AS UNSIGNED)"))]);
    }
    if($request->ahref_linked_domains){
      $sites->whereBetween('ahref_linked_domains', [$request->ahref_linked_domains, Site::max(DB::raw("CAST(ahref_linked_domains AS UNSIGNED)"))]);
    }
    if($request->order_by){
      if($request->order_by == 'title' && $request->sort == 'asc'){
        $sites->orderBy('title', 'asc');
      }elseif($request->order_by == 'title' && $request->sort == 'desc'){
        $sites->orderBy('title', 'desc');
      }
      if($request->order_by == 'price_with_articles_with_admin_percentage' && $request->sort == 'asc'){
        $sites->orderBy('price_with_articles_with_admin_percentage', 'asc');
      }elseif($request->order_by == 'price_with_articles_with_admin_percentage' && $request->sort == 'desc'){
        $sites->orderBy('price_with_articles_with_admin_percentage', 'desc');
      }
      if($request->order_by == 'price_without_articles_with_admin_percentage' && $request->sort == 'asc'){
        $sites->orderBy('price_without_articles_with_admin_percentage', 'asc');
      }elseif($request->order_by == 'price_without_articles_with_admin_percentage' && $request->sort == 'desc'){
        $sites->orderBy('price_without_articles_with_admin_percentage', 'desc');
      }
      if($request->order_by == 'articles' && $request->sort == 'asc'){
        $sites->orderBy('with_articles', 'asc');
      }elseif($request->order_by == 'articles' && $request->sort == 'desc'){
        $sites->orderBy('with_articles', 'desc');
      }
      if($request->order_by == 'language_id' && $request->sort == 'asc'){
        $sites->orderBy('language_id', 'asc');
      }elseif($request->order_by == 'language' && $request->sort == 'desc'){
        $sites->orderBy('language_id', 'desc');
      }
      if($request->order_by == 'category_id' && $request->sort == 'asc'){
        $sites->orderBy('category_id', 'asc');
      }elseif($request->order_by == 'category' && $request->sort == 'desc'){
        $sites->orderBy('category_id', 'desc');
      }
      if($request->order_by == 'moz_da' && $request->sort == 'asc'){
        $sites->orderBy('moz_da', 'asc');
      }elseif($request->order_by == 'moz_da' && $request->sort == 'desc'){
        $sites->orderBy('moz_da', 'desc');
      }
      if($request->order_by == 'semrush_as' && $request->sort == 'asc'){
        $sites->orderBy('semrush_as', 'asc');
      }elseif($request->order_by == 'semrush_as' && $request->sort == 'desc'){
        $sites->orderBy('semrush_as', 'desc');
      }
      if($request->order_by == 'semrush_trafic' && $request->sort == 'asc'){
        $sites->orderBy('semrush_trafic', 'asc');
      }elseif($request->order_by == 'semrush_trafic' && $request->sort == 'desc'){
        $sites->orderBy('semrush_trafic', 'desc');
      }
      if($request->order_by == 'ahref_dr' && $request->sort == 'asc'){
        $sites->orderBy('ahref_dr', 'asc');
      }elseif($request->order_by == 'ahref_dr' && $request->sort == 'desc'){
        $sites->orderBy('ahref_dr', 'desc');
      }
      if($request->order_by == 'ahref_trafic' && $request->sort == 'asc'){
        $sites->orderBy('ahref_trafic', 'asc');
      }elseif($request->order_by == 'ahref_trafic' && $request->sort == 'desc'){
        $sites->orderBy('ahref_trafic', 'desc');
      }
      if($request->order_by == 'ahref_reffering_domain' && $request->sort == 'asc'){
        $sites->orderBy('ahref_reffering_domain', 'asc');
      }elseif($request->order_by == 'ahref_reffering_domain' && $request->sort == 'desc'){
        $sites->orderBy('ahref_reffering_domain', 'desc');
      }
      if($request->order_by == 'ahref_linked_domains' && $request->sort == 'asc'){
        $sites->orderBy('ahref_linked_domains', 'asc');
      }elseif($request->order_by == 'ahref_linked_domains' && $request->sort == 'desc'){
        $sites->orderBy('ahref_linked_domains', 'desc');
      }
    }
    $total = $sites->count();
    $totalFilter = $total;
    $sites = $sites->skip($start)->take($rowPerPage);
    $sites = $sites->orderBy($columnName,$columnSortOrder);

    if(!empty($searchValue)){
      $sites = $sites->where('id', 'like', '%' .$searchValue. '%');
      $sites = $sites->orWhere('domain_article_link', 'like', '%' .$searchValue. '%');
    }

    $sites=$sites->get();
    // dd($sites->toSql(),$sites->getBindings());

    $site_percentage = Setting::getSettingByKey('site_percentage');

    $currency = Setting::getSettingByKey('set_currency');
    if (!empty($sites)) {


      foreach ($sites as $site) {
        // $nestedData['id'] = $site->id;
        $price_with_articles = $site->price_with_articles;
        $price_without_articles = $site->price_without_articles;
        $price_with_articles_total = $price_with_articles + ($price_with_articles * $site_percentage / 100);
        $price_without_articles_total = $price_without_articles + ($price_without_articles * $site_percentage / 100);

        $nestedData['title'] = !empty(Auth::user()->fund) ?
        '<div class="d-flex justify-content-start align-items-center user-name">' .
        '<div class="d-flex flex-column">' .
        '<span class="fw-medium ">' .
        $site->title  .
        '</span> '.
        '<small class="text-muted">' .
        $site->domain_article_link .
        '</small>' .
        '</div>' .
        '</div>' : '<div class="d-flex justify-content-start align-items-center user-name">' .
        '<div class="d-flex flex-column">' .
        '<span class="fw-medium dt-blur">' .
        'Welcome To Dummy Text'  .
        '</span> '.
        '<small class="text-muted dt-blur">' .
        'loreum hghhg' .
        '</small>' .
        '</div>' .
        '</div>' ;


        $nestedData['rank'] = '<div class="d-flex justify-content-between"> <strong>Moz Domain Authority:</strong> <span>' . $site->moz_da . '</span></div>'.
        '<div class="d-flex justify-content-between"> <strong>SEMRush Authority Score:</strong> <span>' . $site->semrush_as . '</span></div>'.
        '<div class="d-flex justify-content-between"> <strong>SEMRush Traffic:</strong> <span>' . $site->semrush_trafic . '</span></div>'.
        '<div class="d-flex justify-content-between"> <strong>Ahrefs Domain Rating:</strong> <span>' . $site->ahref_dr . '</span></div>'.
        '<div class="d-flex justify-content-between"> <strong>Ahrefs Traffic:</strong> <span>' . $site->ahref_trafic . '</span></div>'.
        '<div class="d-flex justify-content-between"> <strong>Ahrefs Referring Domains:</strong> <span>' . $site->ahref_reffering_domain . '</span></div>'.
        '<div class="d-flex justify-content-between"> <strong>Ahref Linked Domains:</strong> <span>' . $site->ahref_linked_domains . '</span></div>';

        $nestedData['price'] =
        '<div>
        <div > <strong>With Article:</strong> <span>' .$site->getPriceWithArtcleCurrency() .
        '</span> <br><strong>Without Article:</strong> <span>' .$site->getPriceWithoutArtcleCurrency() .
        '</span></div>';
        $nestedData['category_name'] = $site->category->name;
        $nestedData['language_name'] = $site->language->name;
        $nestedData['is_active'] = $site->is_active ? 'Yes' : 'No';
        $nestedData['action'] =  !empty(Auth::user()->fund) ? '<a class="btn btn-primary btn-sm" href="' . route('authenticated.user.buyer.sites.show', $site->id) . '">View</a>' : ' <a class="btn btn-primary btn-sm dt-blur disabled" href="#" disabled="disabled">Hide</a>';
        $data[] = $nestedData;
      }
    }

    if ($data) {
      return response()->json([
        'draw' => intval($draw),
        'recordsTotal' => $total,
        'recordsFiltered' => $totalFilter,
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
//   public function index(Request $request)
// {
//     $sites = Site::with('language', 'category', 'siteOwnershipType', 'siteType')
//                 ->when($request->category, function ($query) use ($request) {
//                     return $query->where('category_id', $request->category);
//                 })
//                 ->when($request->language, function ($query) use ($request) {
//                     return $query->where('language_id', $request->language);
//                 })
//                 ->when($request->title, function ($query) use ($request) {
//                     return $query->where('title', 'like', '%' . $request->title . '%');
//                 })
//                 ->when($request->is_active !== null, function ($query) use ($request) {
//                     return $query->where('is_active', $request->is_active);
//                 })
//                 ->when($request->with_articles !== null, function ($query) use ($request) {
//                     return $query->where('with_articles', $request->with_articles);
//                 })
//                 ->get();

//     $data = [];
//     foreach ($sites as $site) {
//         $nestedData['title'] = '<div class="d-flex justify-content-start align-items-center user-name">' .
//                                '<div class="d-flex flex-column">' .
//                                '<span class="fw-medium">' . $site->title . '</span> ' .
//                                '<small class="text-muted">' . $site->domain_article_link . '</small>' .
//                                '</div>' .
//                                '</div>';
//         $nestedData['articles'] = $site->with_articles ? 'Yes' : 'No';
//         // Add other nestedData elements here...

//         $data[] = $nestedData;
//     }

//     return response()->json([
//         'draw' => intval($request->input('draw')),
//         'status' => 'success',
//         'code' => 200,
//         'data' => $data,
//     ]);
// }


  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    abort(404);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(SiteRequest $request)
  {
    abort(404);
  }

  /**
   * Display the specified resource.
   */
  public function show(Site $site)
  {
    $account_configs=AccountConfig::all();
    $site_percentage = Setting::getSettingByKey('site_percentage');
    $currency = Setting::getSettingByKey('set_currency');
    // dump($account_config);
    // $data = \AKCybex\JazzCash\Facades\JazzCash::request()->setAmount($site->price)->setTransactionCurrency('USD')->toArray($site);
    // Log::debug("Jazzash Show Data",$data);

    $setting_buyer_fund = Setting::getSettingByKey('contributer_buyer_fund');
    return view('content.registered-user.buyer.sites.show', [
      'site' => $site,
      'account_configs'=>$account_configs,
      'site_percentage' => $site_percentage,
      'currency' => $currency,
      'buyer_fund' => $setting_buyer_fund
      // 'data'=>$data
    ]);
  }


  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Site $site)
  {
    abort(404);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Site $site)
  {
    abort(404);
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    abort(404);
  }
}

<?php

namespace App\Http\Controllers\RegisteredUser\Seller\Shop;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteRequest;
use App\Models\Category;
use App\Models\Language;
use App\Models\Setting;
use App\Models\Site;
use App\Models\SiteOwnershipType;
use App\Models\SiteType;
use App\Models\Type;
use App\Payment\StripeHandler;
use DOMDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SiteController extends Controller
{
  public function SiteManagement(Request $request)
  {


      $query = Site::with('language', 'category', 'siteOwnershipType', 'siteType');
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
      $admin_percentage = Setting::getSettingByKey('site_percentage');
      $unwantedcolumns = ['language_id', 'category_id','sku', 'site_ownership_type_id', 'site_type_id', 'seller_id','order_completion_days','with_articles'];
      $columns = array_diff($slicedvalues, $unwantedcolumns);
       return view('content.registered-user.seller.sites.index', [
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
          'admin_percentage' => $admin_percentage,

      ]);
  }
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
    // dd($request->all());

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

    $data = [];
    $sites = Site::where('seller_id',Auth::user()->id)->with('language', 'category', 'siteOwnershipType', 'siteType');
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



    if (!empty($sites)) {


      foreach ($sites as $site) {
        // $nestedData['id'] = $site->id;
        $nestedData['title'] =
        '<div class="d-flex justify-content-start align-items-center user-name">' .
        '<div class="d-flex flex-column">' .
        '<span class="fw-medium">' .
        $site->title  .
        '</span> '.
        '<small class="text-muted">' .
        $site->domain_article_link .
        '</small>' .
        '</div>' .
        '</div>';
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
        $nestedData['action'] =
        // '<a class="btn btn-primary btn-sm" href="' .
        // route('authenticated.user.seller.sites.show', $site->id) . '">View</a>
        '<a class="btn btn-secondary btn-sm me-2" href="' .
        route('authenticated.user.seller.sites.edit', $site->id) . '">Edit</a>';
        $nestedData['action'] .= '<button class="btn btn-danger btn-sm delete-record" data-id="' . $site->id . '">Move to Trash</button>';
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

  /**
   * Show the form for creating a new resource.
   */
  public function create()
  {
    $categories = DB::table('types')
      ->where('typeable', Category::TYPEABLE)->get();
    $languages = DB::table('types')
      ->where('typeable', Language::TYPEABLE)->get();
    $site_types = DB::table('types')
      ->where('typeable', SiteType::TYPEABLE)->get();
    $site_ownership_types = DB::table('types')
      ->where('typeable', SiteOwnershipType::TYPEABLE)->get();
    return view('content.registered-user.seller.sites.form', [
      'categories' => $categories,
      'languages' => $languages,
      'site_types' => $site_types,
      'site_ownership_types' => $site_ownership_types,
      'ownership_code' => null,
    ]);
  }

  /**
   * Store a newly created resource in storage.
   */
  public function store(SiteRequest $request)
  {

    if (!$this->authorize('create-site')) {
      abort(403, 'Unauthorized action.');
    }
    $site_owner_ship = SiteOwnershipType::find($request->site_ownership_type_id);
    $is_owner = $site_owner_ship->slug == SiteOwnershipType::SLUG_PREFIX . 'owner' ?? false;
    $ownership_code = null;
    $request['sku'] = 'site-' . time();
    if ($is_owner) {
      $ownership_code = Str::random(50);
      $request['ownership_code'] = $ownership_code.time();
    }
    $request['seller_id'] = auth()->user()->id;
    if(!$is_owner){
      $exist_verify_site = Site::where('is_active',false)->latest()->first();
      if(isset($exist_verify_site)){
        return redirect()->back()->withInput()->with('error', 'Your Latest Website is not verify please verify it');

      }

    }

    // $setting_contribute_seller_fund_amount=Setting::getSettingByKey('contributer_seller_fund');
    $object = Site::siteCreate($request->all());
    if (!$object instanceof Site) {
      return redirect()->back()->withInput()->with('error', 'Failed to create site');
    }

    $message = 'Site created succresfully,';
    if ($is_owner) {
      $message .= 'Please check activation code section below.';
    } else {
      if(empty(Auth::user()->fund)){
        $message .= 'Please add fund to activate it';
      }else{
        // $stripe = new StripeHandler();
        // $charge = $stripe->createCharge($request->stripeToken, $setting_contribute_seller_fund_amount);
        // Log::debug('message', [$charge]);
        // $object->update(['is_active'=>true]);
        $message .= 'Please Verify Your Site';

      }
    }
    return redirect()->route('authenticated.user.seller.sites.edit', $object)->with(['success' => $message, 'ownership_code' => $ownership_code]);
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    return 'This is show';
  }

  /**
   * Show the form for editing the specified resource.
   */
  public function edit(Site $site)
  {
    if (!$this->authorize('update-site')) {
      abort(403, 'Unauthorized action.');
    }

    $categories = DB::table('types')
      ->where('typeable', Category::TYPEABLE)->get();
    $languages = DB::table('types')
      ->where('typeable', Language::TYPEABLE)->get();
    $site_types = DB::table('types')
      ->where('typeable', SiteType::TYPEABLE)->get();
    $site_ownership_types = DB::table('types')
      ->where('typeable', SiteOwnershipType::TYPEABLE)->get();
      $setting_contribute_seller_fund_amount=Setting::getSettingByKey('contributer_seller_fund');
      $currency_sign = Setting::getSettingByKey('set_currency');
    return view('content.registered-user.seller.sites.form', [
      'categories' => $categories,
      'languages' => $languages,
      'site_types' => $site_types,
      'site_ownership_types' => $site_ownership_types,
      'model' => $site,
      'contributer_seller_fund' => $setting_contribute_seller_fund_amount,
      'currency' => $currency_sign
    ]);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(SiteRequest $request, Site $site)
  {
    $seller_id = auth()->user()->id;
    if (!$this->authorize('update-site') || $site->seller_id != $seller_id) {
      abort(403, 'Unauthorized action.');
    }
    if($request->with_articles == 'on'){
      $request['with_articles'] = true;
    }else{
      $request['with_articles'] = false;
    }
    $site_owner_ship = SiteOwnershipType::find($request->site_ownership_type_id);
    // dd($site_owner_ship);
    $is_owner = $site_owner_ship->slug == SiteOwnershipType::SLUG_PREFIX . 'owner' ?? false;
    $object = Site::updateSite($request->all(), $site->id);
    $setting_contribute_seller_fund_amount=Setting::getSettingByKey('contributer_seller_fund');

    if (!$object instanceof Site) {
      return redirect()->back()->withInput()->with('error', 'Failed to create site');
    }

    $message = 'Site updated succresfully,';
    if (!$site->is_active) {
      if ($is_owner) {
        $message .= 'Please check activation code section below.';
      } else {

        $stripe = new StripeHandler();
        $charge = $stripe->createCharge($request->stripeToken, $setting_contribute_seller_fund_amount);
        Log::debug('message', [$charge]);
        // $message .= 'Please add fund to activate it';
        $object->update(['is_active'=>true]);

      }
    }
    // dd($ownership_code);
    return redirect()->back()->with(['success' => $message]);
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(Site $site)
  {
    $site->delete();
  }

  // public function OwnershipVerify(Request $request, Site $site)
  // {
  //   $url = $site->domain_article_link;

  //   if (!empty($domain_url = Site::getSiteDomainUrl($url))) {
  //     DB::beginTransaction();
  //     try {
  //       $file_path = $domain_url . '/seolytics_verification.txt';
  //       $verification_code = trim(file_get_contents($file_path));
  //       $site_ownership_code = trim($site->ownership_code);
  //       if ($verification_code === $site_ownership_code) {
  //         $site->is_active = true;
  //         $site->save();
  //         DB::commit();
  //         return redirect()->back()->with(['success' => 'Site activated successfully']);
  //       }
  //       return redirect()->back()->with(['error' => 'Site not activated please make sure you have entered correct activation code placed in your domain.']);
  //     } catch (\Throwable $th) {
  //       DB::rollBack();
  //       $message = $th->getMessage();
  //       return redirect()->back()->with(['error' => $message]);
  //     }
  //   }
  //   return redirect()->back()->with(['error' => 'domain not found.']);
  // }


  public function OwnershipVerify(Request $request, Site $site)
  {
      $url = $site->domain_article_link;

      if (!empty($domain_url = Site::getSiteDomainUrl($url))) {
          DB::beginTransaction();
          try {
              // Fetch the content from the index page
              $html_content = file_get_contents($domain_url);
              if ($html_content === false) {
                  throw new \Exception('Unable to retrieve the index page.');
              }
              // Load the HTML content into a DOMDocument
              $dom = new DOMDocument();
              @$dom->loadHTML($html_content); // Suppress warnings from malformed HTML
              // Create an XPath query to find the meta tag with name="seolytics"
              $xpath = new \DOMXPath($dom);
              $meta_tag_query = '//meta[@name="seolytics"]';
              $meta_tags = $xpath->query($meta_tag_query);
              if ($meta_tags->length > 0) {
                  $meta_tag = $meta_tags->item(0);
                  $verification_code = $meta_tag->getAttribute('content');
                  $site_ownership_code = trim($site->ownership_code);
                  if ($verification_code === $site_ownership_code) {
                      $site->is_active = true;
                      $site->save();
                      DB::commit();
                      return redirect()->back()->with(['success' => 'Site activated successfully']);
                  } else {
                      return redirect()->back()->with(['error' => 'Site not activated. Please make sure you have entered the correct activation code placed in your domain.']);
                  }
              } else {
                  return redirect()->back()->with(['error' => 'Meta tag with name "seolytics" not found on the index page.']);
              }
          } catch (\Throwable $th) {
              DB::rollBack();
              $message = $th->getMessage();
              return redirect()->back()->with(['error' => $message]);
          }
      } else {
          return redirect()->back()->with(['error' => 'Domain not found.']);
      }
  }



}

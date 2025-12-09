<?php

namespace App\Http\Controllers\Admin\Shop\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteRequest;
use App\Models\Category;
use App\Models\Language;
use App\Models\Site;
use App\Models\SiteOwnershipType;
use App\Models\SiteType;
use App\Models\Type;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;


class AdminSiteController extends Controller
{
  public function SiteManagement(Request $request)
  {
    $categories = DB::table('types')
      ->where('typeable', Category::TYPEABLE)->get();
    $languages = DB::table('types')
      ->where('typeable', Language::TYPEABLE)->get();
    $site_types = DB::table('types')
      ->where('typeable', SiteType::TYPEABLE)->get();
    $site_ownership_types = DB::table('types')
      ->where('typeable', SiteOwnershipType::TYPEABLE)->get();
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
    $price_with_articles_min = Site::withTrashed()->min('price_with_articles');
    $price_with_articles_max = Site::withTrashed()->max('price_with_articles');
    $price_without_articles_min = Site::withTrashed()->min('price_without_articles');
    $price_without_articles_max = Site::withTrashed()->max('price_without_articles');
    $moz_da_min = Site::withTrashed()->min(DB::raw("CAST(moz_da AS UNSIGNED)"));
    $moz_da_max = Site::withTrashed()->max(DB::raw("CAST(moz_da AS UNSIGNED)"));
    $semrush_as_min = Site::withTrashed()->min(DB::raw("CAST(semrush_as AS UNSIGNED)"));
    $semrush_as_max = Site::withTrashed()->max(DB::raw("CAST(semrush_as AS UNSIGNED)"));
    $semrush_trafic_min = Site::withTrashed()->min(DB::raw("CAST(semrush_trafic AS UNSIGNED)"));
    $semrush_trafic_max = Site::withTrashed()->max(DB::raw("CAST(semrush_trafic AS UNSIGNED)"));
    $ahref_dr_min = Site::withTrashed()->min(DB::raw("CAST(ahref_dr AS UNSIGNED)"));
    $ahref_dr_max = Site::withTrashed()->max(DB::raw("CAST(ahref_dr AS UNSIGNED)"));
    $ahref_trafic_min = Site::withTrashed()->min(DB::raw("CAST(ahref_trafic AS UNSIGNED)"));
    $ahref_trafic_max = Site::withTrashed()->max(DB::raw("CAST(ahref_trafic AS UNSIGNED)"));
    $ahref_reffering_domain_min = Site::withTrashed()->min(DB::raw("CAST(ahref_reffering_domain AS UNSIGNED)"));
    $ahref_reffering_domain_max = Site::withTrashed()->max(DB::raw("CAST(ahref_reffering_domain AS UNSIGNED)"));
    $ahref_linked_domain_min = Site::withTrashed()->min(DB::raw("CAST(ahref_linked_domains AS UNSIGNED)"));
    $ahref_linked_domain_max = Site::withTrashed()->max(DB::raw("CAST(ahref_linked_domains AS UNSIGNED)"));
    $languages = Type::where('typeable', 'language')->get();
    $categories = Type::where('typeable', 'category')->get();
    //getting colums names
    $tableName =  with(new Site)->getTable();
    $columns = Schema::getColumnListing($tableName);
    $slicedvalues = array_slice($columns, 1, -4);
    $unwantedcolumns = ['language_id', 'category_id', 'sku', 'site_ownership_type_id', 'site_type_id', 'seller_id', 'order_completion_days', 'with_articles'];
    $columns = array_diff($slicedvalues, $unwantedcolumns);


    return view('content.admin.shop.site.index', [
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
      'site_types' => $site_types,
      'site_ownership_types' => $site_ownership_types
    ]);
  }
  /**
   * Display a listing of the resource.
   */
  public function index(Request $request)
  {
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


    $sites = Site::with('language', 'category', 'siteOwnershipType', 'siteType');

    if ($request->category) {
      $sites->where('category_id', $request->category);
    }
    if ($request->language) {
      $sites->where('language_id', $request->language);
    }
    if ($request->title) {
      $sites->where('title', 'like', '%' . $request->title . '%')
        ->orWhere('domain_article_link', 'like', '%' . $request->title . '%');
    }
    // if ($request->is_active) {
    //   $sites->where('is_active', 1);
    // }
    if ($request->is_active == 1) {
      $sites->where('is_active', 1);
    }
    // if ($request->with_articles) {
    //   $sites->where('with_articles', 1);
    // }
    if ($request->price_with_articles) {
      // dd($request->price_with_articles);
      $sites->whereBetween('price_with_articles', [(int) $request->price_with_articles, Site::withTrashed()->max(DB::raw("CAST(price_with_articles AS UNSIGNED)"))]);
      // dd($sites->get());
    }

    if ($request->price_without_articles) {
      $sites->whereBetween('price_without_articles', [$request->price_without_articles, Site::withTrashed()->max(DB::raw("CAST(price_without_articles AS UNSIGNED)"))]);
    }
    if ($request->moz_da) {
      $sites->whereBetween('moz_da', [$request->moz_da,    Site::withTrashed()->max(DB::raw("CAST(moz_da AS UNSIGNED)"))]);
    }
    if ($request->semrush_as) {
      $sites->whereBetween('semrush_as', [$request->semrush_as, Site::withTrashed()->max(DB::raw("CAST(semrush_as AS UNSIGNED)"))]);
    }
    if ($request->semrush_trafic) {
      $sites->whereBetween('semrush_trafic', [$request->semrush_trafic, Site::withTrashed()->max(DB::raw("CAST(semrush_trafic AS UNSIGNED)"))]);
    }
    if ($request->ahref_dr) {
      $sites->whereBetween('ahref_dr', [$request->ahref_dr, Site::withTrashed()->max(DB::raw("CAST(ahref_dr AS UNSIGNED)"))]);
    }
    if ($request->ahref_trafic) {
      $sites->whereBetween('ahref_trafic', [$request->ahref_trafic, Site::withTrashed()->max(DB::raw("CAST(ahref_trafic AS UNSIGNED)"))]);
    }
    if ($request->ahref_referring_domains) {
      $sites->whereBetween('ahref_reffering_domain', [$request->ahref_referring_domains, Site::withTrashed()->max(DB::raw("CAST(ahref_reffering_domain AS UNSIGNED)"))]);
    }
    if ($request->ahref_linked_domains) {
      $sites->whereBetween('ahref_linked_domains', [$request->ahref_linked_domains, Site::withTrashed()->max(DB::raw("CAST(ahref_linked_domains AS UNSIGNED)"))]);
    }

    if ($request->order_by) {
      if ($request->order_by == 'title' && $request->sort == 'asc') {
        $sites->orderBy('title', 'asc');
      } elseif ($request->order_by == 'title' && $request->sort == 'desc') {
        $sites->orderBy('title', 'desc');
      }
      if ($request->order_by == 'price_with_articles' && $request->sort == 'asc') {
        $sites->orderBy('price_with_articles', 'asc');
      } elseif ($request->order_by == 'price_with_articles' && $request->sort == 'desc') {
        $sites->orderBy('price_with_articles', 'desc');
      }
      if ($request->order_by == 'price_without_articles' && $request->sort == 'asc') {
        $sites->orderBy('price_without_articles', 'asc');
      } elseif ($request->order_by == 'price_without_articles' && $request->sort == 'desc') {
        $sites->orderBy('price_without_articles', 'desc');
      }
      if ($request->order_by == 'articles' && $request->sort == 'asc') {
        $sites->orderBy('with_articles', 'asc');
      } elseif ($request->order_by == 'articles' && $request->sort == 'desc') {
        $sites->orderBy('with_articles', 'desc');
      }
      if ($request->order_by == 'language_id' && $request->sort == 'asc') {
        $sites->orderBy('language_id', 'asc');
      } elseif ($request->order_by == 'language' && $request->sort == 'desc') {
        $sites->orderBy('language_id', 'desc');
      }
      if ($request->order_by == 'category_id' && $request->sort == 'asc') {
        $sites->orderBy('category_id', 'asc');
      } elseif ($request->order_by == 'category' && $request->sort == 'desc') {
        $sites->orderBy('category_id', 'desc');
      }
      if ($request->order_by == 'moz_da' && $request->sort == 'asc') {
        $sites->orderBy('moz_da', 'asc');
      } elseif ($request->order_by == 'moz_da' && $request->sort == 'desc') {
        $sites->orderBy('moz_da', 'desc');
      }
      if ($request->order_by == 'semrush_as' && $request->sort == 'asc') {
        $sites->orderBy('semrush_as', 'asc');
      } elseif ($request->order_by == 'semrush_as' && $request->sort == 'desc') {
        $sites->orderBy('semrush_as', 'desc');
      }
      if ($request->order_by == 'semrush_trafic' && $request->sort == 'asc') {
        $sites->orderBy('semrush_trafic', 'asc');
      } elseif ($request->order_by == 'semrush_trafic' && $request->sort == 'desc') {
        $sites->orderBy('semrush_trafic', 'desc');
      }
      if ($request->order_by == 'ahref_dr' && $request->sort == 'asc') {
        $sites->orderBy('ahref_dr', 'asc');
      } elseif ($request->order_by == 'ahref_dr' && $request->sort == 'desc') {
        $sites->orderBy('ahref_dr', 'desc');
      }
      if ($request->order_by == 'ahref_trafic' && $request->sort == 'asc') {
        $sites->orderBy('ahref_trafic', 'asc');
      } elseif ($request->order_by == 'ahref_trafic' && $request->sort == 'desc') {
        $sites->orderBy('ahref_trafic', 'desc');
      }
      if ($request->order_by == 'ahref_reffering_domain' && $request->sort == 'asc') {
        $sites->orderBy('ahref_reffering_domain', 'asc');
      } elseif ($request->order_by == 'ahref_reffering_domain' && $request->sort == 'desc') {
        $sites->orderBy('ahref_reffering_domain', 'desc');
      }
      if ($request->order_by == 'ahref_linked_domains' && $request->sort == 'asc') {
        $sites->orderBy('ahref_linked_domains', 'asc');
      } elseif ($request->order_by == 'ahref_linked_domains' && $request->sort == 'desc') {
        $sites->orderBy('ahref_linked_domains', 'desc');
      }
    }

    $total = $sites->count();
    $totalFilter = $total;
    $sites = $sites->offset($start)->limit($rowPerPage);

    $sites = $sites->orderBy($columnName, $columnSortOrder);
    if (!empty($searchValue)) {
      $sites = $sites->where('reason', 'like', '%' . $searchValue . '%');
      $sites = $sites->orWhere('description', 'like', '%' . $searchValue . '%');
    }

    if ($request->show_trash_sites == 1) {
      $sites = $sites->withTrashed()->get();
    } else {
      $sites =  $sites->get();
    }


    // dd($sites);
    if (!empty($sites)) {


      foreach ($sites as $site) {
        $nestedData['id'] = $site->id;
        $site->deleted_at != NUll ?
          $nestedData['title'] =
          '<div class="d-flex justify-content-start align-items-center text-danger user-name ">' .
          '<div class="d-flex flex-column">' .
          '<span class="fw-medium">' .
          $site->title  .
          '</span> ' .
          '<small class="text-muted">' .
          $site->domain_article_link .
          '</small>' .
          '<small class="text-danger">
          <strong>
          This Site is Deleted By Author
          </strong></small>' .
          '</div>' .
          '</div>'
          :
          $nestedData['title'] =
          '<div class="d-flex justify-content-start align-items-center user-name ">' .
          '<div class="d-flex flex-column">' .
          '<span class="fw-medium">' .
          $site->title  .
          '</span> ' .
          '<small class="text-muted">' .
          $site->domain_article_link .
          '</small>' .
          '</div>' .
          '</div>';

        $nestedData['rank'] = '<div class="d-flex justify-content-between"> <strong>Moz Domain Authority:</strong> <span>' . $site->moz_da . '</span></div>' .
          '<div class="d-flex justify-content-between"> <strong>SEMRush Authority Score:</strong> <span>' . $site->semrush_as . '</span></div>' .
          '<div class="d-flex justify-content-between"> <strong>SEMRush Traffic:</strong> <span>' . $site->semrush_trafic . '</span></div>' .
          '<div class="d-flex justify-content-between"> <strong>Ahrefs Domain Rating:</strong> <span>' . $site->ahref_dr . '</span></div>' .
          '<div class="d-flex justify-content-between"> <strong>Ahrefs Traffic:</strong> <span>' . $site->ahref_trafic . '</span></div>' .
          '<div class="d-flex justify-content-between"> <strong>Ahrefs Referring Domains:</strong> <span>' . $site->ahref_reffering_domain . '</span></div>' .
          '<div class="d-flex justify-content-between"> <strong>Ahref Linked Domains:</strong> <span>' . $site->ahref_linked_domains . '</span></div>';
        $nestedData['price'] =
          '<div>
        <div > <strong>Wtih Article:</strong> <span>' . $site->price_with_articles .
          '</span> <br><strong>Without Article:</strong> <span>' . $site->price_without_articles .
          '</span></div>';
        $nestedData['category_name'] = $site->category->name;
        $nestedData['language_name'] = $site->language->name;
        $nestedData['is_active'] = $site->is_active ? 'Yes' : 'No';
        $nestedData['action'] = '<div class="d-flex align-items-center">'
          . '<a class="btn btn-primary btn-sm" href="' . route('authenticated.admin.general.sites.show', $site->id) . '">View</a>'
          . '<a class="ms-1 btn btn-primary btn-sm" href="' . route('authenticated.admin.general.sites.edit', $site->id) . '">Edit</a>'
          . '</div>';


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
    return view('content.admin.shop.site.form', [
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
    if ($request->with_articles == 'on') {
      $request['with_articles'] = true;
    } else {
      $request['with_articles'] = false;
    }
    $site_owner_ship = SiteOwnershipType::find($request->site_ownership_type_id);
    // dd($site_owner_ship);
    $is_owner = $site_owner_ship->slug == SiteOwnershipType::SLUG_PREFIX . 'owner' ?? false;
    $ownership_code = null;
    $request['sku'] = 'site-' . time();
    if ($is_owner) {
      $ownership_code = Str::random(250);
      $request['ownership_code'] = $ownership_code;
    }
    $request['seller_id'] = auth()->user()->id;
    // dd($request->all());
    $object = Site::siteCreate($request->all());

    if (!$object instanceof Site) {
      return redirect()->back()->withInput()->with('error', 'Failed to create site');
    }

    $message = 'Site created succresfully,';
    if ($is_owner) {
      $message .= 'Please check activation code section below.';
    } else {
      $message .= 'Please add fund to activate it';
    }
    // dd($ownership_code);
    return redirect()->back()->with(['success' => $message, 'ownership_code' => $ownership_code]);
  }

  /**
   * Display the specified resource.
   */
  public function show(string $id)
  {
    $site = Site::findOrFail($id);
    $siteType = $site->siteType;
    $category = $site->category;
    $language = $site->language;
    $siteOwnershipType = $site->siteOwnershipType;
    $seller = $site->seller;


    return view('content.admin.shop.site.show', compact('site', 'siteType', 'category', 'language', 'seller', 'siteOwnershipType'));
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
    return view('content.admin.shop.site.form', [
      'categories' => $categories,
      'languages' => $languages,
      'site_types' => $site_types,
      'site_ownership_types' => $site_ownership_types,
      'model' => $site
    ]);
  }

  /**
   * Update the specified resource in storage.
   */
  public function update(Request $request, Site $site)
  {
    $seller_id = auth()->user()->id;
    if (!$this->authorize('update-site') || $site->seller_id != $seller_id) {
      abort(403, 'Unauthorized action.');
    }
    if ($request->with_articles == 'on') {
      $request['with_articles'] = true;
    } else {
      $request['with_articles'] = false;
    }
    $site_owner_ship = SiteOwnershipType::find($request->site_ownership_type_id);
    // dd($site_owner_ship);
    $is_owner = $site_owner_ship->slug == SiteOwnershipType::SLUG_PREFIX . 'owner' ?? false;
    $object = Site::updateSite($request->all(), $site->id);

    if (!$object instanceof Site) {
      return redirect()->back()->withInput()->with('error', 'Failed to create site');
    }

    $message = 'Site updated succresfully,';
    if (!$site->is_active) {
      if ($is_owner) {
        $message .= 'Please check activation code section below.';
      } else {
        $message .= 'Please add fund to activate it';
      }
    }
    // dd($ownership_code);
    return redirect()->back()->with(['success' => $message]);
  }

  /**
   * Remove the specified resource from storage.
   */
  public function destroy(string $id)
  {
    //
  }

  public function OwnershipVerify(Request $request, Site $site)
  {
    $url = $site->domain_article_link;

    if (!empty($domain_url = Site::getSiteDomainUrl($url))) {
      DB::beginTransaction();
      try {
        $file_path = $domain_url . '/seolytics_verification.txt';
        $verification_code = trim(file_get_contents($file_path));
        $site_ownership_code = trim($site->ownership_code);
        if ($verification_code === $site_ownership_code) {
          $site->is_active = true;
          $site->save();
          DB::commit();
          return redirect()->back()->with(['success' => 'Site activated successfully']);
        }
        return redirect()->back()->with(['error' => 'Site not activated please make sure you have entered correct activation code placed in your domain.']);
      } catch (\Throwable $th) {
        DB::rollBack();
        $message = $th->getMessage();
        return redirect()->back()->with(['error' => $message]);
      }
    }
    return redirect()->back()->with(['error' => 'domain not found.']);
  }
}

<?php

namespace App\Models;

use App\Helpers\Helpers;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Site extends Model
{
  use HasFactory;
  use SoftDeletes;
  protected $fillable = [
    'title',
    'with_articles',
    'domain_article_link',
    'order_completion_days',
    'sku',
    'price_with_articles',
    'price_without_articles',
    'admin_percentage',
    'price_without_articles_with_admin_percentage',
    'price_with_articles_with_admin_percentage',
    'language_id',
    'category_id',
    'site_ownership_type_id',
    'site_type_id',
    'seller_id',
    'moz_da',
    'semrush_as',
    'semrush_trafic',
    'ahref_dr',
    'ahref_trafic',
    'ahref_reffering_domain',
    'ahref_linked_domains',
    'ownership_code',
    'is_active',
  ];

  protected $casts = [
    'moz_da' => 'integer',
    'semrush_as' => 'integer',
    'semrush_trafic' => 'integer'
  ];
  const WITH_ARTICLES = 1;

  public function language()
  {
    return $this->belongsTo(Language::class, 'language_id');
  }

  public function category()
  {
    return $this->belongsTo(Category::class, 'category_id');
  }

  public function siteOwnershipType()
  {
    return $this->belongsTo(SiteOwnershipType::class, 'site_ownership_type_id');
  }

  public function siteType()
  {
    return $this->belongsTo(SiteType::class, 'site_type_id');
  }

  public function seller()
  {
    return $this->belongsTo(User::class, 'seller_id');
  }

  public static function siteCreate($input_request)
  {
    DB::beginTransaction();
    try {

      $object = self::create($input_request);
      DB::commit();
      return $object;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }

  public static function updateSite($input_request, $id)
  {
    DB::beginTransaction();
    try {

      $object = self::updateOrCreate(
        ['id' => $id],
        $input_request
      );
      DB::commit();
      return $object;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }

  public static function getSiteDomainUrl($url)
  {
    $parsedUrl = parse_url($url);

    if (isset($parsedUrl['scheme']) && isset($parsedUrl['host'])) {
      $domainWithScheme = $parsedUrl['scheme'] . '://' . $parsedUrl['host'];
      return $domainWithScheme;
    }
    return null;
  }

  public function getPriceWithArticle()
  {
    return Helpers::formatNumber($this->price_with_articles);
  }
  public function getPriceWithoutArticle()
  {
    return Helpers::formatNumber($this->price_without_articles);
  }
  public function getPriceWithArticleWithAdminCommsion()
  {
    return Helpers::formatNumber($this->price_with_articles_with_admin_percentage);
  }
  public function getPriceWithoutArticleWithAdminCommsion()
  {
    return Helpers::formatNumber($this->price_without_articles_with_admin_percentage);
  }

  public function getPriceWithArtcleCurrency()
  {
    // currency settimng . get currency and attch with price
    return Setting::getSettingByKey('set_currency') . '' . $this->getPriceWithArticleWithAdminCommsion();
  }
  public function getPriceWithoutArtcleCurrency()
  {
    // currency settimng . get currency and attch with price
    return Setting::getSettingByKey('set_currency') . '' . $this->getPriceWithoutArticleWithAdminCommsion();
  }
}

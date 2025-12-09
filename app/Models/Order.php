<?php

namespace App\Models;

use Digikraaft\ReviewRating\Models\Review;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\OrderStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
  use HasFactory;


  protected $fillable = [
    'title',
    'with_articles',
    'additional_description',
    'delivery_date_time',
    'article_links',
    'seller_id',
    'buyer_id',
    'payment_id',
    'request',
    'response'
  ];

  protected $cast=[
    'request'=>'array',
    'response'=>'array'
  ];

  public function attachments()
  {
    return $this->morphToMany(Attachment::class, 'attachmentable');
  }
  public function statuses()
  {
    return $this->belongsToMany(OrderStatus::class, 'order_status', 'order_id', 'status_id')->withPivot('user_id')->withTimestamps();
  }

  public function seller()
  {
    return $this->belongsTo(User::class, 'seller_id');
  }

  public function buyer()
  {
    return $this->belongsTo(User::class, 'buyer_id');
  }

  public function OrderItems()
  {
    return $this->hasMany(OrderItem::class);
  }
  public function disputes(){
    return $this->hasMany(OrderDispute::class);
  }


  public function last_status()
  {
    return $this->statuses()->latest('order_status.created_at')->first();
  }

  public static function orderCreate($input_request, $siteinfo,$keywords,$url,$docs_url,$files,$price_with_admin_percentage,
  $price_without_admin_percentage,$site_article_included)
  {
    DB::beginTransaction();
    try {
      $object = self::create($input_request);
      $status_id = OrderStatus::get_placed_status()->id;
      $object->statuses()->attach($status_id,['user_id' => Auth::id()]);
      Log::debug('Status ID',[$status_id]);
      Log::debug('OrderData',[$object]);

      if($files != null) {
        foreach ($files as $file) {
          $file_type = $file->getClientMimeType();
          $original_filename = $file->getClientOriginalName();
          $path = $file->storeAs('ArticleLinks/' . sha1($object->id), $original_filename);
          $object->attachments()->create([
          'file_path' => $path,
          'file_type' => $file_type,
          'document_type' => 'links_file',
          'user_id' =>  $object->seller_id,
          'relatable_id' => $object->buyer_id
      ]);
      }

      }

      // $object->statuses()->attach($request->order_status, ['user_id' => $buyer->id]);
      $orderItemData = [
        'title' => $siteinfo->title,
        'with_articles' => $site_article_included,
        'domain_name' => $siteinfo->domain_article_link,
        'site_id' => $siteinfo->id,
        'url' => $url,
        'keywords' => $keywords,
        'docs_url' => $docs_url,
        'price_with_admin_percentage' => $price_with_admin_percentage,
        'price_without_admin_percentage' => $price_without_admin_percentage,
        'moz_da' => $siteinfo->moz_da,
        'semrush_as' => $siteinfo->semrush_as,
        'semrush_trafic' => $siteinfo->semrush_trafic,
        'ahref_dr' => $siteinfo->ahref_dr,
        'ahref_trafic' => $siteinfo->ahref_trafic,
        'ahref_reffering_domain' => $siteinfo->ahref_reffering_domain,
        'ahref_linked_domains' => $siteinfo->ahref_linked_domains,
      ];
      Log::debug('OrderData',$orderItemData);
      $object->OrderItems()->create($orderItemData);

      DB::commit();
      return $object;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }
  public function reviews(): HasMany
  {
    return $this->hasMany(Review::class);
  }

  public function paymentMethod(): BelongsTo
  {
    return $this->belongsTo(AccountConfig::class,'payment_id','id');
  }
}

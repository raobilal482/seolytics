<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Notifications\UserRegisteredToAdmin;
use Digikraaft\ReviewRating\Events\ReviewCreatedEvent;
use Digikraaft\ReviewRating\Models\Review;
use Digikraaft\ReviewRating\Traits\HasReviewRating;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
  const DEV_ADMIN = 'dev-admin';
  const ADMIN = 'admin';
  const SALES_MANAGER = 'Sales Manager';
  const SUPPORT_MANAGER = 'Support Manager';
  const SELLER = 'Seller';
  const BUYER = 'Buyer';
  use HasApiTokens, HasFactory, Notifiable, HasRoles;
  use HasReviewRating;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */
  protected $fillable = [
    'first_name',
    'last_name',
    'sebt_batch_number',
    'phone_number',
    'whatsaap',
    'current_role',
    'email',
    'password',
    'email_verified_at',
    'identity_number',
    'is_active',
    'status'
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var array<int, string>
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * The attributes that should be cast.
   *
   * @var array<string, string>
   */
  protected $casts = [
    'email_verified_at' => 'datetime',
    'password' => 'hashed',
  ];

  public function notification_created_for()
  {
    return $this->hasMany(Notification::class, 'created_for');
  }

  public function notification_created_by(){
    return $this->hasMany(Notification::class, 'created_by');
  }

  public function comments()
  {
    return $this->hasMany(TicketComment::class, 'user_id');
  }

  public function getRoleIdsAttribute()
  {
    return $this->roles()->pluck('role_id')->toArray();
  }

  public function attachments()
  {
    return $this->morphToMany(Attachment::class, 'attachmentable');
  }

  public function identify_file()
  {
    return $this->attachments->where('document_type', 'identify')->first();
  }

  public function displayName()
  {
    return $this->first_name . ' ' . $this->last_name;
  }
  public function displayEmail()
  {
    return $this->email;
  }

  public function seller_orders()
  {
    return $this->hasMany(Order::class, 'seller_id');
  }
  public function buyer_orders()
  {
    return $this->hasMany(Order::class, 'buyer_id');
  }

  public function orderdisputesusers()
  {
    return $this->hasMany(OrderDispute::class, 'created_by');
  }

  public static function createUser($input_request)
  {
    DB::beginTransaction();
    try {
      $role_requested = Role::where('name', $input_request['register_type'])
        ->first();

      $object = self::create($input_request);

      $role_arr = array($role_requested);
      $file = $input_request['identity_file'];
      $file_type = $file->getClientMimeType();
      $path = $file->store('register/' . sha1($object->id));
      $object->attachments()->create([
        'file_path' => $path,
        'file_type' => $file_type,
        'document_type' => 'identify',
      ]);
      $object->assignRole($role_arr);

      $admin_user = self::getAdminUser();
      // $admin_user->notify(new UserRegisteredToAdmin($object));
      // event(new Registered($object));
      DB::commit();
      return $object;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }

  public static function updateUser($input_request, $id)
  {
    DB::beginTransaction();
    try {
      $role_requested = Role::where('name', $input_request['register_type'])
        ->first();

      $user = User::updateOrCreate(
        ['id' => $id],
        $input_request
      );

      $role_arr = array($role_requested);
      if (isset($input_request['identity_file'])) {
        $file = $input_request['identity_file'];
        $file_type = $file->getClientMimeType();
        $path = $file->store('register/' . sha1($user->id));
        $user->attachments()->create([
          'file_path' => $path,
          'file_type' => $file_type,
          'document_type' => 'identify',
        ]);
      }
      $user->assignRole($role_arr);

      DB::commit();
      return $user;
    } catch (\Throwable $th) {
      DB::rollBack();
      $message = $th->getMessage();
      Log::debug('message', [$message]);
      return $message;
    }
  }

  public function chats()
  {
    return $this->hasMany(Chat::class);
  }
  public function receiver_messages(){
    return $this->hasMany(Message::class, 'receiver_id','id');
  }

  public function sender_messages(){
    return $this->hasMany(Message::class, 'sender_id');
  }

  public static function getAdminUser()
  {
    return self::role(self::ADMIN)->first();
  }

  public function ticketsAssigned()
  {
    return $this->hasMany(Ticket::class, 'assigned_to');
  }
  public function ticketsCreated()
  {
    return $this->hasMany(Ticket::class, 'created_by');
  }

  public static function getSupportUser()
  {
    return self::role(self::SUPPORT_MANAGER)->first();
  }
  public function reviewsRelates(): MorphMany
  {
    return $this->morphMany(Review::class, 'reviews', 'model_type', 'id');
  }

  // Has Review rating overwrite

  public function review(string $review, User $author, ?float $rating = null, ?string $title = null, $order_id = null): self
  {
    return $this->createReview($review, $author, $rating, $title, $order_id);
  }

  private function createReview($review, $author, $rating, $title, $order_id)
  {
    $keyName = $author->getKeyName();
    $createdReview = $this->reviews()->create([
      'review' => $review,
      'author_id' => $author->$keyName,
      'author_type' => $author->getMorphClass(),
      'rating' => $rating,
      'title' => $title,
      'order_id' => $order_id
    ]);

    event(new ReviewCreatedEvent($createdReview));

        return $this;
    }
    public function fund(): HasOne
    {
      return $this->hasOne(Fund::class);
    }

    public function seller_sites(): HasMany
    {
      return $this->hasMany(Site::class,'seller_id','id');
    }

    public function balance():HasOne
    {
      return $this->hasOne(Balance::class);
    }

    public function deposits(): HasMany
    {
      return $this->hasMany(BalanceDeposit::class);
    }

    public function withdrawals(): HasMany
    {
      return $this->hasMany(BalanceWithdraw::class);
    }


    public static function checkAdminBalance($without_percentage=false){

      $contributer_sites = Site::where('is_active',true)->whereHas('siteOwnershipType', function ($query) {
        $query->where('slug', SiteOwnershipType::SLUG_PREFIX . 'contributer');
      })->count();
      $setting_fund_value = Setting::getSettingByKey('contributer_seller_fund');
      $contributer_site_amount = $contributer_sites * $setting_fund_value;

      $orders = Order::
      // where([
      //   'seller_id' => $seller_id->id,
      //   'is_eligible_withdrawal_amount' => true,
      //   'is_request_withdrawal_amount' => true,
      //   'is_sending_withdrawal_amount' => true
      // ])->
      whereHas('statuses', function ($query) {
        $query->where('slug', OrderStatus::SLUG_PREFIX . 'order_completed');
      })->get();

      $funds = Fund::sum('amount');
      $orders_amount=0;
      $orders_actual=0;
      foreach ($orders as $order) {
        $orders_amount += $order->total_items_price;
        $orders_actual+= $order->OrderItems()->sum('price_without_admin_percentage');
      }
      if($without_percentage){
        $orders_amount =$orders_actual;
      }
      $total = $contributer_site_amount + $orders_amount + $funds;
      return $total;
    }


}

<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\General\AccountConfigController;
use App\Http\Controllers\Admin\General\AdminFundController;
use App\Http\Controllers\Admin\General\AdminTicketController;
use App\Http\Controllers\Admin\General\CategoryController;
use App\Http\Controllers\Admin\General\LanguageController;
use App\Http\Controllers\Admin\General\SettingController;
use App\Http\Controllers\Admin\Shop\Buyer\BuyerController;
use App\Http\Controllers\Admin\Shop\Order\AdminOrderController;
use App\Http\Controllers\Admin\Shop\Order\DisputeController;
use App\Http\Controllers\Admin\Shop\Order\OrderController;
use App\Http\Controllers\Admin\Shop\Order\SellerOrderController;
use App\Http\Controllers\Admin\Shop\Site\AdminSiteController;
use App\Http\Controllers\Admin\User\PermissionController;
use App\Http\Controllers\Admin\User\RoleController;
use App\Http\Controllers\Admin\User\UserController;
use App\Http\Controllers\Admin\WithDrawal\AdminWithDrawalController;
use App\Http\Controllers\AdminOrderDisputeController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\DisputeCommentController;
use App\Http\Controllers\FileDownloadController;
use App\Http\Controllers\Notifications\NotificationController;
use App\Http\Controllers\OrderDisputeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisteredUser\Buyer\Chat\BuyerChatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisteredUser\Buyer\DashboardController as BuyerDashboardController;
use App\Http\Controllers\RegisteredUser\Buyer\Shop\FundController as ShopFundController;
use App\Http\Controllers\RegisteredUser\Buyer\Shop\OrderController as ShopOrderController;
use App\Http\Controllers\RegisteredUser\Buyer\Shop\ReviewController as ShopReviewController;
use App\Http\Controllers\RegisteredUser\Buyer\Shop\SiteController;
use App\Http\Controllers\RegisteredUser\Common\MessageController;
use App\Http\Controllers\RegisteredUser\Common\TicketController as CommonTicketController;
use App\Http\Controllers\RegisteredUser\Seller\Chat\SellerChatController;
use App\Http\Controllers\RegisteredUser\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\RegisteredUser\Seller\Shop\FundController;
use App\Http\Controllers\RegisteredUser\Seller\Shop\OrderController as SellerShopOrderController;
use App\Http\Controllers\RegisteredUser\Seller\Shop\ReviewController;
use App\Http\Controllers\RegisteredUser\Seller\Shop\SiteController as SellerShopSiteController;
use App\Http\Controllers\RegisteredUser\Seller\WithDrawal\WithDrawalController;
use App\Http\Controllers\UserProfileController;
use App\Models\OrderDispute;
use App\Models\SiteOwnershipType;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('info', function () {
  return phpinfo();
});
// Google
Route::get('firstrequest',[UserController::class,'firstrequest'])->name('firstrequest');
Route::get('/auth/google/callback', [UserController::class, 'handleCallback']);
Route::get('/getuserdata', [UserController::class,'getuserdata'])->name('getuserdata');


// Facebook
Route::get('login/facebook', [UserController::class, 'fb_redirect'])->name('login.facebook');
Route::get('facebook/callback', [UserController::class, 'fb_callback']);


Route::get('/', function () {
  $pageConfigs = ['myLayout' => 'blank'];
  return view('auth.login', ['pageConfigs' => $pageConfigs]);
})->middleware('guest')->name('index');
Auth::routes(['verify' => true]);


Route::middleware(['auth', 'verified'])
  ->name('authenticated.')
  ->group(function () {
    Route::middleware(['auth'])
      ->group(function () {
        Route::get('/download-file/{attachment}',[FileDownloadController::class,'downloadfile'])->name('download.attachment');

        Route::middleware(['admin_only'])
          ->prefix('admin')
          ->name('admin.')
          ->group(function () {
            Route::get('dashboard', [DashboardController::class, 'index'])
              ->name('dashboard');
            Route::resource('notification', NotificationController::class);
            Route::prefix('general')
              ->name('general.')
              ->group(function () {
                Route::match(['GET', 'POST'], 'settings', [SettingController::class, 'settings'])
                  ->name('settings')
                  ->middleware(['can:manage-settings']);
                Route::middleware(['can:view-category'])
                  ->group(function () {
                    Route::name('categories.')
                      ->prefix('categories')
                      ->group(function () {
                        Route::get('category-management', [CategoryController::class, 'CategoryManagement'])
                          ->name('category-management');
                      });
                    Route::resource('categories', CategoryController::class);
                  });
                Route::middleware(['can:view-language'])
                  ->group(function () {
                    Route::name('languages.')
                      ->prefix('languages')
                      ->group(function () {
                        Route::get('language-management', [LanguageController::class, 'LanguageManagement'])
                          ->name('language-management');
                      });
                    Route::resource('languages', LanguageController::class);
                  });
                Route::middleware(['can:view-account-config'])
                  ->group(function () {
                    Route::name('accountconfig.')
                      ->prefix('accountconfigs')
                      ->group(function () {
                        Route::get('account-config-management', [AccountConfigController::class, 'AccountConfigManagement'])
                          ->name('account-config-management');
                      });
                    Route::resource('accountconfig', AccountConfigController::class);
                  });
                Route::name('sites.')->prefix('sites')->group(function () {
                  Route::get('site-management', [AdminSiteController::class, 'SiteManagement'])->name('site-management');
                  Route::post('ownership-verify/{site}', [AdminSiteController::class, 'OwnershipVerify'])->name('ownership-verify');
                });
                Route::resource('sites', AdminSiteController::class);
                Route::name('orders.')->prefix('orders')->group(function () {
                  Route::get('order-management', [AdminOrderController::class, 'OrderManagement'])->name('order-management');
                  Route::get('/', [AdminOrderController::class, 'index'])->name('index');
                  Route::get('/create', [AdminOrderController::class, 'create'])->name('create');
                  Route::post('/', [AdminOrderController::class, 'store'])->name('store');
                  Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
                  Route::get('/{order}/edit', [AdminOrderController::class, 'edit'])->name('edit');
                  Route::put('/{order}', [AdminOrderController::class, 'update'])->name('update');
                  Route::delete('/{order}', [AdminOrderController::class, 'destroy'])->name('destroy');
                });
                Route::middleware(['can:view-fund'])
                ->group(function () {
                  Route::name('funds.')->prefix('funds')->group(function () {
                    Route::get('history-management', [AdminFundController::class, 'fundHistoryManage'])->name('history-management');
                    Route::get('histroy', [AdminFundController::class, 'index'])->name('history');
                  });
                });
                Route::middleware(['can:view-ticket'])
                  ->group(function () {
                    Route::name('tickets.')->prefix('tickets')->group(function () {
                      Route::get('ticket-management', [AdminTicketController::class, 'ticketmanagement'])->name('ticket-management');
                      Route::get('/', [AdminTicketController::class, 'index'])->name('index');
                      Route::get('/create', [AdminTicketController::class, 'create'])->name('create');
                      Route::post('/', [AdminTicketController::class, 'store'])->name('store');
                      Route::get('/{ticket}', [AdminTicketController::class, 'show'])->name('show');
                      Route::get('/{ticket}/edit', [AdminTicketController::class, 'edit'])->name('edit');
                      Route::put('/{ticket}', [AdminTicketController::class, 'update'])->name('update');
                      Route::delete('/{ticket}', [AdminTicketController::class, 'destroy'])->name('destroy');
                    });
                  });
                  Route::resource('comments', CommentController::class);
                  Route::middleware(['can:view-dispute'])
                  ->group(function () {
                    Route::name('disputes.')->prefix('disputes')->group(function () {
                      Route::get('dispute-management', [DisputeController::class, 'disputemanagement'])->name('dispute-management');
                    });
                    Route::resource('disputes', DisputeController::class);
                  });
                    Route::resource('dispute-comments', DisputeCommentController::class);
              });
            Route::prefix('manage')
              ->name('manage.')
              ->group(function () {
                Route::middleware(['can:view-permission'])
                  ->group(function () {
                    Route::name('permissions.')
                      ->prefix('permissions')
                      ->group(function () {
                        Route::get('permission-management', [PermissionController::class, 'PermissionManagement'])->name('permission-management');
                      });
                    Route::resource('permissions', PermissionController::class);
                  });
                Route::middleware(['can:view-role'])
                  ->group(function () {
                    Route::name('roles.')
                      ->prefix('roles')
                      ->group(function () {
                      });
                    Route::resource('roles', RoleController::class);
                  });

                Route::middleware(['can:view-user'])
                  ->group(function () {
                    Route::name('users.')
                      ->prefix('users')
                      ->group(function () {
                        Route::get('user-management', [UserController::class, 'UserManagement'])->name('user-management');
                        Route::get('toggle-status', [UserController::class, 'toggleStatus'])->name('toggleStatus');

                      });
                    Route::resource('users', UserController::class);
                  });

                  Route::get('approved-admin/{seller_id}',[AdminWithDrawalController::class,'adminApprovedAmmountSellerManagement'])->name('approved.seller.amount.create');
                  Route::get('approved-admin/index/{seller}',[AdminWithDrawalController::class,'index'])->name('approved.seller.amount');
                  Route::post('approved-admin-to-seller-payment',[AdminWithDrawalController::class,'approvedAdminSellerPaymentVerify'])->name('approved.admin.to.seller.payment');



              });
          });
        Route::middleware(['registered_user_only'])
          ->prefix('user')
          ->name('user.')
          ->group(function () {
            Route::name('profile.')
            ->prefix('profile')
            ->group(function () {
              Route::resource('profile', ProfileController::class);

            });

            Route::name('tickets.')
              ->prefix('tickets')
              ->group(function () {
                Route::get('ticket-management', [CommonTicketController::class, 'TicketManagement'])
                  ->name('ticket-management');
              });
            Route::resource('tickets', CommonTicketController::class);
            Route::resource('comments', CommentController::class);
            Route::name('disputes.')
              ->prefix('disputes')
              ->group(function () {
                Route::get('dispute-management', [OrderDisputeController::class, 'DisputeManagement'])
                  ->name('dispute-management');
              });
              Route::resource('dispute-comments', DisputeCommentController::class);

              Route::resource('disputes', OrderDisputeController::class);

            Route::name('chats.')
            ->prefix('chats')
            ->group(function () {
              Route::get('chat-management/{buyer_id?}/{seller_id?}', [ChatController::class, 'ChatManagement'])
              ->name('chat-management');
              Route::resource('messages', MessageController::class);
            });
            Route::resource('chats', ChatController::class);




            Route::resource('notification', NotificationController::class);


            Route::middleware(['seller_only'])
              ->prefix('seller')
              ->name('seller.')
              ->group(function () {

                Route::get('dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
                Route::name('sites.')->prefix('sites')->group(function () {
                  Route::get('site-management', [SellerShopSiteController::class, 'SiteManagement'])->name('site-management');
                  Route::post('ownership-verify/{site}', [SellerShopSiteController::class, 'OwnershipVerify'])->name('ownership-verify');
                });

                Route::resource('sites', SellerShopSiteController::class);

                Route::name('funds.')->prefix('funds')->group(function () {
                  Route::get('fund-management', [FundController::class, 'FundManagement'])->name('fund-management');


                });
                Route::resource('funds', FundController::class);


                Route::name('orders.')
                  ->prefix('orders')
                  ->group(function () {
                    Route::get('order-management', [SellerShopOrderController::class, 'OrderManagement'])->name('order-management');
                    Route::post('{order}/status',[SellerShopOrderController::class,'status'])->name('status');

                  });
                Route::resource('orders', SellerShopOrderController::class);

                Route::name('chats.')
                ->prefix('chats')
                ->group(function () {
                  Route::get('chat-management/{buyer_id}/{seller_id}', [SellerChatController::class, 'ChatManagement'])
                    ->name('chat-management');
                });
              Route::resource('chats', SellerChatController::class);


                Route::name('reviews.')
                ->prefix('reviews')
                ->group(function () {
                   Route::get('reviews-management',[ReviewController::class,'reviewManagement'])->name('management');
                });
                Route::resource('reviews', ReviewController::class);

                Route::get('find-site-ownership/{siteOwnershipType}',[SiteOwnershipType::class,'findSiteOwnerShip'])->name('find.site.ownership');


                Route::name('withdrawal-request.')
                ->prefix('withdrawal-request')
                ->group(function () {
                   Route::get('withdrawal-request-management',[WithDrawalController::class,'withDrawalManagement'])->name('management');

                });

                Route::resource('withdrawal-request', WithDrawalController::class);
                Route::post('withdrawal-request-to-admin',[WithDrawalController::class,'withDrawalRequestToAdmin'])->name('request.to.admin');

                Route::get('withdrawal-history',[WithDrawalController::class,'withdrawalHistory'])->name('history');
                Route::get('withdrawal-history-list',[WithDrawalController::class,'withdrawalHistoryList'])->name('history.list');

              });
            Route::middleware(['buyer_only'])
              ->prefix('buyer')
              ->name('buyer.')
              ->group(function () {
                Route::get('dashboard', [BuyerDashboardController::class, 'index'])
                  ->name('dashboard');

                Route::name('sites.')
                  ->middleware(['can:view-site'])
                  ->prefix('sites')
                  ->group(function () {
                    Route::get('site-management', [SiteController::class, 'SiteManagement'])
                      ->name('site-management');

                  });

                  Route::name('chats.')
                  ->prefix('chats')
                  ->group(function () {
                    Route::get('chat-management/{buyer_id?}/{seller_id?}', [BuyerChatController::class, 'ChatManagement'])
                      ->name('chat-management');
                      Route::get('getintialchats/{buyer_id?}/{seller_id?}',[BuyerController::class,'GetIntialChat'])->name('get-intial-chat');
                  });
                Route::resource('chats', BuyerChatController::class);



                Route::resource('sites', SiteController::class);
                Route::name('funds.')->prefix('funds')->group(function () {
                  Route::get('fund-management', [ShopFundController::class, 'FundManagement'])->name('fund-management');


                });
                Route::resource('funds', ShopFundController::class);
                Route::name('orders.')
                  ->middleware(['can:view-order'])
                  ->prefix('orders')
                  ->group(function () {
                    Route::get('order-management', [ShopOrderController::class, 'OrderManagement'])
                      ->name('order-management');
                    // Route::post('/placeorder/{id}', [ShopOrderController::class, 'placeorder'])
                    //   ->name('placeorder');
                      Route::post('{order}/status',[ShopOrderController::class,'status'])->name('status');
                  });
                // Route::get('jazz-payment/{order}/{site}',[ShopOrderController::class,'orderConfirmed'])->name('jazz.payment');
                // Route::post('order-confirmed',[ShopOrderController::class,'orderConfirmedJazz'])->name('order.confirmed');
                // Route::post('instant-payment',[ShopOrderController::class,'instantPayment'])->name('order.instant.payment');
                Route::resource('orders', ShopOrderController::class);
                Route::name('reviews.')
                ->prefix('reviews')
                ->group(function () {
                   Route::get('reviews-management',[ShopReviewController::class,'reviewManagement'])->name('management');
                });
                Route::resource('reviews', ShopReviewController::class);
              });

          });
      });
  });

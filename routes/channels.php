<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('newmessage', function (User $user) {
  return true;
});

Broadcast::channel('pushmessagenotification', function (User $user) {
  return true;
});
Broadcast::channel('testingnotification', function (User $user) {
  return true;
});


// Broadcast::channel('buyerorderplacenotification', function (User $user) {
//   return true;
// });
// Broadcast::channel('adminorderplacenotification', function (User $user) {
//   return true;
// });

// Broadcast::channel('sellerorderplacenotification.{sellerId}', function (User $user, int $sellerId) {
//   return (int) $user->id === (int) $sellerId;
// });

// Broadcast::channel('adminorderplacenotification.{created_for}', function ($user, $created_for) {
//   return $user->id === User::findOrNew($created_for)->id;
// });

// Broadcast::channel('adminorderstatuschangenotification.{created_for}', function (User $user, int $created_for) {
//   return (int) $user->id === (int) $created_for;
// });

// Broadcast::channel('adminticketcreatenotification.{created_for}', function ($user, $created_for) {
//   return $user->id === User::findOrNew($created_for)->id;
// });
// Broadcast::channel('admindisputecreatenotification.{created_for}', function (User $user, int $created_for) {
//   return (int) $user->id === (int) $created_for;
// });

// Broadcast::channel('sellerorderstatuschangenotification.{created_for}', function (User $user, int $created_for) {
//   return (int) $user->id === (int) $created_for;
// });

// Broadcast::channel('sellerticketcreatenotification.{created_for}', function ($user, $created_for) {
//   return $user->id === User::findOrNew($created_for)->id;
// });

// Admin notification
Broadcast::channel('adminorderplacenotification.{created_for}', function ($user, $created_for) {
  return $user->id === User::findOrNew($created_for)->id;
});

Broadcast::channel('adminorderstatuschangenotification.{created_for}', function ($user, int $created_for) {
  return (int) $user->id === (int) $created_for;
});

Broadcast::channel('adminticketcreatenotification.{created_for}', function ($user, $created_for) {
  return $user->id === User::findOrNew($created_for)->id;
});
Broadcast::channel('admindisputecreatenotification.{created_for}', function ($user, $created_for) {
  return $user->id === User::findOrNew($created_for)->id;
});





//Seller Notification
Broadcast::channel('sellerorderstatuschangenotification.{created_for}', function (User $user, int $created_for) {
  return (int) $user->id === (int) $created_for;
});

Broadcast::channel('sellerticketcreatenotification.{created_for}', function ($user, $created_for) {
  return $user->id === User::findOrNew($created_for)->id;
});
Broadcast::channel('sellerdisputecreatenotification.{created_for}', function (User $user, int $created_for) {
  return (int) $user->id === (int) $created_for;
});

//Buyer Notification
Broadcast::channel('buyerorderstatuschangenotification.{created_for}', function (User $user, int $created_for) {
  return (int) $user->id === (int) $created_for;
});

Broadcast::channel('buyerticketcreatenotification.{created_for}', function ($user, $created_for) {
  return $user->id === User::findOrNew($created_for)->id;
});
Broadcast::channel('buyerdisputecreatenotification.{created_for}', function (User $user, int $created_for) {
  return (int) $user->id === (int) $created_for;
});

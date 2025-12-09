<?php

namespace App\OAuth;

use App\Helpers\Helpers;
use Illuminate\Http\Request;
use App\Models\SocialAccount;
use App\Models\AccountType;
use App\Models\SocialAccountUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

/**

FacebookApi
 */
class FacebookOAuth
{
  private $client_id;
  private $client_secret;
  private $redirect_uri;
  private $scopes;
  private $base_url = "https://graph.facebook.com/v18.0/";
  private $oauthUrl = "https://www.facebook.com/v18.0/dialog/oauth";
  public function __construct()
  {
    //  $data = AccountType::where('name', 'facebook')->first(); // Get Facebook credentials

    $this->client_id = env('FACEBOOK_CLIENT_ID');
    $this->client_secret = env('FACEBOOK_CLIENT_SECRET');
    $this->redirect_uri = env('FACEBOOK_REDIRECT_URI');
    $this->scopes = 'email';
  }

  /**
Method redirect to Login facebook Screen Step 1 *
@return AccessToken
   */
  public function oauthRedirect()
  {
    // Generate a random state string
    $state = Helpers::state_generator();
    // Store the state string in the session
    session(['state' => $state]);
    return "{$this->oauthUrl}?client_id={$this->client_id}&redirect_uri={$this->redirect_uri}&state=$state&scope={$this->scopes}";
  }
  /**
Method access_token Step 3 *
@param $code $code [explicite description] *
@return void
   */
  private function access_token($code)
  {
    $tokenRequestData = [
      'code' => $code,
      'client_id' => $this->client_id,
      'client_secret' => $this->client_secret,
      'redirect_uri' => $this->redirect_uri,
    ];
    // Make the request to obtain the access token
    $response = Http::asForm()->withHeaders([
      // 'Content-Type' => 'application/x-www-form-urlencoded',
    ])->post("{$this->base_url}oauth/access_token", $tokenRequestData);
    // Parse the response
    $data = $response->json();
    if ($response->status() === 400) {
      // Handle 400 Bad Request error
      $errorMessage = $response->json('error'); // Assuming the error message is in the response JSON
      // Example: Redirect the user with an error message
      return redirect()->route('social.accounts.sync')->withErrors(['custom_error' => $errorMessage['message'] . 'Error Code: ' . $errorMessage['code'] . ". Please Contact Administrator"]);
    }
    // Get the access token, refresh token, and user ID
    $accessToken = $data['access_token'];
    return $accessToken;
  }
  /**
Method getProfileData Facebook Step 4 *
@return ProfileData */
  private function getProfileData($token)
  {
    $responseWithProfile = Http::post("{$this->base_url}me", [
      "fields" => "id,name",
      "access_token" => $token
    ]);
    return $responseWithProfile;
  }
  /**
Method callback for Facebook Step 2 *
@param Request $req [code] *
@return boolean
   */
  public function oauthcallback(Request $req)
  {
    // Mitigates CSRF attacks by verifying if the 'state' in the session matches the 'state' parameter in the request.
    // If true, assigns the 'code' from the request to the variable $code; otherwise, flashes an error message.
    if (session('state') == $req->state) {
      $code = $req->query('code');
    } else {
      Session::flash('oauth_code_error', 'State Not Match! Please Try Again Later');
      return false;
    }
    // Check if the code is present
    if (empty($code)) {
      Session::flash('oauth_code_error', 'Please Fill Credentials To Continue');
      return false;
    }
    Session::forget('state'); // Removes a specific variable  $accessToken = $this->access_token($code);
    // Profile fetch request
    $responseWithProfile = $this->getProfileData($accessToken);
    // dd($responseWithProfile);
    // Check the response
    if ($responseWithProfile->getStatusCode() == 200) {
      // Access the user profile
      $user_profile = $responseWithProfile->json();
      $userId = $user_profile['id'];
      $username = $user_profile['name'];
      // $account_type = AccountType::where('name', 'facebook')->first();
      // $UserSocialAccount = SocialAccount::create([
      //   'name' => $username,
      //   'account_id' => $userId,
      //   'access_token' => $accessToken,
      //   'refresh_token' => "NULL",
      //   'account_type_id' => $account_type->id,
      // ]);

      // Auth::user()->socialAccounts()->attach($UserSocialAccount->id, ['id' => Str::uuid()]);
      return true;
    } else {
      return false;
    }
  }
}

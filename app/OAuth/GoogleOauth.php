<?php

namespace App\OAuth;

use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleOauth
{

  private $client_id;
  private $client_secret;
  private $redirect_uri;
  private $scope;
  private $googleLoginUrl = 'https://accounts.google.com/o/oauth2/v2/auth?';
  private $hanldeCallbackUrl = 'https://oauth2.googleapis.com/token';
  private $getUserInfoUrl = 'https://www.googleapis.com/oauth2/v3/userinfo';

  public function __construct()
  {
    $this->client_id = config('constant.google.client_id');
    $this->client_secret = config('constant.google.client_secret');
    $this->redirect_uri = config('constant.google.redirect_uri');
    $this->scope = 'scope=email%20profile';
  }

  public function googleLogin()
  {
    return "{$this->googleLoginUrl}response_type=code&client_id={$this->client_id}&redirect_uri={$this->redirect_uri}&{$this->scope}&access_type=offline&prompt=consent";
  }

  public function handleCallback(HttpRequest $request)
  {
    $authorizationCode = $request->code;
    $response = Http::post($this->hanldeCallbackUrl, [
      'grant_type' => 'authorization_code',
      'client_id' => $this->client_id,
      'client_secret' => $this->client_secret,
      'redirect_uri' => $this->redirect_uri,
      'code' => $authorizationCode,
    ]);

    $token = $this->getAccessToken($response);
    Log::info("Response Token",['token'=>$token]);

    if ($token != null) {
      // return redirect()->route('getuserdata', ['access_token' => $token]);
      return $token;
    } else {
      // return response()->json(['error' => 'Unable to obtain access token'], $response->status());
    }
  }

  public function getAccessToken($response)
  {
    $accessToken = null;
    if ($response->successful()) {
      $data = $response->json();
      $accessToken = $data['access_token'];
      return $accessToken;
    } else {
      return $accessToken;
    }
  }

  public function getUserInfo(HttpRequest $request)
  {
    $accessToken = $request->access_token;
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . $accessToken,
    ])->get($this->getUserInfoUrl);
    Log::info("Response",['response'=>$response]);

        // return $response;
    if ($response->successful()) {
        $userInfo = $response->json();
        // Handle user information
        Log::info("Message",[$userInfo]);
        // dd($userInfo);
        return response()->json($userInfo);
    } else {
        // Handle the error
        return response()->json(['error' => 'Unable to fetch user information'], $response->status());
    }
  }
}

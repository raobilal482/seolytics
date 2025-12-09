<?php
namespace App\Payment;

use App\Models\AccountType;
use Exception;
use Stripe\Exception\CardException;
use Stripe\StripeClient;

class StripeHandler{
  private $stripe;
  public function __construct() {
    $acount_type=AccountType::where('slug','accounttype_stripe')->first();
  //  dd( $acount_type);
    $account_config=$acount_type->account_config->client_secret;
    $this->stripe = new StripeClient($account_config);
  }

  /**
   * createToken
   *
   * @param  mixed $cardData
   * @return void
   */
  public function createTokenStripe($cardData)
  {
      $token = null;
      try {
          $token = $this->stripe->tokens->create([
              'card' => [
                  'number' => $cardData['cardNumber'],
                  'exp_month' => $cardData['month'],
                  'exp_year' => $cardData['year'],
                  'cvc' => $cardData['cvv']
              ]
          ]);
      } catch (CardException $e) {
          $token['error'] = $e->getError()->message;
      } catch (Exception $e) {
          $token['error'] = $e->getMessage();
      }
      return $token;
  }

  /**
   * createCharge
   *
   * @param  mixed $tokenId
   * @param  mixed $amount
   * @param  mixed $description
   * @return void
   */
  public function createCharge($tokenId=null, $amount,$description=null)
  {
      $charge = null;
      try {
          $charge = $this->stripe->charges->create([
              'amount' =>  floatval($amount)*100,
              'currency' => 'usd',
              'source' => $tokenId,
              'description' => $description
          ]);
      } catch (Exception $e) {
          $charge['error'] = $e->getMessage();
      }
      return $charge;
  }
}


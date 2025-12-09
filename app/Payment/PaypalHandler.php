<?php
namespace App\Payment;

use App\Models\AccountConfig;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalHandler{
  private $providor;
  public function __construct($accountConfigid) {
    $accountConfig=AccountConfig::find(2);
    // Log::info('Message',[$accountConfig]);
    // dd($accountConfigid);
    $client_id=$accountConfig->client_id;
    $client_secret=$accountConfig->client_secret;

    $this->providor = new PayPalClient;
      $config = [
        'mode'    => 'sandbox',
        'sandbox' => [
            'client_id'         => $client_id,
            'client_secret'     => $client_secret,
            // 'app_id'            => 'APP-80W284485P519543T',
        ],

        'payment_action' => 'Sale',
        'currency'       => 'USD',
        'notify_url'     => 'http://seolytics.local/user/buyer/sites/1',
        'locale'         => 'en_US',
        'validate_ssl'   => false,
    ];

   $this->providor->setApiCredentials($config);
  }

  /**
   * accessTokenPaypal
   *
   * @return void
   */
  public function accessTokenPaypal()
  {
      $this->providor->getAccessToken();
  }

  /**
   * createOrderPaypal
   *
   * @param  mixed $amount
   * @return void
   */
  public function createOrderPaypal($amount)
  {

      $data = [
      //   "application_context" => [
      //   //   "brand_name"=> "walmart",
      //   //   "locale"=> "en-US",
      //   //   "shipping_preference"=> "SET_PROVIDED_ADDRESS",
      //   //   "user_action"=> "SUBSCRIBE_NOW",
      //   //   "payment_method"=> [
      //   //     "payer_selected"=> "PAYPAL",
      //   //     "payee_preferred"=> "IMMEDIATE_PAYMENT_REQUIRED"
      //   // ],
      //     "return_url" => "http://seolytics.local/user/buyer/sites/1",
      //     "cancel_url" => "http://seolytics.local/user/buyer/sites/1"
      // ],

        "intent"=> "CAPTURE",
        "purchase_units"=>[
            [
                "amount"=>[
                  "currency_code"=> "USD",
                  "value"=> $amount

                ]
            ]
        ]

      ];

      // dump(json_encode($data));
      $order = $this->providor->createOrder($data);
      // dd($order);
      Log::debug('Paypal Order From Paypal Handler',$order);
      return $order;
  }


}

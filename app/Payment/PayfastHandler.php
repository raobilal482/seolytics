<?php

namespace App\Payment;

use App\Models\AccountConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PayFast\PayFastPayment;

class PayfastHandler
{
  private $merchant_id, $merchant_key , $phassprase;
  private $sandbox_url = 'https://sandbox.payfast.co.za​/eng/process';

  public function __construct($accountConfigid) {
    $accountConfig=AccountConfig::find($accountConfigid);
    $this->merchant_id=$accountConfig->client_id;
    $this->merchant_key=$accountConfig->client_secret;
    $this->phassprase=$accountConfig->details;
  }

  public function customPostRequest($data)
  {
    // $data['passPhrase']=$this->phassprase;
    $client = new \GuzzleHttp\Client();
    $client->post($this->sandbox_url, $data);
  }

  public function customPayfastIntegrate($data=[])
  {
      try {
        $payfast = new PayFastPayment(
          [
              'merchantId' => $this->merchant_id,
              'merchantKey' => $this->merchant_key,
              'passPhrase' => $this->phassprase,
              'testMode' => true
          ]
         );

      // $data = [
      //     'amount' => '100.00',
      //     'item_name' => 'Order#123'
      // ];

       $payfast->custom->createFormFields($data);

      } catch (\Throwable $e) {
        Log::debug('Payfast Error:',[$e]);
      }
  }


}


<?php
namespace App\Payment;

use Carbon\Carbon;

class JazzCashHandler
{

  protected $Integritysalt = '6xw58s6bvt'; //3z02903x21
  protected $pp_Language = "EN";
  protected $pp_MerchantID = "00249353"; //MC21526
  protected $pp_SubMerchantID = "";
  protected $pp_Password = "f4y9x32zz8"; //x49t73xa88
  protected $pp_TxnCurrency = "PKR";
  protected $ReturnURL = "https://katchery.com/payment?redirecturl=jazzcash";

  protected $MWalletTransaction_url_v2 = 'https://payments.jazzcash.com.pk/ApplicationAPI/API/2.0/Purchase/DoMWalletTransaction';
  protected $MWalletTransaction_url_v1 = "https://payments.jazzcash.com.pk/ApplicationAPI/API/Payment/DoTransaction";
  protected $transaction_status_inquiry = "https://payments.jazzcash.com.pk/ApplicationAPI/API/PaymentInquiry/Inquire";

  public function MWalletTransaction($uId, $orderSt, $transactionId, $accountNo, $amount, $previousTnxSt)
  {
      date_default_timezone_set("Asia/karachi");

      // refressh page
      $st = 0;
      $msg = "";

      $tnx_id = $transactionId;
      $tnxSt = $previousTnxSt;

      if ($tnxSt) {
          $TxnRefNo = $tnx_id;
      } else {
          $TxnRefNo = "I" . "T" . Carbon::now()->format('His'); //"T".Carbon::now()->format('YmdHis') . mt_rand(10, 100);
      }

      switch ($orderSt) {
          case "Pending":
              if ($tnxSt == null || $tnx_id == null) {
                  $msg = "";
                  $up = 1;
              } else {
                  switch ($tnxSt) {
                      case "124":
                      case "201":
                      case "157":
                          $msg = "Please hold transaction is in pending state or contact help line";
                          $up = 0;
                          break;
                      case "000":
                      case "121":
                      case "200":
                          $msg = 'You Certification is already confirmed';
                          $up = 0;
                          break;
                      default:
                          $msg = 'Transaction has been cancelled';
                          $up = 0;
                  }
              }
              break;
          case "Confirmed":
              $msg = "You can't pay since it is already Confirmed";
              $up = 0;
              break;
              // case "CANCELLED":
              //     $msg = "You can't pay for cancelled booking";
              //     $up = 0;
              //     break;
              // case "REQUEST_REFUNDED":
              //     $msg = 'This booking is in refund process';
              //     $up = 0;
              //     break;
              // case "REFUNDED":
              //     $msg = 'This booking has been refunded';
              //     $up = 0;
              //     break;
          default:
              $msg = 'Something went wrong!';
              $up = 0;
      }


      // $checkStatus = $this->tnxStatusInquiry($TxnRefNo);
      // $statusArray = json_decode($checkStatus["request_result"],true);

      if ($up == 1) {
          $amount = $amount * 100; //Last two digits will be considered as Decimal
          $billRef = $uId;
          $desc = "User # $uId,  has paid for the certification"; //$request->description;//"Description of transaction";
          $Language = $this->pp_Language;
          $TxnCurrency = $this->pp_TxnCurrency;
          $TxnDateTime = Carbon::now()->format('YmdHis'); //date('YmdHis');
          $TxnExpiryDateTime = Carbon::now()->addMinutes(10)->format('YmdHis'); //date('YmdHis', strtotime('+1 Days'));
          $TxnType = "MWALLET";
          $Version = '1.1';
          $SubMerchantID = "";
          //$DiscountedAmount = "";
          //$DiscountedBank = "";
          $ppmpf_1 = $accountNo;
          $ppmpf_2 = "";
          $ppmpf_3 = "";
          $ppmpf_4 = "";
          $ppmpf_5 = "";
          $ReturnURL = $this->ReturnURL;
          $hash = hash_hmac("sha256", $this->Integritysalt . "&" . $amount . '&' . $billRef . '&' . $desc . '&' . $Language . '&' . $this->pp_MerchantID . '&' . $this->pp_Password . '&' . $ReturnURL . '&' . $this->pp_TxnCurrency . '&' . $TxnDateTime . '&' . $TxnExpiryDateTime . '&' . $TxnRefNo . '&' . $TxnType . '&' . $Version . '&' . $ppmpf_1, $this->Integritysalt);

          $data = array(
              "pp_Version" => $Version,
              "pp_TxnType" => $TxnType,
              "pp_Language" => $this->pp_Language,
              "pp_MerchantID" => $this->pp_MerchantID,
              "pp_SubMerchantID" => $this->pp_SubMerchantID,
              "pp_Password" => $this->pp_Password,
              "pp_BankID" => "",
              "pp_ProductID" => "",
              "pp_TxnRefNo" => $TxnRefNo, //$this->pp_TxnRefNo,
              "pp_Amount" => $amount, //$this->pp_TxnRefNo,
              "pp_TxnCurrency" => $this->pp_TxnCurrency,
              "pp_TxnDateTime" => $TxnDateTime, //$this->pp_TxnDateTime,
              "pp_BillReference" => $billRef, //$this->pp_BillReference,
              "pp_Description" => $desc, //$this->pp_Description,
              "pp_TxnExpiryDateTime" => $TxnExpiryDateTime,
              "pp_ReturnURL" => $ReturnURL,
              "pp_SecureHash" => $hash,
              "ppmpf_1" => $ppmpf_1,
              "ppmpf_2" => "",
              "ppmpf_3" => "",
              "ppmpf_4" => "",
              "ppmpf_5" => ""
          );

          $callServer = $this->curl($data, $this->MWalletTransaction_url_v1);

          $response =  json_decode($callServer["request_result"], true);

          $tnxSt = $response_code = $response["pp_ResponseCode"];

          $msg = $response["pp_ResponseMessage"];
          //$st = "1";
          // add jazzcash cuccess condition
          // set server time to 2 minutes.
          //print_r($msg);

          // update tnx status
          if ($tnxSt == "000" || $tnxSt == "121" || $tnxSt == "200") {
              $verify_hash_result = $this->vefiryHash($response);
              if ($verify_hash_result) {
                  $st = 1;
              } else {
                  $msg = "Tnx has been cancelled due to invlaid hash please contact developer";
              }
          }
      }

      return [
          'status' => $st,
          'tnxStatus' => $tnxSt,
          'msg' => $msg
      ];
  }

  public function curl($data, $url)
  {
      $data = json_encode($data);
      $ch = curl_init($url);
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
          'Content-Type: application/json',
          'Content-Length: ' . strlen($data)
      ));
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_POST, true);
      curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
      //curl_setopt($ch, CURLOPT_HEADER, true);
      //curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      //curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
      //curl_setopt($ch, CURLOPT_HEADER, false);
      $result = curl_exec($ch);
      $request_http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
      curl_close($ch);
      // upon success update status + add payment status + save infrom from server + st 1 else 0
      $response = json_decode($result);

      return ['request_http_code' => $request_http_code, 'request_result' => $result];
  }

  public function vefiryHash($server_response)
  {
      // decode json to array
      //$HashArray = json_decode($server_response,true);
      $HashArray = $server_response;
      $serverHash = $HashArray["pp_SecureHash"];
      unset($HashArray["pp_SecureHash"]);
      ksort($HashArray);

      $SortedArray = $this->Integritysalt;

      foreach ($HashArray as $single) {
          if ($single != "undefined" and $single != null and $single != "") {
              $SortedArray .= "&" . $single;
          }
      }

      $Securehash = hash_hmac('sha256', $SortedArray, $this->Integritysalt);
      if (strcasecmp($serverHash, $Securehash) == 0) {
          return 1;
      } else {
          return 2;
      }
  }
}

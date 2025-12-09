@extends('layouts.emails')
@section('content')
<h1>Payment Withdraw Request Received</h1>

<p>Dear {{ $user->displayName() }},</p>

<p>We are writing to confirm that we have received your request to withdraw funds from your account on SEOLytics.</p>

<p>Withdraw Request Details:</p>
<ul>
  @php
  $amount = 0;
  $date =null;
  $payment =[];
  foreach ($eligibleorders as $order) {
    $amount += $order->OrderItems()->sum('price_without_admin_percentage');
    $payment = array_merge($payment,[$order->paymentMethod->account_type->name]);
    $date = $eligibleorders->last()->updated_at;
  }

  @endphp

  {{--  <li>Order Id: {{ $order->id }}</li>  --}}
  <li>Amount: {{ $amount }}</li>
  <li>Date Requested: {{ $date }}</li>
  <li>Payment Method:
        @foreach (array_unique($payment) as $item)
        {{ $item }}
        @endforeach
  </li>
</ul>


<p>Our team will process your request promptly. Please note that it may take 2 to 5 business days to complete the withdrawal.</p>

<p>If you have any questions or concerns regarding your withdrawal request, please feel free to reach out to our support team.</p>

<p>Thank you for using SEOLytics. We appreciate your business!</p>


@endsection

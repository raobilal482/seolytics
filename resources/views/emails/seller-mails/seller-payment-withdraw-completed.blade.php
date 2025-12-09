@extends('layouts.emails')
@section('content')
<h1>Payment Withdraw Completed</h1>

<p>Dear $seller->displayName(),</p>

<p>We are pleased to inform you that your payment withdrawal request has been successfully processed.</p>

<p>Withdrawal Details:</p>
<ul>
    <li>Amount: $seller->amount</li>
    <li>Date Processed: $seller->created_at</li>
    <li>Payment Method: $seller->payment_method</li>
</ul>

<p>The funds have been transferred to your designated account.</p>

<p>If you have any questions or concerns regarding this transaction, please don not hesitate to contact our support team.</p>

<p>Thank you for using SEOLytics. We appreciate your business!</p>


@endsection

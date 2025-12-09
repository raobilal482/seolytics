@extends('layouts.emails')
@section('content')
<h1>New Payment Withdraw Request Received</h1>

<p>Dear $admin->displayName(),</p>

<p>A new payment withdrawal request has been submitted by $seller->displayName() on SEOLytics.</p>

<p>Withdraw Request Details:</p>
<ul>
    <li>Seller Name: $seller->displayName()</li>
    <li>Amount: $seller->amount</li>
    <li>Date Requested: $seller->created_at</li>
    <li>Payment Method: $seller->payment_method</li>
</ul>

<p>Please review and process the withdrawal request accordingly. You can access the sellers account details and initiate the withdrawal from the admin dashboard.</p>

<p>If you require any further information or assistance regarding this request, please do not hesitate to reach out.</p>

<p>Thank you for your attention to this matter.</p>

@endsection

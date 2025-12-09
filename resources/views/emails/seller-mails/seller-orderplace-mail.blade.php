@extends('layouts.emails')
@section('content')
<h1>New Order Received - Guest Post Publication</h1>

<p>Dear {{ $seller->first_name }} {{ $seller->last_name }},</p>

<p>A new guest post order has been placed for your website on SEOLytics!</p>

<p>Details:</p>
<ul>
    <li>Order ID: {{ $order->id }}</li>
    <li>Order Date: {{ $order->created_at }}</li>
</ul>

<p>Please review and approve the guest post for publication.</p>

<p>You can access the order details directly by clicking on the following link:</p>
<p> <a href="{{ route('authenticated.user.seller.orders.show', $order->id) }}">Order Page Link</a></p>

<p>Contact the buyer directly for any queries or config('support.email')for assistance.</p>


@endsection

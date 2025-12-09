@extends('layouts.emails')
@section('content')
<h1>Order Confirmation - Guest Post Placement</h1>

<p>Dear {{ $buyer->first_name }} {{ $buyer->last_name }},</p>

<p>Your guest post order has been successfully placed on SEOLytics!</p>

<p>Details:</p>
<ul>
    <li>Order ID: {{ $order->id }}</li>
    <li>Order Date: {{ $order->created_at }}</li>
</ul>

<p>You can view your order details and track its progress by clicking on the following link:</p>
<p> <a href="{{ route('authenticated.user.buyer.orders.show', $order->id) }}">Order Page Link></a> </p>

<p>We will notify you once the publisher approves and publishes your guest post.</p>

<p>If you have any questions, contact us at {{ config('constant.support.email') }} .</p>

@endsection

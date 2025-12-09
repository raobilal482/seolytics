@extends('layouts.emails')
@section('content')
<h1>New Order Placed - Guest Post Publication</h1>

<p>Dear {{ $admin->first_name }} {{ $admin->last_name }},</p>

<p>A new guest post order has been placed on SEOLytics.</p>

<p>Details:</p>
<ul>
    <li>Order ID: {{ $order->id }}</li>
    <li>Order Date: {{ $order->created_at }}</li>
    <li>Buyer: {{ $buyer->first_name }} {{ $buyer->last_name }}</li>
    <li>Seller: {{ $seller->first_name }} {{ $seller->last_name }}</li>
</ul>

<p>You can review the order details and monitor its progress by clicking on the following link:</p>
<p><a href="{{ route('authenticated.admin.general.orders.show', $order->id) }}">Order Page Link></a></p>

@endsection

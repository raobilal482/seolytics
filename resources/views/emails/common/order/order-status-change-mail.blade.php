@extends('layouts.emails')
@section('content')
<h1>Guest Post Order Status Updated - {{ $order->id }}</h1>

<p>Dear {{ $user->first_name }} {{ $user->last_name }},</p>

<p>We are reaching out to inform you about a recent update regarding your guest post order {{ $order->id }} on SEOLytics.</p>

<p>Order Details:</p>
<ul>
    <li>Order ID: {{ $order->id }}</li>
    <li>Order Date: {{ $order->created_at }}</li>
    <li>Current Status:  {{ $last_status }} → {{ $previous_status }}</li>
</ul>

<p>If you have any questions or require further clarification regarding this update, please feel free to contact us at config('constant.support.email').</p>

<p>Thank you for choosing SEOLytics. We appreciate your trust in our platform for your guest post needs!</p>

@endsection

@extends('layouts.emails')
@section('content')
<h1>Dispute Created on Order - {{ '#'.$dispute->order->id }}</h1>

<p>Dear {{ $user->first_name }} {{ $user->last_name }},</p>

<p>We are writing to inform you that a dispute has been initiated regarding order {{ $dispute->order->id }} on SEOLytics.</p>

<p>Dispute Details:</p>
<ul>
    <li>Order ID: {{ $dispute->order->id }}</li>
    <li>Date Created: {{ $dispute->created_at }}</li>
</ul>

<p>Our team will review the dispute and work towards a resolution that is fair and satisfactory for both parties involved. We will keep you updated on the progress of the dispute resolution process.</p>

<p>If you have any additional information or evidence to support your case, please provide it within 48 hours.</p>

<p>Thank you for your cooperation and understanding.</p>


@endsection

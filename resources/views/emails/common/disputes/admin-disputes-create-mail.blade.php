@extends('layouts.emails')
@section('content')
<h1>New Dispute Created - {{ $dispute->order->id }}</h1>

<p>Dear {{ $admin->first_name }} {{ $admin->last_name }},</p>

<p>A new dispute has been created regarding order {{ $dispute->order->id }} on SEOLytics.</p>

<p>Dispute Details:</p>
<ul>
    <li>Order ID: {{ $dispute->order->id }}</li>
    <li>Date Created: {{ $dispute->created_at }}</li>
    <li>Initiated By: {{ $dispute->users->first_name }} {{ $dispute->users->last_name }}</li>
    {{--  <li>Initiator: {{ $dispute->assign->first_name }} {{ $dispute->assign->last_name }}</li>  --}}
</ul>

<p>Please review the dispute and initiate the necessary steps to facilitate a resolution. We aim to address the dispute promptly and fairly.</p>

<p>If you require any further information or assistance regarding this dispute, please do not hesitate to reach out.</p>

<p>Thank you for your attention to this matter.</p>


@endsection

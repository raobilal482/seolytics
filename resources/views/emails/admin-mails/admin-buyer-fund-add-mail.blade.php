@extends('layouts.emails')
@section('content')
<h1>Funds Added to Buyer Account</h1>

<p>Dear {{ $admin->displayName() }},</p>

<p>We are writing to inform you that funds have been successfully added to a buyers account on SEOLytics.</p>

<p>Buyer Details:</p>
<ul>
    <li>Buyer Name: {{ $buyer->displayName() }}</li>
    <li>Buyer Email: {{ $buyer->email }}</li>
    <li>Amount Added: {{ $fund->amount }}</li>
    <li>Date Added: {{ $fund->created_at }}</li>
</ul>

<p>Please ensure that the funds have been credited to the buyers account and reflect accurately in their balance.</p>

<p>Thank you for your attention to this matter.</p>

@endsection

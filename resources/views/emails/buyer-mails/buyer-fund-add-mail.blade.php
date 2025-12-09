@extends('layouts.emails')
@section('content')
<h1>Funds Added to Your Account at SEOLytics</h1>

<p>Dear {{ $user->displayName() }},</p>

<p>We are excited to inform you that funds have been successfully added to your account on SEOLytics!</p>

<p>Details:</p>
<ul>
    <li>Amount Added: {{ $fund->amount }}</li>
    <li>Date Added: {{ $fund->created_at }}</li>
</ul>

<p>Your updated account balance now reflects the added funds, allowing you to make purchases seamlessly.</p>

<p>If you have any questions or need assistance, please don not hesitate to contact our support team.</p>

<p>Thank you for using SEOLytics. We appreciate your business!</p>


@endsection

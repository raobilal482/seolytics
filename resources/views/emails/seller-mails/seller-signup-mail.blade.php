@extends('layouts.emails')
@section('content')
<h1>Welcome to SEOLytics - Seller Account Activation</h1>

<p>Dear {{ $user->displayName() }},</p>


<p>Welcome to SEOLytics! We are thrilled to have you onboard as a seller.</p>

<p>Your seller account has been successfully created. To activate your account and start selling quality backlinks on our platform, please click on the link below:</p>

<p>[Activation Link]</p>

<p>Once activated, you will be able to set up your account, list your websites, and begin reaching customers through SEOLytics.</p>

<p>If you have any questions or need assistance with your seller account, don not hesitate to reach out to our seller support team at config('constant.support.email').</p>

<p>We are excited to see your products on SEOLytics!</p>
@endsection

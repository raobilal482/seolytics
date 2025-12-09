@extends('layouts.emails')
@section('content')
<h1>Welcome to SEOLytics - Account Activation</h1>

<p>Dear {{ $user->displayName() }},</p>

<p>Thank you for signing up for an account with SEOLytics! We are excited to have you join our community of buyers.</p>

<p>Your account has been successfully created. To activate your account and start exploring our platform, please click on the link below:</p>

<p>[Activation Link]</p>

<p>Once activated, you will be able to browse websites, order quality backlinks, and enjoy all the features SEOLytics has to offer.</p>

<p>If you have any questions or need assistance, feel free to contact our support team at config('support.email').</p>

<p>Thank you for choosing SEOLytics. We look forward to working with you!</p>

<p>Happy browsing and buying!</p>
@endsection

@extends('layouts.emails')
@section('content')
    <p>Dear {{ $user->displayName() }},</p>

    <p>We are pleased to inform you that your account on SeoLytics is now active and fully operational.</p>

    <p>You can now access all features and services provided by SeoLytics. We appreciate your patience and cooperation
        throughout the account activation process.</p>

    <p>If you have any questions or require assistance while using our platform, please do not hesitate to contact our
        support team at <a href='mailto:{{ config('constant.support.email') }}'>{{ config('constant.support.email') }}</a> We
        are here to help you make the most of your experience with us.</p>

    <p>Thank you for choosing SeoLytics. We look forward to serving you!</p>
@endsection

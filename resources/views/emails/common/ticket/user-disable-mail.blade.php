@extends('layouts.emails')
@section('content')

    <p>Dear {{ $user->displayName() }},</p>

    <p>We hope this message finds you well.</p>

    <p>We regret to inform you that your account on SeoLytics has been disabled. After careful consideration and review, our
        team has found that there have been violations of our terms of service or community guidelines associated with your
        account.</p>

    <p>As a result, your account has been disabled, and you will no longer be able to access the services provided by
        SeoLytics. We understand that this may come as a disappointment, and we sincerely apologize for any inconvenience
        caused.</p>

        <p>If you believe this action was taken in error or if you have any questions regarding the disabling of your account,
          please feel free to contact our support team at <a href='mailto:{{ config('constant.support.email') }}'>{{ config('constant.support.email') }}</a> for further assistance.</p>


    <p>Thank you for your understanding.</p>
@endsection

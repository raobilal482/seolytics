@extends('layouts.emails')
@section('content')
<h1>{{ $ticket->subject }}</h1>

<p>Dear {{ $user->first_name }} {{ $user->last_name }},</p>

<p>Thank you for reaching out to us regarding {{ $ticket->subject }}. We appreciate your patience as we continue to address your inquiry.</p>

<p>We have recently updated your ticket. Please check in the Tickets Section at SEOLytics.</p>

<p>Our team is committed to ensuring that your concerns are addressed promptly and effectively. If you have any further questions or require additional assistance, please feel free to let us know.</p>

<p>Thank you for choosing SEOLytics. We value your business and strive to provide the best possible support.</p>


@endsection

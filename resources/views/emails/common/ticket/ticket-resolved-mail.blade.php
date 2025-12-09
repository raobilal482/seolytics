@extends('layouts.emails')
@section('content')
<h1>{{ $ticket->subject }}</h1>

<p>Dear {{ $user->first_name }} {{ $user->last_name }},</p>

<p>We are pleased to inform you that the issue/query regarding {{ $ticket->subject  }} has been successfully resolved.</p>

<p>Our team has reviewed your ticket and taken appropriate action to address the matter.</p>

<p>If you have any further questions or encounter any related issues, please don not hesitate to reach out. We are here to assist you further.</p>

<p>Thank you for your patience and understanding throughout this process.</p>


@endsection

@extends('layouts.emails')
@section('content')
<h1>Ticket Created - {{ $ticket->subject }}</h1>

<p>Dear {{ $seller->first_name }} {{ $seller->last_name }},</p>

<p>Thank you for reaching out to us!</p>

<p>We have received your ticket regarding {{ $ticket->subject }}. Our team is currently reviewing your inquiry and will get back to you as soon as possible.</p>

<p>Ticket Details:</p>
<ul>
    <li>Ticket ID: {{ $ticket->id }}</li>
    <li>Subject: {{ $ticket->subject }}</li>
    <li>Date Created: {{ $ticket->created_at }}</li>
</ul>

<p>Rest assured, we are committed to resolving your issue or addressing your query promptly. In the meantime, if you have any additional information to add or further questions, feel free to update the ticket with the new details.</p>

<p>Thank you for your patience and understanding.</p>

@endsection

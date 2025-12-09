@extends('layouts.emails')
@section('content')
<h1>New Ticket Received - {{ $ticket->subject }}</h1>

<p>Dear {{ $admin->first_name }} {{ $admin->last_name }},</p>

<p>A new ticket has been created on SEOLytics.</p>

<p>Ticket Details:</p>
<ul>
    <li>Ticket ID: {{ $ticket->id }}</li>
    <li>Subject: {{ $ticket->subject }}</li>
    <li>Created By: {{ $ticket->creator->first_name }} {{ $ticket->creator->last_name }}</li>
</ul>

<p>Please review the ticket and assign it to the appropriate team member for resolution. We aim to address the issue/query promptly and provide excellent customer service.</p>

<p>You can view and manage the ticket by accessing the admin dashboard.</p>

<p>Thank you for your attention to this matter.</p>


@endsection

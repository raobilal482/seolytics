@extends('layouts.emails')
@section('content')
<h1>Payment Withdraw Completed for $seller->displayName()</h1>

<p>Dear $admin->displayName(),</p>

<p>We are writing to inform you that the payment withdrawal request for $seller->displayName() has been successfully completed.</p>

<p>Withdrawal Details:</p>
<ul>
    <li>Seller Name: $seller->displayName()</li>
    <li>Amount: $seller->amount</li>
    <li>Date Processed: $seller->created_at</li>
    <li>Payment Method: $seller->payment_method</li>
</ul>

<p>The funds have been transferred to the sellers designated account. Please ensure that the withdrawal has been processed accurately.</p>

<p>If you require any further information or assistance regarding this transaction, please feel free to reach out.</p>

<p>Thank you for your attention to this matter.</p>


@endsection

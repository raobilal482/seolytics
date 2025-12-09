@extends('layouts.emails')
@section('content')
<p>Hi {{ $admin->displayName() }}</p>
<p>This seller {{$seller->displayName()}} is requested for release their payment. Click this link below</p>
<a href="{{route('authenticated.admin.manage.approved.seller.amount.create',[
    'seller_id'=>$seller
])}}">Release Payment</a>
<p>Thanks</p>
<p>Seolytics Teams</p>
@endsection

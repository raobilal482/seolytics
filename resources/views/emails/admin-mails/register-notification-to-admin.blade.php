@extends('layouts.emails')
@section('content')
<p>Hi {{ $admin->displayName() }}</p>
<p>A new User Registered having email : {{ $registered_user->email}} with role : {{ $registered_user->getRoleNames()->first() }}</p>
@endsection

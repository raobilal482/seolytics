
@php
    $jazzcash_environment = config('jazzcash.environment');
@endphp
@extends('layouts/layoutMaster')


@section('title', 'Site List - Apps')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-buyer-order-list.js')}}"></script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Order /</span> Confirmed
</h4>

<div class="row">
  <!-- Site Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
      <!-- Site Card -->
      <div class="card mb-4 p-3">
        <h3>Pay with Jazz Cash</h3>
        <form name="redirect-to-payment-gateway" method="POST" action="{{ config("jazzcash.$jazzcash_environment.endpoint") }}">
          @csrf
          @foreach($data as $key => $value)
              <input type="hidden" name="{{ $key }}" value="{{ $value }}">
          @endforeach

          <button type="submit" class="btn btn-primary"> Pay Now </button>

      </form>
      </div>
  </div>
</div>

@endsection


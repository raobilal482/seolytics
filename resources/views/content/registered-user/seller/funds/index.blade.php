@extends('layouts/layoutMaster')

@section('title', 'Fund Seller List - Apps')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />


<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />

@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>


@endsection

@section('page-script')
<script src="{{asset('assets/js/app-fund-seller-list.js')}}"></script>
<script src="https://js.stripe.com/v3/"></script>


@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Funds /</span> List
</h4>

<!-- Site List Table -->
<div class="card">
  <div class="card-header">
    <h5 class="card-title">Filter</h5>
    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="datatables-funds table border-top">
      <thead>
        <tr>
          <th></th>
          <th></th>
          <th>Type</th>
          <th>Amount</th>
          <th>Useable</th>
          <th>Reference Id</th>
          <th>Reference Type</th>
          {{-- <th>actions</th> --}}
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection


@extends('layouts/layoutMaster')

@section('title', 'Fund History - Apps')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-admin-fund-history.js')}}"></script>
{{-- <script src="{{asset('assets/js/modal-add-category.js')}}"></script>
<script src="{{asset('assets/js/modal-edit-category.js')}}"></script> --}}
@endsection

@section('content')
<h4 class="py-3 mb-2">Funds History List</h4>

<p class="mb-4"></p>


<!-- Category Table -->
<div class="card">
  <div class="card-datatable table-responsive">
    <table class="datatables-fund-history table border-top">
      <thead>
        <tr>
          <th></th>
          <th></th>
          <th>Addition Description</th>
          <th>Total Price</th>
          <th>Seller</th>
          <th>Buyer</th>
          <th>Pay For Seller</th>
          <th>Admin Profit</th>
        </tr>
      </thead>
    </table>
  </div>
</div>
<!--/ Category Table -->

<!-- Modal -->
{{-- @include('_partials/_modals/modal-add-category')
@include('_partials/_modals/modal-edit-category') --}}
<!-- /Modal -->
@endsection

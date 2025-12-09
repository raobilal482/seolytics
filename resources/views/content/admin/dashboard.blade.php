@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('content')
<h4>Admin Dashboard</h4>
<p>Welcome to admin dashboard</p>

<div class="row mb-4">

  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="badge  bg-label-primary">Total Earning</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{$total_earning}}</h4>
            </div>
            <p class="mb-0">Total Amount <small class="text-primary">(Fund + Order + Site)</small></p>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="bx bx-money bx-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>


  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span class="badge  bg-label-success">Profit</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{$without_percentage}}</h4>
            </div>
            <p class="mb-0">Total Amount</p>
          </div>
          <div class="avatar">
            <span class="avatar-initial rounded bg-label-primary">
              <i class="bx bx-money bx-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

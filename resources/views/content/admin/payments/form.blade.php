@php
$seller_id = $seller->id
@endphp
{{-- @dump($seller_id) --}}

@extends('layouts/layoutMaster')
@section('title', 'Admin WithDrawal List - Apps')
@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/app-admin-order-withdrawal-list.js') }}"></script>
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Payment Transaction /</span> List
    </h4>

    <div class="row mb-4">

    {{-- <div class="col-sm-6 col-xl-3">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="badge  bg-label-primary">Eligible</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2">{{$eligible_amount}}</h4>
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
    </div> --}}

    <div class="col-sm-6 col-xl-3 ">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="badge  bg-label-warning">Requested</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2">{{$requested_amount}}</h4>
              </div>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="bx bx-money-withdraw bx-sm"></i>
              </span>
            </div>
          </div>
          <div class="d-flex justify-content-between mt-0">
            <p class="mb-0">Withdrawals Amount</p>
            <form action="{{route('authenticated.admin.manage.approved.admin.to.seller.payment')}}" method="post">
              @csrf
              <input type="hidden" name="seller_id" value="{{$seller->id}}">
              <button type="submit" class="btn btn-sm btn-success">Approved</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    {{-- <div class="col-sm-6 col-xl-3 ">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="badge  bg-label-success">Approved</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2">{{$received_amount}}</h4>
              </div>
              <p class="mb-0">Withdrawals Amount</p>
            </div>
            <div class="avatar">
              <span class="avatar-initial rounded bg-label-primary">
                <i class="bx bx-money bx-sm"></i>
              </span>
            </div>
          </div>
        </div>
      </div>
    </div> --}}

    {{-- <div class="col-sm-6 col-xl-3 ">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span class="badge  bg-label-success">My Balance</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2">{{$balance}}</h4>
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
    </div> --}}
  </div>

    <!-- Advanced Search -->
    <div class="card">
        {{-- <div class="d-flex justify-content-between">
            <h5 class="card-header">Order Listing</h5>
            <div class="col-md-2 p-4">
                <label class="switch switch-primary">
                    <input type="checkbox" name="show_filters" class="switch-input dt-input show_filters" />
                    <span class="switch-toggle-slider">
                    </span>
                    <span class="switch-label">Show Filters</span>
                </label>
            </div>
        </div> --}}
        <!--Search Form -->
        {{-- <div class="card-body d-none filterbox">
            <form class="dt_adv_search" id="filterForm" method="GET" >

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="row g-3">
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label class="form-label">Order Status</label>
                            <select id="order_status" name="order_status" class="form-select dt-input" data-column=5
                                data-column-index="5">
                                <option value=""> Order Status </option>
                                @foreach ($order_status as $status)
                                    <option value="{{ $status->id }}"> {{ $status->name }} </option>
                                @endforeach
                            </select>
                        </div>

                            <div class="col-12 col-sm-6 col-lg-4">
                                <label class="form-label">Language</label>
                                <select id="created_at" name="created_at" class="form-select dt-input" data-column=5
                                    data-column-index="5">
                                    <option value=""> Order Placed at </option>
                                    @foreach ($orders as $order)
                                        <option value="{{ $order->created_at }}"> {{ $order->created_at->format('Y-m-d') }} </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-sm-6 col-lg-12">
                                <label for="formRange2" class="form-label">Price Range</label>
                                <input type="range" name="price" class="form-range dt-range" data-column="4"
                                    min="{{ $min_price_order }}" max="{{ $max_price_order }}" value="{{ $min_price_order }}"
                                    id="price">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $min_price_order }}</div>
                                    <div class="price-labels">{{ $max_price_order }}</div>
                                </div>
                            </div>


                            <div class="d-flex justify-content-end">
                                <button id="submitBt" type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <hr class="mt-0"> --}}
        <div class="card-datatable table-responsive">
            <table class="dt-advanced-search table border-top">
                <thead>
                    <tr>
                        <th></th>
                        <th>id</th>
                        <th>Order Placed at</th>
                        <th>Total Price</th>
                        <th>Eligible</th>
                        <th>Requested</th>
                        <th>Admin Approved</th>
                        <th>Status</th>
                        <th>Action</th>
                        {{-- <th></th>
                        <th>id</th>
                        <th>Amount</th>
                        <th>Seller</th>
                        <th>Order</th>
                        <th>Payment</th>
                        <th>Approve</th> --}}
                        {{-- <th>Status</th> --}}

                    </tr>
                </thead>

            </table>
        </div>
    </div>

@endsection
@push('script')
<script>
  var seller_id= "{{$seller_id}}"
  // console.log(seller_id)
</script>

@endpush

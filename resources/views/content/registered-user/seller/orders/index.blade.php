@extends('layouts/layoutMaster')

@section('title', 'Site List - Apps')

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
    <script src="{{ asset('assets/js/app-seller-order-list.js') }}"></script>
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Order /</span> List
    </h4>

    <!-- Advanced Search -->
    <div class="card">
      <div class="d-flex justify-content-between">
        <h5 class="card-header">Order Listing</h5>
        <div class="col-md-2 p-4">
          <label class="switch switch-primary">
              <input type="checkbox" name="show_filters"
                  class="switch-input dt-input show_filters" />
              <span class="switch-toggle-slider">
              </span>
              <span class="switch-label">Show Filters</span>
          </label>
      </div>
      </div>
        <!--Search Form -->
        <div class="card-body d-none filterbox">
            <form class="dt_adv_search" id="filterForm" method="GET">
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
                          </form>
                            {{--  <div class="col-12 col-sm-6 col-lg-5">
                                <label class="form-label">Order By</label>
                                <select id="order_by" name="order_by" class="form-select dt-input">
                                    <option value=""> Select Value </option>
                                    @foreach ($columns as $column)
                                        <option value="{{ $column }}"> {{ ucfirst($column) }} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-5">
                                <label class="form-label">Sort By</label>
                                <select id="sort" name="sort" class="form-select dt-input" data-column=6
                                    data-column-index="6">
                                    <option value=""> Select Value </option>
                                    <option value="asc"> Ascending </option>
                                    <option value="desc"> Desending </option>
                                </select>
                            </div>  --}}
                            <div class="d-flex justify-content-end">
                                <button id="submitBt" type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <hr class="mt-0">
        <div class="card-datatable table-responsive">
            <table class="dt-advanced-search table border-top">
                <thead>
                    <tr>
                      <th>Order Number</th>
                        {{--  <th>id</th>  --}}
                        <th>Order Placed at</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

            </table>
        </div>
    </div>

@endsection

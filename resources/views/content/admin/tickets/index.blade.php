@extends('layouts/layoutMaster')

@section('title', 'AdminTickets')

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
<script src="{{asset('assets/js/app-admin-tickets-list.js')}}"></script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Admin / Tickets /</span> List
</h4>


<!-- Admin Ticket List Table -->
<div class="card">
  <div class="d-flex justify-content-between">
    <h5 class="card-header">Ticket Listing</h5>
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
  <div class="card-header d-none filterbox">

    <form class="dt_adv_search" id="filterForm" method="GET">

      <div class="row mb-1">
          <div class="col-12">
              <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-4">
                  <label class="form-label">Subject</label>
                  <input type="text" id="subject" name="subject" class="form-control dt-input dt-full-name"
                      data-column=1 placeholder="Enter Subject" data-column-index="0">
              </div>
              <div class="col-12 col-sm-6 col-lg-4">
                <label class="form-label">Description</label>
                <input type="text" id="description" name="description" class="form-control dt-input dt-full-name"
                    data-column=1 placeholder="Enter Description" data-column-index="0">
            </div>
                <div class="col-12 col-sm-6 col-lg-4">
                  <label class="form-label">Ticket Status</label>
                  <select id="order_status" name="order_status" class="form-select dt-input" data-column=5
                      data-column-index="5">
                      <option value=""> Select Ticket Status </option>
                      @foreach ($ticket_status as $status)
                          <option value="{{ $status->name }}"> {{ $status->name }} </option>
                      @endforeach
                  </select>
              </div>

                  <div class="col-12 col-sm-6 col-lg-4">
                      <label class="form-label">Ticket Type</label>
                      <select id="ticket_type" name="ticket_type" class="form-select dt-input" data-column=5
                          data-column-index="5">
                          <option value=""> Select Ticket Type </option>
                          @foreach ($ticket_types as $type)
                                <option value="{{ $type->id }}"> {{ $type->name }} </option>
                          @endforeach
                      </select>
                  </div>
                  {{--  <div class="col-12 col-sm-6 col-lg-4">
                    <label class="form-label">Select User Type</label>
                    <select id="user_type" name="user_type" class="form-select dt-input" data-column=5
                        data-column-index="5">
                        <option value=""> Select User Type </option>
                        <option value="Seller">Seller</option>
                        <option value="Buyer">Buyer</option>
                    </select>
                </div>  --}}


                  {{--  <div class="col-12 col-sm-6 col-lg-12">
                      <label for="formRange2" class="form-label">Price Range</label>
                      <input type="range" name="price" class="form-range dt-range" data-column="4"
                          min="{{ $min_price_order }}" max="{{ $max_price_order }}" value="{{ $min_price_order }}"
                          id="price">
                      <div class="d-flex justify-content-between">
                          <div class="price-labels" id="price-labels">{{ $min_price_order }}</div>
                          <div class="price-labels">{{ $max_price_order }}</div>
                      </div>
                  </div>  --}}
                  <div class="col-md-5 pt-4">
                    <label class="switch switch-primary">
                        <input type="checkbox" name="show_trash_tickets" id="show_trash_tickets"
                            class="switch-input dt-input"  />
                        <span class="switch-toggle-slider">
                        </span>
                        <span class="switch-label">Show Deleted Tickets</span>
                    </label>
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

        <div class="card-datatable table-responsive">
            <table class="dt-advanced-search table border-top">
              <thead>
                <tr>
                  {{--  <th></th>  --}}
                  <th></th>
                  <th>subject</th>
                  <th>description</th>
                  <th>type</th>
                  <th>status</th>
                  <th>assigned to</th>
                <th>action</th>
                {{--  <th></th>  --}}
                </tr>
              </thead>
            </table>
  </div>
</div>

@endsection

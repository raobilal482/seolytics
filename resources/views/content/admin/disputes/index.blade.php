@extends('layouts/layoutMaster')

@section('title', 'Tickets')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-admin-dispute-list.js')}}" ></script>
{{--  <script src="{{asset('assets/js/modal-add-ticket.js')}}" ></script>  --}}
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Disputes /</span> List
    </h4>

    <!-- Advanced Search -->
    <div class="card">
        <div class="d-flex justify-content-between">
          <h5 class="card-header">Disputes Listing</h5>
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
        @if(session('status'))
        <div class="alert alert-primary m-3">
            {{ session('status') }}
        </div>
    @endif
    @if(session('delete'))
        <div class="alert alert-danger m-3">
            {{ session('delete') }}
        </div>
    @endif
        <!--Search Form -->
        <div class="card-body d-none filterbox">
          <form class="dt_adv_search" id="filterForm" method="GET">
             <div class="row mb-1">
                 <div class="col-12">
                     <div class="row g-3">
                       <div class="col-12 col-sm-6 col-lg-4">
                         <label class="form-label">Reason</label>
                         <input type="text" id="reason" name="reason" class="form-control dt-input dt-full-name"
                             data-column=1 placeholder="Enter Subject" data-column-index="0">
                     </div>
                     <div class="col-12 col-sm-6 col-lg-4">
                       <label class="form-label">Description</label>
                       <input type="text" id="description" name="description" class="form-control dt-input dt-full-name"
                           data-column=1 placeholder="Enter Description" data-column-index="0">
                   </div>
                       <div class="col-12 col-sm-6 col-lg-4">
                         <label class="form-label">Dispute Status</label>
                         <select id="dispute_status" id="dispute_status" name="dispute_status" class="form-select dt-input" data-column=5
                             data-column-index="5">
                             <option value=""> Select Dispute Status </option>
                              @foreach ($disputestatues as $status)
                                 <option value="{{ $status->name }}"> {{ $status->name }} </option>
                             @endforeach
                           </select>
                     </div>

                           <div class="col-12 col-sm-6 col-lg-4">
                             <label class="form-label">Filter by Users</label>
                             <select id="user_filter" id="user_filter" name="user_filter" class="form-select dt-input" data-column=5
                                 data-column-index="5">
                                 <option value=""> Select User Type </option>
                                       <option value="seller"> Seller </option>
                                       <option value="buyer"> Buyer </option>
                               </select>
                         </div>
                         <div class="col-md-5 pt-4">
                          <label class="switch switch-primary">
                              <input type="checkbox" name="show_trash_disputes" id="show_trash_disputes"
                                  class="switch-input dt-input"  />
                              <span class="switch-toggle-slider">
                              </span>
                              <span class="switch-label">Show Deleted Tickets</span>
                          </label>
                      </div>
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
                  <th>Reason</th>
                  <th>description</th>
                  <th>status</th>
                  <th>Order Number</th>
                <th>action</th>
                {{--  <th></th>  --}}
                </tr>
              </thead>
            </table>
          </div>
  {{--  @include('_partials/_modals/modal-add-ticket')  --}}
@endsection




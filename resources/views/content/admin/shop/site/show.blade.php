@extends('layouts/layoutMaster')

@section('title', 'Site View - Pages')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}">
<link rel="stylesheet" href="{{asset('assets/vendor/libs/animate-css/animate.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />
@endsection

@section('page-style')
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-user-view.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/moment/moment.js')}}"></script>
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
@endsection

{{-- @section('page-script')
<script src="{{asset('assets/js/modal-edit-site.js')}}"></script>
<script src="{{asset('assets/js/app-site-view.js')}}"></script>
<script src="{{asset('assets/js/app-site-view-account.js')}}"></script>
@endsection --}}

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Site / View </span>
</h4>
<div class="row">
  <!-- Site Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    <!-- Site Card -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="site-avatar-section">
          <div class=" d-flex align-items-center flex-column">
            <div class="site-info text-center">
              <h4 class="mb-2">{{ $site->title }}</h4>
              <span class="badge bg-label-secondary">{{ $site->domain_article_link }}</span>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-around flex-wrap my-4 py-3">
          <div class="d-flex align-items-start me-4 mt-3 gap-3">
            <span class="badge bg-label-primary p-2 rounded"><i class='bx bx-check bx-sm'></i></span>
            <div>
              <h5 class="mb-0">0</h5>
              <span>Order</span>
            </div>
          </div>
          <div class="d-flex align-items-start mt-3 gap-3">
            <span class="badge bg-label-primary p-2 rounded"><i class='bx bx-customize bx-sm'></i></span>
            <div>
              <h5 class="mb-0">0</h5>
              <span>Domains</span>
            </div>
          </div>
        </div>
        <h5 class="pb-2 border-bottom mb-4">Details</h5>
        <div class="info-container">
          <ul class="list-unstyled">
            <li class="mb-3">
              <span class="fw-medium me-2">Price with Articles:</span>
              <span>{{ $site->price_with_articles }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Price without Articles:</span>
              <span>{{ $site->price_without_articles }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Category:</span>
              <span >{{ $site->category->name }}</span>
          </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Language:</span>
              <span>{{ $site->language['name'] }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Order Completion Days:</span>
              <span>{{ $site->order_completion_days }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Site OwnerShip:</span>
              <span>{{ $site->siteOwnershipType['name'] }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Seller:</span>
              <span>{{ $site->seller['first_name'] }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">With Articles:</span>
              @if ($site->with_articles == 1)
              <span>Yes</span>
              @else
              <span>No</span>
              @endif
          </li>
          </ul>
          <div class="d-flex justify-content-center pt-3">
            <a href="javascript:;" class="btn btn-primary me-3" data-bs-target="#editSite"
              data-bs-toggle="modal">Edit</a>
            <a href="javascript:;" class="btn btn-label-danger suspend-site">Suspended</a>
          </div>
        </div>
      </div>
    </div>
    <!-- /site Card -->
    {{-- More Site Details --}}
<div class="card mb-4">
  <div class="card-body">
    <div class="site-avatar-section">
      <div class=" d-flex align-items-center flex-column">
        <div class="site-info text-center">
          <h4 class="mb-2">Ranking Details</h4>
          <span class="badge bg-label-secondary">{{ $site->siteType['name'] }}</span>
        </div>
      </div>
    </div>
    <div class="d-flex justify-content-around flex-wrap my-2 py-1">


    </div>
    <div class="info-container">
      <ul class="list-unstyled">
        <li class="mb-3">
          <span class="fw-medium me-2">Moz Domain Authority:</span>
          <span>{{ $site->moz_da }}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">SEM-Rush Authority Score:</span>
          <span >{{ $site->semrush_as }}</span>
      </li>
        <li class="mb-3">
          <span class="fw-medium me-2">SEM-Rush Trafic:</span>
          <span>{{ $site->semrush_trafic }}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">Ahref Domain Rating:</span>
          <span>{{ $site->ahref_dr }}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">Ahref Trafic:</span>
          <span>{{ $site->ahref_trafic }}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">Ahref Reffering Domain:</span>
          <span>{{ $site->ahref_reffering_domain }}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">Ahref Linked Domain:</span>
          <span>{{ $site->ahref_linked_domains }}</span>
        </li>
      </ul>
      {{-- <div class="d-flex justify-content-center pt-3">
        <a href="{{ route('authenticated.user.buyer.orders.placeorder',['id'=>$site->id]) }}" class="btn btn-primary me-3" >Place Order</a>
        {{-- <a href="javascript:;" class="btn btn-label-danger suspend-site">Suspended</a> --}}
      {{-- </div> --}}
    </div>
  </div>
</div>
{{-- /End of More Site Details --}}
    {{--  <!-- Plan Card -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
          <span class="badge bg-label-primary">Standard</span>
          <div class="d-flex justify-content-center">
            <sup class="h5 pricing-currency mt-3 mb-0 me-1 text-primary">$</sup>
            <h1 class="display-5 mb-0 text-primary">99</h1>
            <sub class="fs-6 pricing-duration mt-auto mb-3">/month</sub>
          </div>
        </div>
        <ul class="ps-3 g-2 my-4">
          <li class="mb-2">10 sites</li>
          <li class="mb-2">Up to 10 GB storage</li>
          <li>Basic Support</li>
        </ul>
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span>Days</span>
          <span>65% Completed</span>
        </div>
        <div class="progress mb-1" style="height: 8px;">
          <div class="progress-bar" role="progressbar" style="width: 65%;" aria-valuenow="65" aria-valuemin="0"
            aria-valuemax="100"></div>
        </div>
        <span>4 days remaining</span>
        <div class="d-grid w-100 mt-4 pt-2">
          <button class="btn btn-primary" data-bs-target="#upgradePlanModal" data-bs-toggle="modal">Upgrade
            Plan</button>
        </div>
      </div>
    </div>
    <!-- /Plan Card -->  --}}
  </div>
  <!--/ site Sidebar -->


  <!-- site Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <!-- site Pills -->
    {{-- <ul class="nav nav-pills flex-column flex-md-row mb-3">
      <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i
            class="bx bx-site me-1"></i>Account</a></li>
    </ul> --}}
    <!--/ site Pills -->

    <!-- order table -->
    <div class="card mb-4">
      <h5 class="card-header">Site's Orders List</h5>
      <div class="table-responsive mb-3">
        <table class="table datatable-orders border-top">
          <thead>
            <tr>
              <th></th>
              <th></th>
              <th>Order Id</th>
              <th>Status</th>
              <th>Delivery Date</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    <!-- /order table -->

    <!-- Ticket table -->
    <div class="card mb-4">
      <div class="card mb-4">
        <h5 class="card-header">Site's Tickets List</h5>
      <div class="table-responsive mb-3">
        <table class="table datatable-tickets border-top">
          <thead>
            <tr>
              <th></th>
              <th>ID</th>
              <th>Subject</th>
              <th>Status</th>
            </tr>
          </thead>
        </table>
      </div>
    </div>
    <!-- /Invoice table -->
  </div>
  <!--/ site Content -->
</div>

<!-- Modal -->
{{-- @include('_partials/_modals/modal-edit-site', ['site' => $site])
@include('_partials/_modals/modal-upgrade-plan') --}}
<!-- /Modal -->
@endsection

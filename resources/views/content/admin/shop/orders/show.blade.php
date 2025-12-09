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

@section('page-script')
{{-- <script src="{{asset('assets/js/app-order-buyer-list.js')}}"></script> --}}
{{-- <script src="{{asset('assets/js/app-site-view.js')}}"></script>
<script src="{{asset('assets/js/app-site-view-account.js')}}"></script> --}}
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Site / View </span>
</h4>
<div>
  @if(session('success'))
  <span class="alert ">  {{ session('status') }}</span>
  @endif
  @if(session('error'))
  <span class="alert alert-danger">  {{ session('status') }}</span>
  @endif
</div>
<div class="row">
  <!-- Site Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    <!-- Site Card -->
    <div class="card mb-4">
      <div class="card-body">
        <div class="site-avatar-section">
          <div class=" d-flex align-items-center flex-column">
            <div class="site-info text-center">
              <h4 class="mb-2">{{ $order->OrderItems[0]->title }}</h4>
              <span class="badge bg-label-secondary">{{ $order->OrderItems[0]->domain_name }}</span>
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
              <span class="fw-medium me-2">Price:</span>
              <span>{{ $order->OrderItems[0]->price_with_admin_percentage }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Seller Name:</span>
              <span >{{ $order->seller->first_name }} {{ $order->seller->last_name }}</span>
          </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Buyer Name:</span>
              <span>{{ $order->buyer->first_name }} {{ $order->buyer->last_name }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Order Place Date:</span>
              <span>{{ $order_palaced_time }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Order Completion Time:</span>
              <span>{{ $order->article_links }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-medium me-2">Status:</span>
              <span>{{ $latestStatus->name}}</span>
            </li>
          </ul>
          {{-- <div class="d-flex justify-content-center pt-3">
            <a href="{{ route('authenticated.user.buyer.orders.placeorder',['id'=>$site->id]) }}" class="btn btn-primary me-3" >Place Order</a>
            {{-- <a href="javascript:;" class="btn btn-label-danger suspend-site">Suspended</a> --}}
          {{-- </div> --}}
        </div>
      </div>
    </div>
    <!-- /site Card -->
    {{-- Payment Card --}}
    {{--  <div class="card mb-4">
      <div class="card-body">  --}}
        {{-- <div class="site-avatar-section">
          <div class=" d-flex align-items-center flex-column">
            <div class="site-info text-center">
              <h4 class="mb-2">{{ $site->domain_article_link }}</h4>
              <span class="badge bg-label-secondary">{{ $site->siteType['name'] }}</span>
            </div>
          </div>
        </div> --}}
        {{--  <div class="d-flex justify-content-around flex-wrap my-4 py-3">  --}}
          {{-- <div class="d-flex align-items-start me-4 mt-3 gap-3">
            <span class="badge bg-label-primary p-2 rounded"><i class='bx bx-check bx-sm'></i></span>
            <div>
              <h5 class="mb-0">0</h5>
              <span>Order</span>
            </div>
          </div> --}}
          {{-- <div class="d-flex align-items-start mt-3 gap-3">
            <span class="badge bg-label-primary p-2 rounded"><i class='bx bx-customize bx-sm'></i></span>
            <div>
              <h5 class="mb-0">0</h5>
              <span>Domains</span>
            </div>
          </div> --}}
        {{--  </div>  --}}
        {{--  <h5 class="pb-2 border-bottom mb-4 text-danger text-center">PAYMENT DETAILS ARE SHOWN HERE</h5>  --}}
        {{--  <div class="info-container">  --}}
          {{-- <ul class="list-unstyled">
            <li class="mb-3">
              <span class="fw-medium me-2">Price:</span>
              <span>{{ $site->price }}</span>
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
          </ul> --}}
          {{--  <div class="d-flex justify-content-center pt-3">  --}}
            {{-- <a href="{{ route('authenticated.admin.general.orders.placeorder',['id'=>$order->id]) }}" class="btn btn-primary me-3" >Place Order</a> --}}
            {{-- <a href="javascript:;" class="btn btn-label-danger suspend-site">Suspended</a> --}}
          {{--  </div>  --}}
        {{--  </div>  --}}
      {{--  </div>
    </div>  --}}
    {{-- /Payment Card --}}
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
    <div class="card card-action mb-4">
      <div class="card-header align-items-center flex-wrap gap-3 py-4">
          <h5 class="card-action-title mb-0">Article Attached Files</h5>
      </div>
      <div class="card-body">
          <div class="accordion accordion-flush accordion-arrow-left" id="ecommerceBillingAccordionAddress">

              <div class="accordion-item">
                  @foreach ($attachments->attachments as $attachment)
                      <div class="accordion-header d-flex justify-content-between align-items-center flex-wrap flex-sm-nowrap"
                          id="headingHome">
                          <a class="accordion-button collapsed" data-bs-toggle="collapse"
                              data-bs-target="#ecommerceBillingAddressHome" aria-expanded="false"
                              aria-controls="headingHome" role="button"
                              href="{{ route('authenticated.download.attachment', $attachment) }}">{{ basename($attachment['file_path']) }}</a>
                          <div class="d-flex gap-3 p-4 p-sm-0 pt-0 ms-1 ms-sm-0">
                              <a href="{{ route('authenticated.download.attachment', $attachment) }}"
                                  class="download-link">
                                  <i class="bx bx-download text-primary fs-4"></i>
                              </a>
                          </div>
                      </div>
                  @endforeach
              </div>
          </div>
      </div>
    </div>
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

    {{--  <!-- order table -->
    <div class="card mb-4">
      <h5 class="card-header">Site's Orders List</h5>
      <div class="table-responsive mb-3">
        <table class="datatables-orders table border-top">
          <thead>
            <tr>
              <th></th>
              <th></th>
              <th>id</th>
              <th>status</th>
              <th>Delivery Time</th>

            </tr>
          </thead>
        </table>
      </div>
    </div>
    <!-- /order table -->  --}}

    <div class="row">
      <div class="col-12 col-lg-12">

          <div class="card mb-4">
              <div class="card-header">
                  <h6 class="card-title m-0">Order details</h6>
              </div>
              <div class="card-body">
                  <div class="row">
                      <div class="col-md-2">
                          <div class="d-flex align-items-center mb-4">
                              <span
                                  class="avatar rounded-circle bg-label-success me-2 d-flex align-items-center justify-content-center"><i
                                      class="bx bx-cart-alt bx-sm lh-sm"></i></span>
                              <h6 class="text-body text-nowrap mb-0">{{ count($order->OrderItems) }} Items</h6>
                          </div>
                      </div>

                      <div class="col-md-9">
                          <div class="row">
                              <div class="col-md-10">
                                  <div class="d-flex flex-column">
                                      <h6 class="mb-3">Site Details</h6>
                                      <div class="d-flex justify-content-between">
                                        <h6 class="mb-2">Domain Name:</h6>
                                        <h6 class="mb-2">{{ $order->OrderItems[0]->title }}</h6>
                                    </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">Domain Link:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->domain_name }}</h6>
                                      </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">Price:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->price_with_admin_percentage }}</h6>
                                      </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">Moz Domain Authority:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->moz_da }}</h6>

                                      </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">SEMRush Authority Score:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->semrush_as }}</h6>

                                      </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">SEMRush Traffic:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->semrush_trafic }}</h6>

                                      </div>

                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">Ahrefs DR (Domain Rating):</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->ahref_dr }}</h6>
                                      </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">Ahrefs Traffic:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->ahref_trafic }}</h6>
                                      </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">Ahrefs Referring Domains:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->ahref_reffering_domain }}
                                          </h6>
                                      </div>
                                      <div class="d-flex justify-content-between">
                                          <h6 class="mb-2">Ahref Linked Domains:</h6>
                                          <h6 class="mb-2">{{ $order->OrderItems[0]->ahref_linked_domains }}
                                          </h6>
                                      </div>
                                      <div class="d-flex justify-content-between">
                                        <h6 class="mb-2">With Articles</h6>
                                        <h6 class="mb-2">@if ($order->OrderItems[0]->with_articles == 1)
                                          Yes
                                          @else
                                          No
                                        @endif
                                        </h6>
                                    </div>
                                  </div>
                              </div>

                          </div>
                      </div>
                  </div>
              </div>
          </div>
          {{--  /Order items  --}}
          {{--  Shipping activity  --}}
         {{--  Shipping activity  --}}
         <div class="card mb-4 ">
          <div class="card-header">
              <h5 class="card-title m-0">Order History</h5>
          </div>
          <div class="card-body">

              <ul class="timeline pb-0 mb-0">
                  @foreach ($order->statuses as $status)
                  @if ($status->id == $order_placed_id)
                  <li class="timeline-item timeline-item-transparent border-primary">
                      <span class="timeline-point-wrapper"><span
                              class="timeline-point timeline-point-primary"></span></span>
                      <div class="timeline-event">
                          <div class="timeline-header">
                              <h6 class="mb-0">Order placed (Order ID: {{ $order->id }})
                              </h6>
                              <span class="text-muted">{{ $order_palaced_time }}</span>
                          </div>
                          <p class="mt-2">Thank you for your order! We received your request for
                              the<b> Site: {{ $order->OrderItems[0]->domain_name }}</b> . </p>
                      </div>
                  </li>
              @endif

              @if ($status->id == $seller_confirmed_id)
              <li class="timeline-item timeline-item-transparent border-primary">
                  <span class="timeline-point-wrapper"><span
                          class="timeline-point timeline-point-primary"></span></span>
                  <div class="timeline-event">
                      <div class="timeline-header">
                          <h6 class="mb-0">Order Seller Confirmed (Order ID: {{ $order->id }})
                          </h6>
                          <span class="text-muted">{{ $order_palaced_time }}</span>
                      </div>
                      <p class="mt-2">Thank you for your order! We received your request for
                          the<b> Site: {{ $order->OrderItems[0]->domain_name }}</b> . </p>
                  </div>
              </li>
          @endif
                      @if ($status->id == $processing_id)
                          <li class="timeline-item timeline-item-transparent border-primary">
                              <span class="timeline-point-wrapper"><span
                                      class="timeline-point timeline-point-primary"></span></span>
                              <div class="timeline-event">
                                  <div class="timeline-header">
                                      <h6 class="mb-0">Order Processing (Order ID: {{ $order->id }})
                                      </h6>
                                      <span class="text-muted">{{ $order_palaced_time }}</span>
                                  </div>
                                  <p class="mt-2">A new order has been placed by
                                      {{ $order->buyer->displayName() }}.
                                      Please review and accpet the order </p>
                              </div>
                          </li>
                      @endif
                      @if ($status->id == $accept_id)
                          <li class="timeline-item timeline-item-transparent border-primary">
                              <span class="timeline-point-wrapper"><span
                                      class="timeline-point timeline-point-primary"></span></span>
                              <div class="timeline-event">
                                  <div class="timeline-header">
                                      <h6 class="mb-0">Order Status Updated: Process to Accepted</h6>
                                      <span
                                          class="text-muted">{{ \App\Helpers\Helpers::formatDateTime($status->pivot->created_at) }}</span>
                                  </div>
                                  <p class="mt-2">
                                      You have accepted the order. Thank you for confirming!</p>
                              </div>
                          </li>
                      @endif
                      @if ($status->id == $delivery_id)
                          <li class="timeline-item timeline-item-transparent border-primary">
                              <span class="timeline-point-wrapper"><span
                                      class="timeline-point timeline-point-primary"></span></span>
                              <div class="timeline-event">
                                  <div class="timeline-header">
                                      <h6 class="mb-0">Order Status Updated: Accepted to Delivered</h6>
                                      <span
                                          class="text-muted">{{ \App\Helpers\Helpers::formatDateTime($status->pivot->created_at) }}
                                      </span>
                                  </div>
                                  <p class="mt-2">Success! Links delivered to
                                      {{ $order->buyer->displayName() }}.</p>
                              </div>
                          </li>
                      @endif
                      @if ($status->id == $buyer_delivery_id)
                          <li class="timeline-item timeline-item-transparent border-primary">
                              <span class="timeline-point-wrapper"><span
                                      class="timeline-point timeline-point-primary"></span></span>
                              <div class="timeline-event">
                                  <div class="timeline-header">
                                      <h6 class="mb-0">Order Status Updated: Delivered to Buyer Delivery
                                          Accpeted</h6>
                                      <span
                                          class="text-muted">{{ \App\Helpers\Helpers::formatDateTime($status->pivot->created_at) }}
                                      </span>
                                  </div>
                                  <p class="mt-2">The {{ $order->buyer->displayName() }} has accepted the
                                      delivery links</p>
                              </div>
                          </li>
                      @endif

                      @if ($status->id == $completed_id)
                          <li class="timeline-item timeline-item-transparent border-primary">
                              <span class="timeline-point-wrapper"><span
                                      class="timeline-point timeline-point-primary"></span></span>
                              <div class="timeline-event">
                                  <div class="timeline-header">
                                      <h6 class="mb-0">Order Status Updated: Delivered to Completed</h6>
                                      <span
                                          class="text-muted">{{ \App\Helpers\Helpers::formatDateTime($status->pivot->created_at) }}
                                      </span>
                                  </div>
                                  <p class="mt-2">Order Process is completed</p>
                              </div>
                          </li>
                      @endif
                  @endforeach
              </ul>
          </div>
      </div>
  </div>

<!-- Modal -->
{{-- @include('_partials/_modals/modal-edit-site', ['site' => $site])
@include('_partials/_modals/modal-upgrade-plan') --}}
<!-- /Modal -->
@endsection

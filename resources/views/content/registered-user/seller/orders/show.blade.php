@php
    $order_status = \App\Models\OrderStatus::getDefaultDataArr();
@endphp
@extends('layouts/layoutMaster')

@section('title', 'Site View - Pages')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/rateyo/rateyo.css') }}" />

@endsection

@section('page-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-user-view.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave-phone.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>

    <script src="{{ asset('assets/vendor/libs/rateyo/rateyo.js') }}"></script>

@endsection

@section('page-script')
    {{--  <script src="{{asset('assets/js/app-ecommerce-order-details.js')}}"></script>  --}}
    {{-- <script src="{{asset('assets/js/app-order-buyer-list.js')}}"></script> --}}
    {{-- <script src="{{asset('assets/js/app-site-view.js')}}"></script>
<script src="{{asset('assets/js/app-site-view-account.js')}}"></script> --}}
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Order / View </span>
    </h4>
    <div class="row">
        @if (session('status'))
            <span class="alert alert-success"> {{ session('status') }}</span>
        @endif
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
                                <span>{{ $order->OrderItems[0]->price }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Buyer Name:</span>
                                <span>{{ $order->buyer->first_name }} {{ $order->buyer->last_name }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Order Placed at:</span>
                                <span>{{ $order_palaced_time }}</span>
                            </li>
                            {{--  <li class="mb-3">
              <span class="fw-medium me-2">Order Completion Time:</span>
              <span>{{ $order_completion_time }}</span>
            </li>  --}}
                            <li class="mb-3">
                                <span class="fw-medium me-2">Seller:</span>
                                <span>{{ $latestStatus->name }}</span>
                            </li>
                        </ul>
                        {{-- <div class="d-flex justify-content-center pt-3">
            <a href="{{ route('authenticated.user.buyer.orders.placeorder',['id'=>$site->id]) }}" class="btn btn-primary me-3" >Place Order</a>
            {{-- <a href="javascript:;" class="btn btn-label-danger suspend-site">Suspended</a> --}}
                        {{-- </div> --}}
                    </div>
                </div>
            </div>


            {{-- Payment Card --}}
            <div class="card mb-4">
                <div class="card-body">
                    {{-- <div class="site-avatar-section">
          <div class=" d-flex align-items-center flex-column">
            <div class="site-info text-center">
              <h4 class="mb-2">{{ $site->domain_article_link }}</h4>
              <span class="badge bg-label-secondary">{{ $site->siteType['name'] }}</span>
            </div>
          </div>
        </div> --}}
                    <div class="d-flex justify-content-around flex-wrap my-4 py-3">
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
                    </div>
                    {{--  <h5 class="pb-2 border-bottom mb-4 text-danger text-center">PAYMENT DETAILS ARE SHOWN HERE</h5>  --}}
                    <div class="info-container">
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
                        <div class="d-flex row pt-3">
                            <form action="{{ route('authenticated.user.seller.orders.status', $order) }}" method="POST">
                                @csrf
                                @if ($latestStatus->id == $accept_id)
                                    <div class="mb-3 col-md-12">
                                        <label class="form-label" for="register_type">Article Links</label>
                                        <textarea name="article_links" class="form-control" cols="30" rows="7">{{ $order->article_links }}</textarea>
                                    </div>
                                @endif

                                <div class="mb-3 col-md-12">
                                    <label class="form-label" for="register_type">Order Status:</label>
                                    <select id="order_status" class="form-select" name="order_status">
                                        <option value="">Select Order Status</option>
                                        @foreach ($orderstatus as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <input type="number" value="{{ $order->id }}" name="order_id" hidden>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary me-3">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{--  {{ $status }}  --}}

            {{-- /Payment Card --}}

            {{-- Reviews --}}
                      @php
                      $reviews_arr = [];
                      $form_open=true;

                      // $find=null;
                    @endphp
                    {{-- @dump($latestStatus) --}}
            @if ($order_status[ App\Models\OrderStatus::SLUG_PREFIX . 'order_completed'] === $latestStatus->name)
            <div class="card mb-4 ">

                    <div class="card-body">
                      {{-- @dump( !empty($reviews)) --}}
                      @if (!empty($reviews) && $reviews->isNotEmpty())
                      @foreach ($reviews as $review)
                      @php
                            $find=$review->where(['model_id'=>$order->seller_id,'order_id'=>$order->id])->first();
                            $reviews_arr[] = array_merge($reviews_arr,['rating' => $review->rating, 'id'=>$review->id]);
                            @endphp

                      @if($find==null && $form_open)
                      @php
                        $form_open=false;
                      @endphp
                      <form action="{{ route('authenticated.user.seller.reviews.store') }}" method="POST">
                            @csrf
                            <div class="row mb-3 pt-3">

                                <div class="">

                                    <input type="hidden" name="user_id" value="{{ $order->buyer_id }}">
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">

                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="title">Title</label>
                                    <input type="text" id="title" name="title" class="form-control"
                                        placeholder="Enter Title" tabindex="-1" />
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label" for="rater">Rate Buyer</label>
                                    <div id="rateYo"></div>
                                    <input type="hidden" name="rating" class="value">
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label" for="review">Detail</label>
                                    <textarea id="review" name="review" class="form-control bootstrap-maxlength-example" rows="5"
                                        maxlength="255"></textarea>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary me-3">Update</button>
                                </div>
                            </div>
                        </form>
                        @else
                        <div class='row'>

                        {{-- @foreach ($reviews as $review) --}}


                        {{-- @dump($reviews_arr) --}}
                        <div id='{{ $review->id."_rateyo_".$review->rating}}' class='{{ "class_".$review->id}}'></div>
                        <p class="fw-medium mb-1 text-truncate text-capitalize">{{$review->title}}</p>
                        <small class="text-break pe-3">{{$review->review}}</small>
                        <small class="text-break pe-3">{{$review->author->displayName()}}</small>
                        {{-- @endforeach --}}
                        </div>
                        @endif
                      @endforeach
                    @else

                    <form action="{{ route('authenticated.user.seller.reviews.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3 pt-3">

                            <div class="">

                                <input type="hidden" name="user_id" value="{{ $order->buyer_id }}">
                                <input type="hidden" name="order_id" value="{{ $order->id }}">

                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="title">Titles</label>
                                <input type="text" id="title" name="title" class="form-control"
                                    placeholder="Enter Title" tabindex="-1" />
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="rater">Rate Buyer</label>
                                <div id="rateYo"></div>
                                <input type="hidden" name="rating" class="value">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label" for="review">Detail</label>
                                <textarea id="review" name="review" class="form-control bootstrap-maxlength-example" rows="5"
                                    maxlength="255"></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary me-3">Update</button>
                            </div>
                        </div>
                    </form>

                    @endif

                      </div>
                </div>
            @endif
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
            {{-- /Review --}}

    <!-- /Plan Card -->
        </div>
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">


            {{--  Order items  --}}
            <div class="row">
                <div class="col-12 col-lg-12">

                  <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between">
                      <h6 class="card-title m-0">Order details</h6>
                      <div>
                        <a class="btn btnsm btn-primary" href="{{ route('authenticated.user.seller.chats.chat-management',
                      ['seller_id' => Auth::user()->id,'buyer_id' => $order->buyer_id]) }}">Chat with Buyer</a>

                        @if ($orderdispute)
                        <a class="btn btn-primary"
                        href="{{ route('authenticated.user.disputes.show', $orderdispute->id) }}">Show Dispute</a>
                        @endif
                        <button class="btn btn-primary" data-bs-toggle="modal"
                        @if ($orderdispute)
                        disabled
                        @endif
                        data-bs-target="#addDisputeModal">Add Disputes </button>

                      </div>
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
                                                    <h6 class="mb-2">{{ $order->OrderItems[0]->price }}</h6>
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
                                                    <h6 class="mb-2">
                                                        @if ($order->OrderItems[0]->with_articles == 1)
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


                @include('_partials/_modals/modal-add-dispute')
            @endsection
             @push('script')
                <script>
                    $(function() {
                        //  alert()
                        //  var $rateYo = $("#rateYo").rateYo();
                        var $rateYo = $("#rateYo").rateYo();

                        var onChange = $("#rateYo").rateYo("option", "onChange"); //returns the function

                        $("#rateYo").rateYo("option", "onChange", function(rating) {
                            $('.value').val(rating)
                        }); //returns a jQuery Element

                        var arr_encode="{{json_encode($reviews_arr)}}"
                        var  arr_actual = JSON.parse([arr_encode.replace(/&quot;/g,'"')]);
                        arr_actual.forEach(function(item){
                        $(`#${item.id}_rateyo_${item.rating}`).rateYo({
                          rating: item.rating,
                              readOnly: true

                        });
                      })



                    });
                </script>
            @endpush

    {{-- @push('script')
    <script>
        $(function() {
            var $rateYo = $("#rateYo").rateYo();

            var onChange = $("#rateYo").rateYo("option", "onChange"); //returns the function

            $("#rateYo").rateYo("option", "onChange", function(rating) {
                $('.value').val(rating)
            }); //returns a jQuery Element

          //  @if (!empty($reviews_arr))
                var arr_actual = {!! json_encode($reviews_arr) !!}; // Pass PHP array to JavaScript
                arr_actual.forEach(function(item) {
                    $(`#${item.id}_rateyo_${item.rating}`).rateYo({
                        rating: item.rating,
                        readOnly: true
                    });
                });
            //@else
               // console.error("Reviews array is empty or null.");
            //@endif
        });
    </script>
@endpush --}}

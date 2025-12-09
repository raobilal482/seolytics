@php
    $configData = Helper::appClasses();
    // dump($configData['style']);
    $first = null;
    // dd($account_configs->first());
    if ($account_configs->first() != null) {
        $first = $account_configs->first()->type_id;
    }

    $method = \App\Models\AccountType::getDefaultDataArr();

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
@endsection

@section('page-script')
    {{--  <script src="{{asset('assets/js/app-buyer-order-list.js')}}"></script>  --}}
    <script src="https://js.stripe.com/v3/"></script>
    {{-- <script src="{{ asset('assets/js/front-page-payment.js') }}"></script> --}}

@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Site / View </span>
    </h4>
    <div>
        @if (session('success'))
            <span class="alert "> {{ session('status') }}</span>
        @endif
        @if (session('error'))
            <span class="alert alert-danger"> {{ session('status') }}</span>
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
                                <span class="fw-medium me-2">Price With Article:</span>
                                <span>{{ $currency }}{{ $site->price_with_articles_with_admin_percentage }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Price Without Article:</span>
                                <span>{{ $currency }}{{ $site->price_without_articles_with_admin_percentage }}</span>

                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Category:</span>
                                <span>{{ $site->category->name }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Language:</span>
                                <span>{{ $site->language->name }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Order Completion Days:</span>
                                <span>{{ $site->order_completion_days }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Site OwnerShip:</span>
                                <span>{{ $site->siteOwnershipType->name }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Seller:</span>
                                <span>{{ $site->seller->displayName() }}</span>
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
                                <span class="badge bg-label-secondary">{{ $site->siteType->name }}</span>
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
                                <span>{{ $site->semrush_as }}</span>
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
                    </div>
                </div>
            </div>
            {{-- /End of More Site Details --}}
            {{-- Payment Card --}}
            {{--  <form action="{{ route('authenticated.user.buyer.orders.store') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @if ($site->with_articles == 1)
            <div class="card mb-4">
              <div class="card-body">
                  <div class="info-container">
                      {{--  <div>
                        <label for="links_file" class="form-label">Attach File for Links</label>
                        <input type="file" name="links_file[]" multiple class="form-control" id="links_file" accept="application/pdf"></input>
                        @error('links_file')
                          <span class="alert text-danger">{{ $message }}</span>
                        @enderror
                    </div>  --}}
            {{--  </div>
              </div>
          </div>
          @endif   --}}

            <div class="card mb-4">
                <div class="card-body">
                    <div class="row mb-4">

                        @if (!empty($first) && !empty($account_configs))
                            @foreach ($account_configs as $config)
                                @php
                                    $type = \App\Models\AccountType::find($config->type_id);
                                @endphp
                                <div class="col-md-6 mb-md-0 my-2">
                                    <div
                                        class="{{ $first == $type->id ? 'form-check custom-option custom-option-basic checked' : ' form-check custom-option custom-option-basic' }}">
                                        <label
                                            class="form-check-label custom-option-content form-check-input-payment d-flex gap-3 align-items-center"
                                            for="customRadioVisa">
                                            <input name="customRadioTemp" class="form-check-input" type="radio"
                                                value="{{ $type->slug }}" id="{{ $type->slug }}"
                                                {{ $first == $type->id ? 'checked' : '' }}
                                                data-payment={{ $config->id }} />
                                            <span class="custom-option-body d-flex">
                                                <!-- <img src="{{ asset('assets/img/icons/payments/visa-' . $configData['style'] . '.png') }}" alt="visa-card" width="58" data-app-light-img="icons/payments/visa-light.png" data-app-dark-img="icons/payments/visa-dark.png"> -->
                                                <span class="ms-3">{{ $type->name }}</span>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div id="form-credit-card" class="d-none">
                        <h4 class="mt-4 pt-2">Credit Card Info</h4>
                        <form>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label" for="billings-card-num">Card number</label>
                                    <div class="input-group input-group-merge">
                                        <input type="text" id="billings-card-num"
                                            class="form-control billing-card-mask" placeholder="7465 8374 5837 5067"
                                            aria-describedby="paymentCard" />
                                        <span class="input-group-text cursor-pointer p-1" id="paymentCard"><span
                                                class="card-type"></span></span>

                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="billings-card-name">Name</label>
                                    <input type="text" id="billings-card-name" class="form-control"
                                        placeholder="John Doe" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="billings-card-date">EXP. Date</label>
                                    <input type="text" id="billings-card-date"
                                        class="form-control billing-expiry-date-mask" placeholder="MM/YY" />
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label" for="billings-card-cvv">CVV</label>
                                    <input type="text" id="billings-card-cvv" class="form-control billing-cvv-mask"
                                        maxlength="3" placeholder="965" />
                                </div>
                            </div>
                        </form>
                    </div>
                    @if (!empty($first) && !empty($account_configs))


                        @if (
                            $site->price_without_articles_with_admin_percentage > $buyer_fund ||
                                $site->price_with_articles_with_admin_percentage > $buyer_fund)
                            {{-- <h3>Site Price Big</h3> --}}
                            <div id="form-stripe"
                                class="{{ $account_configs->first()->account_type->name == $method['accounttype_stripe'] ? 'd-block' : 'd-none' }}">

                                <form action="{{ route('authenticated.user.buyer.orders.store') }}" method="POST"
                                    id="payment-form" enctype="multipart/form-data">
                                    @csrf
                                    <div class="col-12 mb-4">
                                        <label class="form-label" for="include_articles">Select Site Price with or without
                                            Articles</label>
                                        <select id="include_articles" name="include_articles" class="form-control"
                                            tabindex="-1">
                                            <option value="" disabled selected>Select Price</option>
                                            <option value="{{ $site->price_with_articles }}">Price with Article</option>
                                            <option value="{{ $site->price_without_articles }}">Price without Article
                                            </option>
                                        </select>
                                    </div>
                                    <input type="number" id="with_price" hidden
                                        value="{{ $site->price_with_articles }}">
                                    <input type="number" id="without_price" hidden
                                        value="{{ $site->price_without_articles }}">
                                    <input type="number" id="with_price" hidden
                                        value="{{ $site->price_with_articles_with_admin_percentage }}">
                                    <input type="number" id="without_price" hidden
                                        value="{{ $site->price_without_articles_with_admin_percentage }}">
                                    <input type="hidden" name="admin_percentage" value="{{ $site_percentage }}">
                                    <input type="hidden" name="site_id" value="{{ $site->id }}">
                                    <input type="hidden" name="payment_id" id="payment_id">
                                    <input id="pricewithoutadmin" hidden name='price_without_admin_percentage'
                                        value="">
                                    <input id="pricewithadmin" hidden name='price_with_admin_percentage' value="">
                                    <input id="site_article_included" hidden name='site_article_included' value="">
                                    {{--
                                <div class="px-5">
                                  <p>Site Price is <strong id="site_price">100</strong></p>
                                  <p>Total Price with admin percentage <strong id="site_price">110</strong></p>
                                </div>  --}}

                                    <div class="my-2 d-none" id="artilce_file_for_link">
                                        <label for="links_file" class="form-label ">Attach File for Links</label>
                                        <input type="file" name="links_file[]" multiple class="form-control"
                                            id="links_file" accept="application/pdf"></input>
                                        @error('links_file')
                                            <span class="alert text-danger">{{ $message }}</span>
                                        @enderror
                                        <p class="my-2 text-primary"><strong>Or</strong></p>
                                        <label for="links_file" class="form-label ">Add Docs URL</label>
                                        <input type="text" name="docs_url" class="form-control"
                                            id="docs_url"></input>
                                    </div>
                                    <div class="my-2">
                                        <label for="url" class="form-label">Add URL</label>
                                        <input type="text" name="url" class="form-control"
                                            id="url"></input>
                                        @error('url')
                                            <span class="alert text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="my-2">
                                        <label for="keywords" class="form-label">Add Keywords</label>
                                        <input type="text" name="keywords" class="form-control"
                                            id="keywords"></input>
                                        @error('keywords')
                                            <span class="alert text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="mt-2 mb-3">
                                        <label for="additonal_info" class="form-label mt-3">Additonal Details</label>
                                        <textarea name="additonal_info" class="form-control" id="additonal_info" rows="3"></textarea>
                                    </div>

                                    {{--  <div class='row'>
                                <div class='col-12'>
                                    <label class='form-label'>Card Number</label>
                                    <input  class='form-control billing-expiry-date-mask'
                                        size='20' type='text' name="cardNumber">
                                </div>
                                <div class='col-6 '>
                                    <label class='form-label'>Name</label>
                                    <input class='form-control' name="fullName" type='text' placeholder="John Doe">
                                </div>

                                <div class='col-6'>
                                    <label class="form-label" for="billings-card-cvv">CVV</label>
                                    <input type="text" id="billings-card-cvv" class="form-control billing-cvv-mask"
                                        maxlength="3" placeholder="965" name='cvv' />
                                </div>

                                <div class='col-6'>
                                    <label class='control-label'>Expiration Month</label> <input
                                        class='form-control card-expiry-month' placeholder='MM' size='2'
                                        type='text' name="month">
                                </div>
                                <div class='col-6'>
                                    <label class='control-label'>Expiration Year</label> <input
                                        class='form-control card-expiry-year' placeholder='YYYY' size='4'
                                        type='text' name="year">
                                </div>

                            </div>  --}}

                                    <div id="card-element">
                                        <!-- A Stripe Element will be inserted here. -->
                                    </div>
                                    {{-- <label for="additonal_info" class="form-label mt-3">Additonal Details</label>

                            <textarea name="additonal_info" class="form-control" id="additonal_info" rows="3"></textarea> --}}
                                    <!-- Used to display form errors. -->
                                    <div id="card-errors" role="alert"></div>
                                    <div class="row mt-3 ">
                                        <div class="col-xs-12">
                                            <button class="btn btn-primary btn-lg btn-block" type="submit">Pay
                                                Now</button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        @else
                            <form action="{{ route('authenticated.user.buyer.orders.store') }}" method="POST"
                                id="payment-form" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="site_id" value="{{ $site->id }}">
                                <input type="hidden" name="payment_id" id="payment_id">
                                <input type="hidden" name='price' value="{{ $site->price }}">
                                @if ($site->with_articles == \App\Models\Site::WITH_ARTICLES)
                                    <div class="my-2">
                                        <label for="links_file" class="form-label">Attach File for Links</label>
                                        <input type="file" name="links_file[]" multiple class="form-control"
                                            id="links_file"></input>
                                        @error('links_file')
                                            <span class="alert text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                                <label for="additonal_info" class="form-label mt-3">Additonal Details</label>
                                <textarea name="additonal_info" class="form-control" id="additonal_info" rows="3"></textarea>
                                <!-- Used to display form errors. -->
                                <div id="card-errors" role="alert"></div>
                                <div class="row mt-2">
                                    <div class="col-xs-12">
                                        <button class="btn btn-primary btn-lg btn-block" type="submit">Pay Now</button>
                                    </div>
                                </div>

                            </form>
                        @endif

                        <div id="form-paypal"
                            class="{{ $account_configs->first()->account_type->name == $method['accounttype_paypal'] ? 'd-block' : 'd-none' }}">

                            <form action="{{ route('authenticated.user.buyer.orders.store') }}" method="POST"
                                id="payment-form" enctype="multipart/form-data">
                                @if ($site->with_articles == \App\Models\Site::WITH_ARTICLES)
                                    <div class="my-5">
                                        <label for="links_file" class="form-label">Attach File for Links</label>
                                        <input type="file" name="links_file[]" multiple class="form-control"
                                            id="links_file" accept="application/pdf"></input>
                                        @error('links_file')
                                            <span class="alert text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endif
                                @csrf
                                <input type="hidden" name="site_id" value="{{ $site->id }}">
                                <input type="hidden" class="payment_id" name="payment_id" id="payment_id">
                                <input type="hidden" name='price' value="{{ $site->price }}">


                                <label for="additonal_info" class="form-label mt-3">Additonal Details</label>
                                <textarea name="additonal_info" class="form-control" id="additonal_info" rows="3"></textarea>

                                <div class="row mt-2">
                                    <div class="col-xs-12">
                                        <button class="btn btn-primary btn-lg btn-block" type="submit">Pay Now</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                    @else
                        <span>Method is not Atach from admin side</span>
                    @endif
                </div>
            </div>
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
        </div>
        <!--/ site Sidebar -->


        <!-- site Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
            <!-- site Pills -->
            {{--  <ul class="nav nav-pills flex-column flex-md-row mb-3">
      <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i
            class="bx bx-site me-1"></i>Account</a></li>
    </ul>  --}}
            <!--/ site Pills -->

            <!-- order table -->
            <div class="card mb-4">
                <div class="d-flex justify-content-between align-items-center mx-2 my-2">
                    <h5 class="card-header">Site Orders List</h5>
                    <a class="btn btnsm btn-primary" id='chat-with-seller-btn'
                        href="{{ route('authenticated.user.buyer.chats.chat-management', [
                            'buyer_id' => Auth::user()->id,
                            'seller_id' => $site->seller_id,
                        ]) }}">Chat
                        with Seller</a>

                </div>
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
            <!-- /order table -->


            <!-- /Invoice table -->
        </div>
        <!--/ site Content -->
    </div>

    <!-- Modal -->
    {{-- @include('_partials/_modals/modal-edit-site', ['site' => $site])
@include('_partials/_modals/modal-upgrade-plan') --}}
    <!-- /Modal -->
@endsection


@push('script')
    <script>
        // Create a Stripe client.
        var stripe = Stripe(
            'pk_test_51Mp5Z8AENQnGwICPxxpjV57pSYu20Pw4I2JYEsx4e6y9nHh2bq9t2ttONPwsPcQxh2UTsOOxScrYcIR6jGBMY4N400nC7eiDVx'
        );

        // Create an instance of Elements.
        var elements = stripe.elements();

        // Create an instance of the card Element.
        var card = elements.create('card', {
            hidePostalCode: true
        });

        // Add an instance of the card Element into the `card-element` div.
        card.mount('#card-element');

        // Handle real-time validation errors from the card Element.
        card.addEventListener('change', function(event) {
            var displayError = document.getElementById('card-errors');
            if (event.error) {
                displayError.textContent = event.error.message;
            } else {
                displayError.textContent = '';
            }
        });



        // Handle other cases if needed

        // Handle form submission.
        // var form = document.getElementById('payment-form');
        // form.addEventListener('submit', function(event) {
        //     event.preventDefault();

        //     stripe.createToken(card).then(function(result) {
        //         if (result.error) {
        //             // Inform the user if there was an error.
        //             var errorElement = document.getElementById('card-errors');
        //             errorElement.textContent = result.error.message;
        //         } else {
        //             // Send the token to your server.
        //             stripeTokenHandler(result.token);
        //         }
        //     });
        // });

        // Submit the form with the token ID.
        function stripeTokenHandler(token) {
            // Insert the token ID into the form so it gets submitted to the server.
            var form = document.getElementById('payment-form');
            var hiddenInput = document.createElement('input');
            hiddenInput.setAttribute('type', 'hidden');
            hiddenInput.setAttribute('name', 'stripeToken');
            hiddenInput.setAttribute('value', token.id);
            form.appendChild(hiddenInput);
            // Submit the form.
            form.submit();
        }
        $(document).ready(function() {

            const formCheckInputPayment = document.querySelectorAll('.form-check-input-payment');
            let getpaymentValue = $('input[name="customRadioTemp"]:checked').attr('data-payment');
            $('#payment_id').val(getpaymentValue);
            if (formCheckInputPayment) {
                $('input[name="customRadioTemp"]').on('change', function(e) {
                    const paymentInputValue = e.target.value;
                    switch (paymentInputValue) {
                        case 'accounttype_jazzcash':
                            document.querySelector('#form-credit-card').classList.add('d-none');
                            document.querySelector('#form-stripe').classList.add('d-none');
                            document.querySelector('#form-paypal').classList.add('d-none');
                            document.querySelector('#form-jazzcash').classList.remove('d-none');
                            $('.payment_id').val($(this).attr('data-payment'))

                            break;
                        case 'accounttype_stripe':
                            $('#payment_id').val($(this).attr('data-payment'));
                            console.log($('#payment_id').val());
                            document.querySelector('#form-credit-card').classList.add('d-none');
                            document.querySelector('#form-stripe').classList.remove('d-none');
                            document.querySelector('#form-paypal').classList.add('d-none');
                            break;
                        case 'accounttype_paypal':
                            document.querySelector('#form-paypal').classList.remove('d-none');
                            $('.payment_id').val($(this).attr('data-payment'))
                            console.log($('#payment_id').val());

                            document.querySelector('#form-credit-card').classList.add('d-none');
                            document.querySelector('#form-stripe').classList.add('d-none');
                            document.querySelector('#form-paypal').classList.add('d-block');
                            break;

                    }
                });
            }
        })



        $('#include_articles').change(function() {
            var withPrice = "{{ $site->price_with_articles }}";
            var withoutPrice = "{{ $site->price_without_articles }}";
            var withPriceAdmin = "{{ $site->price_with_articles_with_admin_percentage }}";
            var withoutPriceAdmin = "{{ $site->price_without_articles_with_admin_percentage }}";
            if ($(this).val() === withPrice) {
                $('#pricewithoutadmin').val(withPrice);
                $('#pricewithadmin').val(withPriceAdmin);
                $('#artilce_file_for_link').removeClass('d-none');
                $('#site_article_included').val(1);
            } else if ($(this).val() === withoutPrice) {
                $('#pricewithoutadmin').val(withoutPrice);
                $('#pricewithadmin').val(withoutPriceAdmin);
                $('#artilce_file_for_link').addClass('d-none');
                $('#site_article_included').val(0);
            } else {

            }
        });

        //$('#chat-with-seller-btn').on('click', function(event) {
          // Prevent the default action of the link
        //  event.preventDefault();

          // Remove specific properties from localStorage
        //  localStorage.removeItem('chatId');
        //  localStorage.removeItem('sellerId');
        //  localStorage.removeItem('buyerId');
         // localStorage.setItem('chatButtonClicked',true);
          // Get the auth user ID and seller ID
          //var authUserId = {{ auth()->user()->id }};
          //var sellerId = {{ $site->seller_id }};

          // Redirect to the chat management route
         // window.location.href = this.href;

          // Perform the second action: hit another route
         // hitAnotherRoute(authUserId, sellerId);
     // });

      function hitAnotherRoute(authUserId, sellerId) {
          // Perform an additional action by making an AJAX request to the second route
          $.ajax({
              url: '{{ route('authenticated.user.buyer.chats.get-intial-chat', [
                  'buyer_id' => ':buyer_id',
                  'seller_id' => ':seller_id',
              ]) }}'.replace(':buyer_id', authUserId).replace(':seller_id', sellerId),
              type: 'GET',
              success: function(response) {
                  console.log('Hit initial chat route successfully');
                  alert('hello');

                  // Save the chat ID, seller ID, and buyer ID in localStorage
                  localStorage.setItem('chatButtonClicked',true);
                  localStorage.setItem('chatId', response.chatId);
                  localStorage.setItem('sellerId', response.sellerId);
                  localStorage.setItem('buyerId', response.buyerId);

                  // Perform any further actions if needed
              },
              error: function(xhr, status, error) {
                  console.error('Error hitting initial chat route:', error);
              }
          });
      }


    </script>
@endpush

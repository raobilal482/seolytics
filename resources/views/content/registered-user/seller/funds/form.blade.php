@php
    $configData = Helper::appClasses();
    // dump($configData['style']);
    $first = null;
    $stripe = App\Models\AccountConfig::whereHas('account_type', function ($q) {
        $q->where('slug', App\Models\AccountType::SLUG_PREFIX . 'stripe');
    })->first();
    $stripe_public_key = $stripe->client_id;
    // dump($stripe);
    // dd($account_configs->first());
    if ($account_configs->first() != null) {
        $first = $account_configs->first()->type_id;
    }

    $method = \App\Models\AccountType::getDefaultDataArr();

@endphp
@extends('layouts/layoutMaster')
@section('title', 'Fund Form')
@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave-phone.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/app-dispute-list.js') }}"></script>
    <script src="{{ asset('assets/js/modal-add-ticket.js') }}"></script>

@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Funds /</span> Add
    </h4>

    <!-- Advanced Search -->
    <div class="card">
        <h5 class="card-header">Fund Form</h5>
        @if (session('status'))
            <div class="alert alert-primary m-3">
                {{ session('status') }}
            </div>
        @endif
        @if (session('delete'))
            <div class="alert alert-danger m-3">
                {{ session('delete') }}
            </div>
        @endif
        <!--Search Form -->
        <div class="card-body">
            <form id="addFundForm" class="row" method="POST"
                action="{{ route('authenticated.user.seller.funds.store') }}">
                @csrf
                <div class="col-sm-6">
                    <label class="form-label" for="type">Enter Type</label>
                    <input type="text" id="type" name="type" class="form-control" placeholder="Enter Type"
                        tabindex="-1" />
                </div>
                <div class="col-sm-6">
                    <label class="form-label" for="amount">Amount</label>
                    <input type="amount" id="amount" name="amount" class="form-control" placeholder="Enter Amount"
                        tabindex="-1" />
                </div>
                <div class="col-sm-12 mb-3">
                    <label for=""></label>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" id="is_useable" name="is_useable" checked="">
                        <label class="form-check-label" for="is_useable">Fund is Useable or Not</label>
                    </div>
                </div>

                <div class="col-sm-6">
                    <label class="form-label" for="reference_id">Enter Reference ID</label>
                    <input typse="text" id="reference_id" name="reference_id" class="form-control"
                        placeholder="Enter Reference Id" tabindex="-1" />
                </div>

                <div class="col-sm-6">
                    <label class="form-label" for="reference_type">Enter Reference Type</label>
                    <input typse="text" id="reference_type" name="reference_type" class="form-control"
                        placeholder="Enter Reference Type" tabindex="-1" />
                </div>

                @if (!empty($first) && !empty($account_configs))

                    @foreach ($account_configs as $config)
                        <div class="col-md-2 mb-md-0 my-2">
                            @php
                                $type = \App\Models\AccountType::find($config->type_id);
                            @endphp
                            <div
                                class="{{ $first == $type->id ? 'form-check custom-option custom-option-basic checked' : ' form-check custom-option custom-option-basic' }}">
                                <label
                                    class="form-check-label custom-option-content form-check-input-payment d-flex gap-3 align-items-center"
                                    for="customRadioVisa">
                                    <input name="customRadioTemp" class="form-check-input" type="radio"
                                        value="{{ $type->slug }}" id="{{ $type->slug }}"
                                        {{ $first == $type->id ? 'checked' : '' }} data-payment={{ $config->id }} />
                                    <span class="custom-option-body d-flex">
                                        <!-- <img src="{{ asset('assets/img/icons/payments/visa-' . $configData['style'] . '.png') }}" alt="visa-card" width="58" data-app-light-img="icons/payments/visa-light.png" data-app-dark-img="icons/payments/visa-dark.png"> -->
                                        <span class="ms-3">{{ $type->name }}</span>
                                    </span>
                                </label>
                            </div>

                        </div>
                    @endforeach
                @endif

                <div id="form-paypal"
                    class="{{ $account_configs->first()->account_type->name == $method['accounttype_paypal'] ? 'd-block' : 'd-none' }}">
                    <input type="hidden" class="payment_id" name="payment_id" id="payment_id">
                    <div class="mt-5">
                        Paypal show
                    </div>
                </div>
                {{-- <div id="card-element" class="mt-5"></div> --}}
                {{-- <div id="card-errors"></div> --}}



                <div id="form-stripe"
                    class="{{ $account_configs->first()->account_type->name == $method['accounttype_stripe'] ? 'd-block' : 'd-none' }}">
                    <div id="card-element" class="mt-5">
                        {{-- <input type="text" id="card-number" placeholder="Card Number">
                        <input type="text" id="expiry" placeholder="MM/YY">
                        <input type="text" id="cvc" placeholder="CVC"> --}}
                    </div>
                    <div id="card-errors"></div>
                    <input type="hidden" class="payment_id" name="payment_id" id="payment_id">
                </div>



                <div id="form-payfast"
                    class="{{ $account_configs->first()->account_type->name == $method['accounttype_payfast'] ? 'd-block' : 'd-none' }}">
                    <div class="mt-5">
                        <input type="hidden" class="payment_id" name="payment_id" id="payment_id">
                        Payfast
                    </div>
                </div>



                <div class="col-12 text-cente demo-vertical-spacing mt-4">
                    <button type="submit" id="button" class="btn btn-primary me-sm-3 me-1">Create</button>
                </div>
            </form>
        </div>

        {{--  @include('_partials/_modals/modal-add-ticket')  --}}

    @endsection


    @push('script')
        <script src="https://js.stripe.com/v3/"></script>

       <script>
            var stripe = Stripe("{{ $stripe_public_key }}")

            var elements = stripe.elements();

            // Create an instance of the card Element.
            var card = elements.create('card', {
                hidePostalCode: true
            });

            // Add an instance of the card Element into the `card-element` div.
            card.mount('#card-element');

            // Handle real-time validation errors from the card Element.
            card.addEventListener('change', function(event) {
              // console.log(event)
                var displayError = document.getElementById('card-errors');
                if (event.error) {
                    displayError.textContent = event.error.message;
                } else {
                    displayError.textContent = '';
                }
            });

            // Handle form submission.
            var form = document.getElementById('addFundForm');
            // console.log(form)
            form.addEventListener('submit', function(event) {
                event.preventDefault();
                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        // Inform the user if there was an error.
                        var errorElement = document.getElementById('card-errors');
                        errorElement.textContent = result.error.message;
                    } else {
                        // Send the token to your server.
                        stripeTokenHandler(result.token);
                    }
                });
            });

            // Submit the form with the token ID.
            function stripeTokenHandler(token) {
                // Insert the token ID into the form so it gets submitted to the server.
                var form = document.getElementById('addFundForm');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                console.log(hiddenInput)
                form.appendChild(hiddenInput);
                // Submit the form.
                form.submit();
            }
        </script>

        <script>
            $(document).ready(function() {
                // loadStripeScript()

                const formCheckInputPayment = document.querySelectorAll('.form-check-input-payment');
                let getpaymentValue = $('input[name="customRadioTemp"]:checked').attr('data-payment');
                $('#payment_id').val(getpaymentValue);
                console.log($('#payment_id').val(getpaymentValue))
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
                                //  alert()
                                $('#payment_id').val($(this).attr('data-payment'));
                                console.log($('#payment_id').val());

                                $('#form-paypal').addClass('d-none')
                                $('#form-payfast').addClass('d-none')
                                $('#form-stripe').removeClass('d-none')
                                $('#form-stripe').addClass('d-block')
                                $('#addFundForm').attr('action',
                                    "{{ route('authenticated.user.seller.funds.store') }}");

                                // loadStripeScript()


                                break;
                            case 'accounttype_paypal':
                                document.querySelector('#form-paypal').classList.remove('d-none');
                                $('.payment_id').val($(this).attr('data-payment'))
                                console.log($('#payment_id').val());
                                $('#form-stripe').addClass('d-none')
                                $('#form-payfast').addClass('d-none')
                                $('#form-paypal').removeClass('d-none')
                                $('#form-paypal').addClass('d-block')

                                $('#type-error').text('');
                                $('#amount-error').text('');
                                $('#reference_id-error').text('');
                                $('#reference_type-error').text('');
                                $('#card-errors').text('')
                                $('#input[name="cardnumber"').text('');
                                $('#input[name="exp-date"').text('');
                                $('#input[name="cvc"').text('');

                                break;
                            case 'accounttype_payfast':
                                document.querySelector('#form-payfast').classList.remove('d-none');
                                $('.payment_id').val($(this).attr('data-payment'))
                                console.log($('#payment_id').val());

                                $('#form-stripe').addClass('d-none')
                                $('#form-paypal').addClass('d-none')
                                $('#form-payfast').removeClass('d-none')
                                $('#form-payfast').addClass('d-block')
                                $('#addFundForm').attr('action', 'https://sandbox.payfast.co.za​/eng/process');
                                $('#addFundForm').append(
                                    '<input type="text" name="merchant_id" value="10033654" />');
                                $('#addFundForm').append(
                                    '<input type="text" name="merchant_key" value="a5vwxnt70fpes" />');
                                $('#addFundForm').append('<input type="text" name="amount" value="100" />');
                                $('#addFundForm').append(
                                    '<input type="text" name="item_name" value="item_name#100" />');
                                $('#addFundForm').append(
                                    '<input type="text" name="return_url" value="{{ route('authenticated.user.seller.funds.create') }}" />'
                                );
                                $('#addFundForm').append(
                                    '<input type="text" name="m_payment_id" value="01AB">');

                                // removeStripeScript();
                                // $('#card-element').removeClass('StripeElement StripeElement--empty')
                                // $('#button').remove();
                                // $('#addFundForm').append(`<button type="submit" class="btnd btn-primary me-sm-3 me-1">Created</button>`);
                                // $('#card-element').remove()
                                break;

                        }
                    });
                }
            })


            // Remove PayPal script
            function removePayPalScript() {
                var script = document.querySelector('script[src^="https://www.paypal.com/sdk/js"]');
                if (script) {
                    script.parentNode.removeChild(script);
                }
            }
            // Remove Stripe script
            function removeStripeScript() {
                var script = document.querySelector('script[src^="https://js.stripe.com/v3/"]');
                script.onload = initializeStripeExtra; // Initialize Stripe after script is loaded

                if (script) {
                    script.parentNode.removeChild(script);
                }
                // Remove Stripe iframes
                var iframes = document.querySelectorAll('iframe[frameborder^="0"]');
                if (iframes) {
                    iframes.forEach(function(iframe) {
                        iframe.parentNode.removeChild(iframe);
                    });
                }
            }

            // Load Stripe script
            function loadStripeScript() {
                // Remove existing PayPal script
                removePayPalScript();
                // Add Stripe script dynamically
                var script = document.createElement('script');
                script.src = 'https://js.stripe.com/v3/';
                script.async = false;
                // script.onload = initializeStripe; // Initialize Stripe after script is loaded
                script.onload = function() {
                    initializeStripe();
                };
                document.body.appendChild(script);
            }

            function initializeStripe() {

                // var stripe = Stripe(
                //     'pk_test_51Mp5Z8AENQnGwICPxxpjV57pSYu20Pw4I2JYEsx4e6y9nHh2bq9t2ttONPwsPcQxh2UTsOOxScrYcIR6jGBMY4N400nC7eiDVx'
                // );
                // console.log("{{ $stripe_public_key }}")

                var stripe = Stripe("{{ $stripe_public_key }}")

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

                // Handle form submission.
                var form = document.getElementById('addFundForm');
                // console.log(form)

                $('input[name="customRadioTemp"]').on('change', function(e) {
                    // console.log('object change')
                    const paymentInputValue = e.target.value;
                    $('#payment_id').val("{{ $stripe->id }}");
                    if (paymentInputValue == 'accounttype_stripe') {
                        // console.log('into Condition in')
                        // console.log(form)


                        // console.log(card)
                        form.addEventListener('submit', function(event) {
                            event.preventDefault();

                            // // Get payment form data
                            // var cardNumber = document.getElementById('card-number').value;
                            // var expiry = document.getElementById('expiry').value;
                            // var cvc = document.getElementById('cvc').value;

                            // console.log(card)


                            stripe.createToken(
                                    card
                                ).then(function(result) {
                                    console.log(result)
                                    if (result.error) {
                                        // Inform the user if there was an error.
                                        var errorElement = document.getElementById('card-errors');
                                        errorElement.textContent = result.error.message;
                                    } else {
                                        // Send the token to your server.
                                        var token = result.token;
                                        console.log(token)
                                        stripeTokenHandler(token);

                                    }
                                })
                                .catch(function(err) {
                                    // Handle any other errors that occur during token creation
                                    console.error('Error creating token:', err);
                                    console.error('Error Card creating token:', card);
                                    // Optionally display a generic error message to the user
                                    var errorElement = document.getElementById('card-errors');
                                    errorElement.textContent =
                                        'An error occurred. Please try again later. Card not found';
                                });


                        });


                    } //condition end

                }) //onChange Div





                // Submit the form with the token ID.
            }

            function stripeTokenHandler(token) {
                // Insert the token ID into the form so it gets submitted to the server.
                var form = document.getElementById('addFundForm');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'text');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);
                console.log(hiddenInput)
                form.appendChild(hiddenInput);
                // Submit the form.
                form.submit();
            }

            $('#addFundForm').on('click',function(){

            })
        </script>
    @endpush

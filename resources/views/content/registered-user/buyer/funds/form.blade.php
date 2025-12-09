@extends('layouts/layoutMaster')

@section('title', 'Fund Form')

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
<script src="{{asset('assets/js/app-dispute-list.js')}}" ></script>
<script src="{{asset('assets/js/modal-add-ticket.js')}}" ></script>
<script src="https://js.stripe.com/v3/"></script>

@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Funds /</span> Add
    </h4>

    <!-- Advanced Search -->
    <div class="card">
        <h5 class="card-header">Fund Form</h5>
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
        <div class="card-body">
          <form id="addFundForm" class="row" method="POST" action="{{route('authenticated.user.buyer.funds.store')}}" >
            @csrf
            <div class="col-sm-6">
              <label class="form-label" for="type">Enter Type</label>
              <input type="text" id="type" name="type" class="form-control" placeholder="Enter Type" tabindex="-1" />
            </div>
            <div class="col-sm-6">
              <label class="form-label" for="amount">Amount</label>
              <input type="amount" id="amount" name="amount" class="form-control" placeholder="Enter Amount" tabindex="-1" />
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
              <input typse="text" id="reference_id" name="reference_id" class="form-control" placeholder="Enter Reference Id" tabindex="-1" />
            </div>

            <div class="col-sm-6">
              <label class="form-label" for="reference_type">Enter Reference Type</label>
              <input typse="text" id="reference_type" name="reference_type" class="form-control" placeholder="Enter Reference Type" tabindex="-1" />
            </div>

            <div id="card-element" class="mt-5">
              <!-- A Stripe Element will be inserted here. -->
            </div>
            <div id="card-errors"></div>
            <div class="col-12 text-cente demo-vertical-spacing mt-4">
              <button type="submit" class="btn btn-primary me-sm-3 me-1">Create</button>
            </div>
          </form>
          </div>

  {{--  @include('_partials/_modals/modal-add-ticket')  --}}
@endsection


@push('script')
<script>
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
@endpush



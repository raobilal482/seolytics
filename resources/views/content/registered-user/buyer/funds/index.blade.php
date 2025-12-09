@extends('layouts/layoutMaster')

@section('title', 'Fund Buyer List - Apps')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />


<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />

@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>


@endsection

@section('page-script')
<script src="{{asset('assets/js/app-fund-buyer-list.js')}}"></script>
<script src="{{asset('assets/js/modal-add-fund.js')}}"></script>
<script src="https://js.stripe.com/v3/"></script>


@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Funds /</span> List
</h4>

<!-- Site List Table -->
<div class="card">
  <div class="card-header">
    <h5 class="card-title">Filter</h5>
    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
    </div>
  </div>
  <div class="card-datatable table-responsive">
    <table class="datatables-funds table border-top">
      <thead>
        <tr>
          <th></th>
          <th></th>
          <th>Type</th>
          <th>Amount</th>
          {{-- <th>User</th> --}}
          <th>Useable</th>
          <th>Reference Id</th>
          <th>Reference Type</th>
          {{-- <th>actions</th> --}}
        </tr>
      </thead>
    </table>
  </div>
</div>
@include('_partials._modals.model-add-fund')
@endsection


{{--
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
@endpush --}}

@push('script')
<script>
      var form = document.getElementById('addFundForm');
      // console.log(form)
            form.addEventListener('submit', function(event) {
              event.preventDefault();
              // console.log(stripe.createToken(card))

              console.log('sssd')
                stripe.createToken(card).then(function(result) {
                    if (result.error) {
                        // Inform the user if there was an error.

                        var errorElement = document.getElementById('card-errors');
                        errorElement.textContent = result.error.message;
                    } else {
                        // Send the token to your server.
                        // delay(1000)

                        var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);

                form.appendChild(hiddenInput);
                  console.log(form)
                // Submit the form.
                form.submit();
                        // stripeTokenHandler(result.token);
                    }
                });
            });
</script>
@endpush


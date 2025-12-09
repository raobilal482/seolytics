<!-- Add Account Config Modal -->
<div class="modal fade" id="addFundModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-simple">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3>Add Fund</h3>
          <p>Fund Submission For User Verification.</p>
        </div>
        <form id="addFundForm" class="row" >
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

          <div id="card-elements">
            <!-- A Stripe Element will be inserted here. -->
          </div>
          <div id="card-errors"></div>
          <div class="col-12 text-center demo-vertical-spacing">
            <button type="submit" class="btn btn-primary me-sm-3 me-1">Create</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Discard</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--/ Add Category Modal -->
<script src="https://js.stripe.com/v3/"></script>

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
            card.mount('#card-elements');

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
                        delay(1000)
                        console.log('object Model Else')
                        var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);

                form.appendChild(hiddenInput);
                  // console.log(form)
                // Submit the form.
                form.submit();
                        // stripeTokenHandler(result.token);
                    }
                });
            });

            // Submit the form with the token ID.
            function stripeTokenHandler(token) {
                // Insert the token ID into the form so it gets submitted to the server.
                // var form = document.getElementById('addFundForm');
                var hiddenInput = document.createElement('input');
                hiddenInput.setAttribute('type', 'hidden');
                hiddenInput.setAttribute('name', 'stripeToken');
                hiddenInput.setAttribute('value', token.id);

                form.appendChild(hiddenInput);
                  console.log(form)
                // Submit the form.
                form.submit();
            }
</script>

<!-- Add Account Config Modal -->
<div class="modal fade" id="addSellerToBuyerRating" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-simple">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3>Add New Account Config</h3>
          <p>Account Configuration you may use and assign to your users.</p>
        </div>
        <form id="addSellerToBuyerForm" class="row" >
          <div class="col-12 mb-3">
            <label class="form-label" for="user_id">Buyers</label>
            <select id="addAccountConfig" name="user_id" class="select2 form-select form-select-lg" data-allow-clear="true">
                @foreach ($buyers as $buyer)
                  <option value={{$buyer->id}}>{{$buyer->displayName()}}</option>
                @endforeach
            </select>
          </div>

          <div class="col-sm-12">
            <label class="form-label" for="title">Title</label>
            <input type="text" id="title" name="title" class="form-control" placeholder="Enter Title" tabindex="-1" />
          </div>
          <div class="col-sm-12">
            <label class="form-label" for="rater">Rate Buyer</label>
            <div id="rateYo"></div>
          </div>
          
          <div class="col-12">
            <label class="form-label" for="review">Detail</label>
            <textarea id="review" name="review" class="form-control bootstrap-maxlength-example" rows="5" maxlength="255"></textarea>
          </div>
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

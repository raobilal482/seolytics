
<!-- Add Role Modal -->
<div class="modal fade" id="addDisputeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-simple modal-dialog-centered modal-add-new-role">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-4">
            <h3 class="role-title">Add New Dispute</h3>
            <p>Add Disputes for Orders</p>
          </div>
          <!-- Add role form -->

          <form id="addDisputeForm" class="row g-3" method="POST" action="{{ route('authenticated.user.disputes.store') }}" enctype="multipart/form-data">
            @csrf
            <input type="number" name="order_id" id="order_id" value="{{ $order->id }}" hidden>
            <div class="col-12 mb-4">
              <label class="form-label" for="subject">Dispute Reason</label>
              <input type="text" id="reason" name="reason" value="" class="form-control" placeholder="Enter a valid Reason" tabindex="-1" />
              <!-- @error('subject')
              <span class="text-danger">{{ $message }}</span>
              @enderror -->
            </div>

              <div class="col-12 mb-4">
                <label class="form-label" for="description">Dispute Description</label>
                <textarea id="description" name="description" value="" class="form-control" placeholder="Enter Description for Dispute" tabindex="-1" ></textarea>
                <!-- @error('description')
                    <span class="text-danger">{{ $message }}</span>
                @enderror -->
            </div>
            <div class="col-12 mb-4">
              <label class="form-label" for="dispute_file">Attach File for Dispute</label>
              <input type="file" id="dispute_file" name="dispute_file[]" multiple  class="form-control"
               tabindex="-1"  />
              <!-- @error('subject')
              <span class="text-danger">{{ $message }}</span>
              @enderror -->
            </div>

            <div class="col-12 text-center">
              <button type="submit" class="btn btn-primary me-sm-3 me-1">Add Dispute</button>
              <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
          </form>
          <!--/ Add role form -->
        </div>
      </div>
    </div>
  </div>
  <!--/ Add Role Modal -->

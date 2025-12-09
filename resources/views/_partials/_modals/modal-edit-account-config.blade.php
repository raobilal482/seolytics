<!-- Edit Account Config Modal -->
<div class="modal fade" id="editAccountConfigModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-simple">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3>Edit Account Config</h3>
          <p>Edit Account Config as per your requirements.</p>
        </div>
        <form id="editAccountConfigForm" class="row">
          <input type="hidden" id="id" name="id">
          <div class="col-12 mb-3">
            <label class="form-label" for="type_id">Account Type</label>
            <select id="select2Basic" name="type_id" class="select2 form-select form-select-lg" data-allow-clear="true">
                @foreach ($account_type as $type)
                  <option value={{$type->id}}>{{$type->name}}</option>
                @endforeach
            </select>
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="client_id">Client ID</label>
            <input type="text" id="client_id" name="client_id" class="form-control" placeholder="Enter Client Id" tabindex="-1" />
          </div>
          <div class="col-sm-6">
            <label class="form-label" for="client_secret">Client Secret</label>
            <input type="text" id="client_secret" name="client_secret" class="form-control" placeholder="Enter Client Secret" tabindex="-1" />
          </div>
          <div class="col-12">
            <label class="form-label" for="details">Detail</label>
            <textarea id="details" name="details" class="form-control bootstrap-maxlength-example" rows="5" maxlength="255"></textarea>
          </div>
          <div class="col-sm-3 mb-3">
            <label class="form-label invisible d-none d-sm-inline-block">Button</label>
            {{-- <button type="submit" class="btn btn-primary mt-1 mt-sm-0">Update</button> --}}
            <button type="submit" class="btn btn-primary me-sm-3 me-1">Create</button>

          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--/ Edit Category Modal -->

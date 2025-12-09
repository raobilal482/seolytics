<!-- Add Account Config Modal -->
<div class="modal fade" id="addAccountConfigModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-simple">
        <div class="modal-content p-3 p-md-5">
            <div class="modal-body">
                <button type="button" class="btn-close btn-pinned" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="text-center mb-4">
                    <h3>Add New Account Config</h3>
                    <p>Account Configuration you may use and assign to your users.</p>
                </div>
                <form id="addAccountConfigForm" class="row">
                    <div class="col-12 mb-3">
                        <label class="form-label" for="type_id">Account Type</label>
                        <select id="addAccountConfig" name="type_id" class="select2 form-select form-select-lg"
                            data-allow-clear="true">
                            @foreach ($account_type as $type)
                                <option value={{ $type->id }}>{{ $type->name }}</option>
                            @endforeach
                        </select>
                        @error('type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="client_id">Client ID</label>
                        <input type="text" id="client_id" name="client_id" class="form-control"
                            placeholder="Enter Client Id" tabindex="-1" />
                        @error('client_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label" for="client_secret">Client Secret</label>
                        <input type="text" id="client_secret" name="client_secret" class="form-control"
                            placeholder="Enter Client Secret" tabindex="-1" />
                        @error('client_secret')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="details">Detail</label>
                        <textarea id="details" name="details" class="form-control bootstrap-maxlength-example" rows="5" maxlength="255"></textarea>
                        @error('details')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 text-center demo-vertical-spacing">
                        <button type="submit" class="btn btn-primary me-sm-3 me-1">Create</button>
                        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                            aria-label="Close">Discard</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!--/ Add Category Modal -->

<!-- Edit User Modal -->
<div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-simple modal-edit-user">
    <div class="modal-content p-3 p-md-5">
      <div class="modal-body">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="text-center mb-4">
          <h3>Edit User Information</h3>
        </div>
        <form action="{{ route('authenticated.admin.manage.users.update', $user->id) }}" id="editUserForm" class="row g-3" onsubmit="return false" enctype="multipart/form-data" method="POST">
          @csrf
          <div class="col-12 col-md-6">
            <label class="form-label" for="first_name">First Name</label>
            <input type="text" value="{{ $user->first_name }}" id="first_name" name="first_name" class="form-control" placeholder="John" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label" for="last_name">Last Name</label>
            <input type="text" value="{{ $user->last_name }}" id="last_name" name="last_name" class="form-control" placeholder="Doe" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label" for="email">Email</label>
            <input type="text" value="{{ $user->email }}" id="email" name="email" class="form-control" placeholder="example@domain.com" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label" for="identity_number">CNIC/Passport Number</label>
            <input type="text" value=" $user->identity_number }}" id="identity_number" name="identity_number" class="form-control modal-edit-tax-id" placeholder="123 456 7890" />
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label" for="phone_number">Phone Number</label>
            <div class="input-group input-group-merge">
              <span class="input-group-text">+1</span>
              <input type="text" value="{{ $user->phone_number }}" id="phone_number" name="phone_number" class="form-control" placeholder="202 555 0111" />
            </div>
          </div>
          <div class="col-12 col-md-6">
            <label class="form-label" for="register_type">Roles</label>
            <select id="register_type" name="register_type" class="select2 form-select" multiple>
              <option value="">Select Roles</option>
              @foreach ($roles as $role_name)
              <option {{ in_array($role_name, $user->getRoleNames()->toArray()) ? 'selected' : '' }} value="{{ $role_name }}">{{ $role_name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-12">
            <label class="switch">
              <input type="checkbox" {{ $user->is_active ? 'checked' : '' }} name="is_active" value="{{ $user->is_active }}" class="switch-input">
              <span class="switch-toggle-slider">
                <span class="switch-on"></span>
                <span class="switch-off"></span>
              </span>
              <span class="switch-label">Is Active?</span>
            </label>
          </div>
          <div class="col-12 text-center">
            <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!--/ Edit User Modal -->

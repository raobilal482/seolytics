@extends('layouts/layoutMaster')

@section('title', 'User Management - Crud App')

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
<script src="{{asset('js/laravel-user-management.js')}}"></script>
@endsection

@section('content')

<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Users</span>
            <div class="d-flex align-items-end mt-2">
              <h3 class="mb-0 me-2">{{$totalUser}}</h3>
            </div>
            <small>Total Users</small>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="bx bx-user bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Verified Users</span>
            <div class="d-flex align-items-end mt-2">
              <h3 class="mb-0 me-2">{{$verified}}</h3>
              <small class="text-success">({{ round(($verified / $totalUser) * 100) }}%)</small>
            </div>
            <small>Recent analytics </small>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="bx bx-user-check bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Non Admin</span>
            <div class="d-flex align-items-end mt-2">
              <h3 class="mb-0 me-2">{{$nonAdminUsers}}</h3>
              <small class="text-success">({{ round(($nonAdminUsers / $totalUser) * 100) }}%)</small>
            </div>
            <small>Recent analytics</small>
          </div>
          {{--  <div class="col-md-2 p-4">
            <label class="switch switch-primary">
                <input type="checkbox" name="switch_account"
                    class="switch-input dt-input show_filters" />
                <span class="switch-toggle-slider">
                </span>
                <span class="switch-label">Switch to Seller</span>
            </label>
        </div>  --}}
          <span class="badge bg-label-danger rounded p-2">
            <i class="bx bx-group bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="content-left">
            <span>Verification Pending</span>
            <div class="d-flex align-items-end mt-2">
              <h3 class="mb-0 me-2">{{$notVerified}}</h3>
              <small class="text-danger">({{ round(($notVerified / $totalUser) * 100) }}%)</small>
            </div>
            <small>Recent analytics</small>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="bx bx-user-voice bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="message-area"></div>

<!-- Users List Table -->
<div class="card">
    <div class="card-header ">
      <form class="dt_adv_search" id="filterForm" method="GET">
        <div class="row mb-1">
            <div class="col-12">
                <div class="row g-3">
                  {{--  <div class="col-12 col-sm-6 col-lg-4">
                    <label class="form-label">Subject</label>
                    <input type="text" name="subject" class="form-control dt-input dt-full-name"
                        data-column=1 placeholder="Enter Subject" data-column-index="0">
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                  <label class="form-label">Description</label>
                  <input type="text" name="description" class="form-control dt-input dt-full-name"
                      data-column=1 placeholder="Enter Description" data-column-index="0">
              </div>  --}}
                  <div class="col-12 col-sm-6 col-lg-4">
                    <label class="form-label">User Role</label>
                    <select id="user_role" name="user_role" class="form-select dt-input" data-column=5
                        data-column-index="5">
                        <option value=""> Select User Role </option>
                        @foreach ($roles as $role)
                            <option value="{{ $role }}"> {{ $role }} </option>
                        @endforeach
                    </select>
                </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="form-label">User Verified</label>
                        <select id="user_verified" name="user_verified" class="form-select dt-input" data-column=5
                            data-column-index="5">
                            <option value=""> Select Verified User </option>
                            <option value="true">Verified</option>
                            <option value="false">Non-Verified</option>
                        </select>
                    </div>


                    {{--  <div class="col-12 col-sm-6 col-lg-12">
                        <label for="formRange2" class="form-label">Price Range</label>
                        <input type="range" name="price" class="form-range dt-range" data-column="4"
                            min="{{ $min_price_order }}" max="{{ $max_price_order }}" value="{{ $min_price_order }}"
                            id="price">
                        <div class="d-flex justify-content-between">
                            <div class="price-labels" id="price-labels">{{ $min_price_order }}</div>
                            <div class="price-labels">{{ $max_price_order }}</div>
                        </div>
                    </div>  --}}
                  </form>
                    {{--  <div class="col-12 col-sm-6 col-lg-5">
                        <label class="form-label">Order By</label>
                        <select id="order_by" name="order_by" class="form-select dt-input">
                            <option value=""> Select Value </option>
                            @foreach ($columns as $column)
                                <option value="{{ $column }}"> {{ ucfirst($column) }} </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-5">
                        <label class="form-label">Sort By</label>
                        <select id="sort" name="sort" class="form-select dt-input" data-column=6
                            data-column-index="6">
                            <option value=""> Select Value </option>
                            <option value="asc"> Ascending </option>
                            <option value="desc"> Desending </option>
                        </select>
                    </div>  --}}
                    <div class="d-flex justify-content-end">
                        <button id="submitBt" type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
          <h5 class="card-title mb-0">All Users</h5>
          <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
            <div class="col-md-4 user_role"></div>
            <div class="col-md-4 user_status"></div>
            <div class="col-md-4"></div>
          </div>
      </div>
      <div class="d-flex justify-content-end px-3 pb-3">
        <button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#offcanvasAddUser">Add User</button>
      </div>

  <div class="card-datatable table-responsive">
    <table class="dt-advanced-search table border-top">
      <thead>
        <tr>
          <th></th>
          <th>Id</th>
          <th>User</th>
          <th>Email</th>
          <th>Verified</th>
          <th>role</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
  </div>
  <!-- Offcanvas to add new user -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddUser" aria-labelledby="offcanvasAddUserLabel">
    <div class="offcanvas-header">
      <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Add User</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body mx-0 flex-grow-0">
      <form  class="add-new-user pt-0" id="addNewUserForm" method="POST" enctype="multipart/form-data">
        {{--  <input type="hidden" name="id" id="user_id">  --}}
        @csrf
        <div class="mb-3">
          <label class="form-label" for="first_name">First Name</label>
          <input type="text" class="form-control" id="first_name" placeholder="John Doe" name="first_name"
            aria-label="John Doe" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="last_name">Last Name</label>
          <input type="text" class="form-control" id="last_name" placeholder="John Doe" name="last_name"
            aria-label="John Doe" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input type="text" id="email" class="form-control" placeholder="john.doe@example.com"
            aria-label="john.doe@example.com" name="email" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="phone_number">Phone Number</label>
          <input type="text" id="phone_number" class="form-control" placeholder=""
            aria-label="" name="phone_number" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="whatsaap">Whatsapp</label>
          <input type="text" id="whatsaap" class="form-control" placeholder="Whatsaap" aria-label="sebt_batch_number" name="whatsaap" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="sebt_batch_number">Company</label>
          <input type="text" id="sebt_batch_number" name="sebt_batch_number" class="form-control" placeholder="SEBT Batch Number"
            aria-label="sebt_batch_number" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Password</label>
          <input type="password" id="password" class="form-control" placeholder="Password" aria-label="password"
            name="password" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="password_confirmation">Confirm Password</label>
          <input type="password" id="password_confirmation" class="form-control" placeholder="Confirm Password" aria-label="password_confirmation"
            name="password_confirmation" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="register_type">User Role</label>
          <select id="register_type" class="form-select" name="register_type">
            <option value="">Select Register Type</option>
            @foreach ($roles as $role_name)
              <option value="{{ $role_name }}">{{ $role_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label for="identity_number" class="form-label">CNIC/passport Number</label>
          <input value="{{ old('identity_number') }}" type="text"
            class="form-control @error('identity_number') is-invalid @enderror" id="cnic_number" name="identity_number"
            placeholder="Enter your CNIC/passport Number">
          @error('identity_number')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>

        <div class="mb-3">
          <label for="identity_file" class="form-label">CNIC/Passport Picture</label>
          <input type="file" class="form-control @error('identity_file') is-invalid @enderror" id="identity_file"
            name="identity_file">
          @error('identity_file')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>
        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Submit</button>
        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
      </form>
    </div>
  </div>

  <!-- Offcanvas to edit user -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditUser" aria-labelledby="offcanvasEditUserLabel">
    <div class="offcanvas-header">
      <h5 id="offcanvasEditUserLabel" class="offcanvas-title">Edit User</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body mx-0 flex-grow-0">
      <form class="add-new-user pt-0" id="EditUserForm" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="user_id" id="user_id">
        <div class="mb-3">
          <label class="form-label" for="first_name">First Name</label>
          <input type="text" class="form-control" id="first_name" placeholder="John Doe" name="first_name"
            aria-label="John Doe" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="last_name">First Name</label>
          <input type="text" class="form-control" id="last_name" placeholder="John Doe" name="last_name"
            aria-label="John Doe" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="email">Email</label>
          <input type="text" id="email" class="form-control" placeholder="john.doe@example.com"
            aria-label="john.doe@example.com" name="email" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="phone_number">Phone Number</label>
          <input type="text" id="phone_number" class="form-control" placeholder="" aria-label="" name="phone_number" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="whatsaap">Whatsapp</label>
          <input type="text" id="whatsaap" class="form-control" placeholder="Whatsaap" aria-label="sebt_batch_number"
            name="whatsaap" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="sebt_batch_number">Company</label>
          <input type="text" id="sebt_batch_number" name="sebt_batch_number" class="form-control"
            placeholder="SEBT Batch Number" aria-label="sebt_batch_number" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="password">Password</label>
          <input type="password" id="password" class="form-control" placeholder="Password" aria-label="password"
            name="password" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="password_confirmation">Confirm Password</label>
          <input type="password" id="password_confirmation" class="form-control" placeholder="Confirm Password"
            aria-label="password_confirmation" name="password_confirmation" />
        </div>
        <div class="mb-3">
          <label class="form-label" for="register_type">User Role</label>
          <select id="register_type" class="form-select" name="register_type">
            <option value="">Select Register Type</option>
            @foreach ($roles as $role_name)
            <option value="{{ $role_name }}">{{ $role_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="mb-3">
          <label for="identity_number" class="form-label">CNIC/passport Number</label>
          <input value="{{ old('identity_number') }}" type="text"
            class="form-control @error('identity_number') is-invalid @enderror" id="cnic_number" name="identity_number"
            placeholder="Enter your CNIC/passport Number">
          @error('identity_number')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>

        <div class="mb-4">
          <label for="identity_file" class="form-label">CNIC/Passport Picture</label>
          <input type="file" class="form-control @error('identity_file') is-invalid @enderror" id="identity_file"
            name="identity_file">
          @error('identity_file')
          <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
          </span>
          @enderror
        </div>
        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Submit</button>
        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
      </form>
    </div>
  </div>
</div>
@endsection

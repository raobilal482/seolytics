@php
$configData = Helper::appClasses();
$customizerHidden = 'customizer-hide';
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Register Cover - Pages')

@section('vendor-style')
<!-- Vendor -->
<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />
@endsection

@section('page-style')
<!-- Page -->
<link rel="stylesheet" href="{{asset('assets/vendor/css/pages/page-auth.css')}}">
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/pages-auth.js')}}"></script>
@endsection

@section('content')
<div class="authentication-wrapper authentication-cover">
  <div class="authentication-inner row m-0">

    <!-- /Left Text -->
    <div class="d-none d-lg-flex col-lg-7 col-xl-8 align-items-center p-5">
      <div class="w-100 d-flex justify-content-center">
        <img src="{{asset('assets/img/illustrations/girl-with-laptop-'.$configData['style'].'.png')}}" class="img-fluid"
          alt="Login image" width="700" data-app-dark-img="illustrations/girl-with-laptop-dark.png"
          data-app-light-img="illustrations/girl-with-laptop-light.png">

      </div>
    </div>
    <!-- /Left Text -->

    <!-- Register -->
    <div class="d-flex col-12 col-lg-5 col-xl-4 align-items-center authentication-bg p-sm-5 p-4">
      <div class="w-px-400 mx-auto">
        <!-- Logo -->
        <div class="app-brand mb-5">
          <a href="{{url('/')}}" class="app-brand-link gap-2">
            <span
              class="app-brand-logo demo">@include('_partials.macros',["width"=>25,"withbg"=>'var(--bs-primary)'])</span>
            <span class="app-brand-text demo text-body fw-bold">{{config('variables.templateName')}}</span>
          </a>
        </div>
        <!-- /Logo -->
        <h4 class="mb-2">Adventure starts here 🚀</h4>
        <p class="mb-4">Make your app management easy and fun!</p>
        @include('_partials.flash-message')
        <form class="mb-3" action="{{ route('register') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb3">
            <label for="register_type" class="form-label">Register Type</label>
            <select id="register_type" name="register_type"
              class="select2 form-select form-select-lg @error('first_name') is-invalid @enderror"
              data-allow-clear="true">
              <option value="">Select Register Type</option>
              <option {{ old('register_type')== \App\Models\User::SELLER ? "selected" : ""  }} value="{{ \App\Models\User::SELLER }}">{{ \App\Models\User::SELLER }}</option>
              <option {{ old('register_type')== \App\Models\User::BUYER ? "selected" : ""  }} value="{{ \App\Models\User::BUYER }}">{{ \App\Models\User::BUYER }}</option>
            </select>
            @error('register_type')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="first_name" class="form-label">First Name</label>
            <input value="{{ old('first_name') }}" type="text" class="form-control @error('first_name') is-invalid @enderror" id="first_name"
              name="first_name" placeholder="Enter your First Name" autofocus>
            @error('first_name')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="last_name" class="form-label">Last Name</label>
            <input value="{{ old('last_name') }}" type="text" class="form-control @error('last_name') is-invalid @enderror" id="last_name"
              name="last_name" placeholder="Enter your Last Name">
            @error('last_name')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input value="{{ old('email') }}" type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
              placeholder="Enter your Email">
            @error('email')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="sebt_batch_number" class="form-label">SEBT Batch No.</label>
            <input value="{{ old('sebt_batch_number') }}" type="text" class="form-control" id="sebt_batch_number" name="sebt_batch_number"
              placeholder="Enter your SEBT Batch No.">
            @error('sebt_batch_number')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="phone_number" class="form-label">Phone Number</label>
            <input value="{{ old('phone_number') }}" type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number"
              name="phone_number" placeholder="Enter your Phone Number">
            @error('phone_number')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="whatsaap" class="form-label">Whatsapp</label>
            <input value="{{ old('whatsaap') }}" type="text" class="form-control @error('whatsaap') is-invalid @enderror" id="whatsaap"
              name="whatsaap" placeholder="Enter your Whatsaap">
            @error('whatsaap')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password">Password</label>
            <div class="input-group input-group-merge">
              <input value="{{ old('password') }}" type="password" id="password" class="form-control @error('password') is-invalid @enderror"
                name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="password" />
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password_confirmation">Confirm Password</label>
            <div class="input-group input-group-merge">
              <input type="password" id="password_confirmation"
                class="form-control @error('password_confirmation') is-invalid @enderror" name="password_confirmation"
                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                aria-describedby="password" />
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
            @error('password_confirmation')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="identity_number" class="form-label">CNIC/passport Number</label>
            <input value="{{ old('identity_number') }}" type="text" class="form-control @error('identity_number') is-invalid @enderror" id="cnic_number"
              name="identity_number" placeholder="Enter your CNIC/passport Number">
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

          {{-- <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
              <label class="form-check-label" for="terms-conditions">
                I agree to
                <a href="javascript:void(0);">privacy policy & terms</a>
              </label>
            </div>
          </div> --}}
          <button class="btn btn-primary d-grid w-100">
            Sign up
          </button>
        </form>

        <p class="text-center">
          <span>Already have an account?</span>
          <a href="{{route('login')}}">
            <span>Sign in instead</span>
          </a>
        </p>

        <div class="divider my-4">
          <div class="divider-text">or</div>
        </div>

        <div class="d-flex justify-content-center">
          <a href="javascript:;" class="btn btn-icon btn-label-facebook me-3">
            <i class="tf-icons bx bxl-facebook"></i>
          </a>

          <a href="javascript:;" class="btn btn-icon btn-label-google-plus me-3">
            <i class="tf-icons bx bxl-google-plus"></i>
          </a>

          <a href="javascript:;" class="btn btn-icon btn-label-twitter">
            <i class="tf-icons bx bxl-twitter"></i>
          </a>
        </div>
      </div>
    </div>
    <!-- /Register -->
  </div>
</div>
@endsection

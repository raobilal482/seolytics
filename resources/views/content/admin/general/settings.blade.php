@extends('layouts/layoutMaster')

@section('title', 'Settings Details - Apps')

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave.js')}}"></script>
<script src="{{asset('assets/vendor/libs/cleavejs/cleave-phone.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-ecommerce-settings.js')}}"></script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Store /</span> Settings
</h4>

<div class="row g-4">

  <!-- Navigation -->
  <div class="col-12 col-lg-4">
    <div class="d-flex justify-content-between flex-column mb-3 mb-md-0">
      <ul class="nav nav-align-left nav-pills flex-column">
        <li class="nav-item mb-1">
          <a class="nav-link active" href="javascript:void(0);">
            <i class="bx bx-store me-2"></i>
            <span class="align-middle">General Settings</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
  <!-- /Navigation -->

  <!-- Options -->
  <div class="col-12 col-lg-8 pt-4 pt-lg-0">

    <div class="tab-content p-0">
      <!-- Store Details Tab -->
      <div class="tab-pane fade show active" id="store_details" role="tabpanel">
        <form method="POST" action="{{ route('authenticated.admin.general.settings') }}">
          @csrf
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title m-0">Payment Settings</h5>
          </div>
          <div class="card-body">

            <div class="row mb-3 g-3">
              <div class="col-12 col-md-6"><label class="form-label mb-0" for="settings[contributer_seller_fund]">Store
                  Minimum Fund for contributer seller</label>
                <input value="{{ old('settings[contributer_seller_fund]', \App\Models\Setting::getSettingByKey('contributer_seller_fund') ?? '') }}" type="text" class="form-control" id="settings[contributer_seller_fund]" placeholder="100.00"
                  name="settings[contributer_seller_fund]" aria-label="minimum fund for contributer seller fund">
              </div>
            </div>

            <div class="col-12 col-md-6"><label class="form-label mb-0" for="settings[contributer_buyer_fund]">Minimum Required Fund for buyer to Place  Order</label>

            <input  type="text" class="form-control" id="settings[contributer_buyer_fund]" placeholder="100.00"
              name="settings[contributer_buyer_fund]" value="{{ old('settings[contributer_buyer_fund]', \App\Models\Setting::getSettingByKey('contributer_buyer_fund') ?? '') }}" >

          </div>
        </div>


          </div>
        </div>

        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title m-0">Order Settings</h5>
          </div>
          <div class="card-body">
            <div class="row mb-3 g-3">
              <div class="col-12 col-md-6"><label class="form-label mb-0" for="settings[contributer_seller_order_accept_days]">How many days Seller can Accept Order</label>
                <input  type="text" class="form-control" id="settings[contributer_seller_order_accept_days]"
                  name="settings[contributer_seller_order_accept_days]" value="{{ old('settings[contributer_seller_order_accept_days]', \App\Models\Setting::getSettingByKey('contributer_seller_order_accept_days') ?? '') }}" >
              </div>
            </div>

            <div class="col-12 col-md-6"><label class="form-label mb-0" for="settings[contributer_buyer_delivery_accpet_days]">How many days Buyer can Accept Delivery</label>
            <input  type="text" class="form-control" id="settings[contributer_buyer_delivery_accpet_days]"
              name="settings[contributer_buyer_delivery_accpet_days]" value="{{ old('settings[contributer_buyer_delivery_accpet_days]', \App\Models\Setting::getSettingByKey('contributer_buyer_delivery_accpet_days') ?? '') }}" >
          </div>
        </div>
          </div>


          <div class="card mb-4">
            <div class="card-header">
              <h5 class="card-title m-0">Price Settings</h5>
            </div>
            <div class="card-body">
              <div class="row mb-3 g-3">
                <div class="col-12 col-md-6"><label class="form-label mb-0" for="settings[site_percentage]">Set Percentage</label>
                  <input  type="number" class="form-control" id="settings[site_percentage]"
                  value="{{ old('settings[site_percentage]', \App\Models\Setting::getSettingByKey('site_percentage') ?? '') }}"
                    name="settings[site_percentage]" >
                </div>
              </div>

              <div class="col-12 col-md-6"><label class="form-label mb-0" for="settings[set_currency]">Set Currency</label>
              <input  type="text" class="form-control" id="settings[set_currency]"
              value="{{ old('settings[set_currency]', \App\Models\Setting::getSettingByKey('set_currency') ?? '') }}"
                name="settings[set_currency]">
            </div>
          </div>
            </div>

        </div>
        <div class="d-flex justify-content-end gap-3">
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
        </form>
      </div>
    </div>

  </div>
  <!-- /Options-->
</div>

@endsection

@extends('layouts/layoutMaster')


@if(isset($model))
@section('title', 'Edit Site - Apps')
@else
@section('title', 'Add Site - Apps')
@endif

@section('vendor-style')
<link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/typography.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/katex.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/quill/editor.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/select2/select2.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/dropzone/dropzone.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/flatpickr/flatpickr.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/tagify/tagify.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css')}}" />
<link rel="stylesheet" href="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.css')}}" />
@endsection

@section('vendor-script')
<script src="{{asset('assets/vendor/libs/quill/katex.js')}}"></script>
<script src="{{asset('assets/vendor/libs/quill/quill.js')}}"></script>
<script src="{{asset('assets/vendor/libs/select2/select2.js')}}"></script>
<script src="{{asset('assets/vendor/libs/dropzone/dropzone.js')}}"></script>
<script src="{{asset('assets/vendor/libs/jquery-repeater/jquery-repeater.js')}}"></script>
<script src="{{asset('assets/vendor/libs/flatpickr/flatpickr.js')}}"></script>
<script src="{{asset('assets/vendor/libs/tagify/tagify.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js')}}"></script>
<script src="{{asset('assets/vendor/libs/sweetalert2/sweetalert2.js')}}"></script>
@endsection

@section('page-script')
<script src="{{asset('assets/js/app-site-add.js')}}"></script>
@endsection

@section('content')
<h4 class="py-3 mb-4">
  <span class="text-muted fw-light">Sites /</span><span> @if(isset($model))
  Edit Site
  @else
  Add Site
  @endif</span>
</h4>

<div class="app-ecommerce">
      <div class="row">
        <!-- First column-->
        <div class="col">
          <!-- Ownership Code section -->
          @if(session('ownership_code') || (isset($model) && $model->ownership_code && !$model->is_active))
          <div class="card mb-4">
            <div class="card-header">
              <h5 class="card-tile mb-0">Ownership Code</h5>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <div class="mt-4">
                  <div class="alert alert-info">
                    <h4 class="alert-heading">Verify Domain Ownership</h4>
                    <p>To verify ownership of your domain, please follow these steps:</p>
                    <ol>
                      <li>Create a new text file in the root directory of your domain.</li>
                      <li>Open the text file and paste the following code:</li>
                      <pre
                        class="bg-light p-2"><code id="ownershipCode">{{ session('ownership_code') ?? $model->ownership_code }}</code></pre>
                      <a href="javascript:void(0)" class="btn btn-outline-secondary btn-sm" onclick="copyOwnershipCode()">Copy
                        Code</a>
                      <p class="mb-0">Note: Ensure that the code is copied exactly as provided, without any extra spaces or
                        characters.
                      </p>
                      <li>Save the file with a name like "seolytics_verification.txt" in your domain's root directory.</li>
                      <li>After saving the file, click the "Verify" button below.</li>
                    </ol>
                    <p>Once you've completed these steps, we will verify the ownership of your domain.</p>
                    <p class="mb-0">Thank you!</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <form action="{{ route('authenticated.user.seller.sites.ownership-verify', $model->id) }}" method="POST">
                @csrf
              <button type="submit" class="btn btn-primary">Verify</button>
              </form>
            </div>
          </div>
          @endif
          <!-- /Ownership Code section -->
      </div>
    </div>
  <form id="siteForm" class="row" @if(isset($model))
    action="{{ route('authenticated.admin.general.sites.update', $model->id) }}" @else
    action="{{ route('authenticated.admin.general.sites.store') }}" @endif method="POST" enctype="multipart/form-data">
    @csrf
    @if(isset($model))
    @method('PUT')
    @endif

    <!-- Add Product -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

      <div class="d-flex flex-column justify-content-center">
        <h4 class="mb-1 mt-3"></h4>@if(isset($model))
        Edit Site
        @else
        Add a new Site
        @endif
        <p class="text-muted">Please add all the following info of the site</p>
      </div>
      <div class="d-flex align-content-center flex-wrap gap-3">
        <button type="submit" class="btn btn-primary">Save</button>
      </div>

    </div>

    <div class="row">
      <!-- First column-->
      <div class="col-12 col-lg-8">
        <!-- Product Information -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-tile mb-0">Product information</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label" for="title">Title</label>
              <input type="text" class="form-control @error('title') is-invalid @enderror"
                id="title" placeholder="Title" name="title"
                aria-label="Title"
                value="{{ old('title', $model->title ?? '') }}">
              @error('title')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            {{--  Radios  --}}
                <div class="col-md mb-2">
                  <label class="switch switch-primary">
                    <input type="checkbox" name="with_articles" class="switch-input" checked />
                    <span class="switch-toggle-slider">
                      <span class="switch-on">
                        <i class="bx bx-check"></i>
                      </span>
                      <span class="switch-off">
                        <i class="bx bx-x"></i>
                      </span>
                    </span>
                    <span class="switch-label">With Articles</span>
                  </label>
                </div>

            {{--  /Radios  --}}

            <div class="mb-3">
              <label class="form-label" for="domain_article_link">Domain or Article Link</label>
              <input type="url" class="form-control @error('domain_article_link') is-invalid @enderror"
                id="domain_article_link" placeholder="Domain or Article Link" name="domain_article_link"
                aria-label="Domain or Article Link"
                value="{{ old('domain_article_link', $model->domain_article_link ?? '') }}">
              @error('domain_article_link')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <!-- Ownership Type -->
            <div class="mb-3 col ecommerce-select2-dropdown">
              <label class="form-label mb-1" for="site_ownership_type_id">
                Ownership Type
              </label>
              <select id="site_ownership_type_id" name="site_ownership_type_id"
                class="select2 form-select @error('site_ownership_type_id') is-invalid @enderror"
                data-placeholder="Select Ownership Type">
                <option value="">Select Ownership Type</option>
                @foreach ($site_ownership_types as $site_ownership_type)
                <option value="{{ $site_ownership_type->id }}" {{ old('site_ownership_type_id', $model->
                  site_ownership_type_id ?? '') == $site_ownership_type->id ? 'selected' : '' }}>
                  {{ $site_ownership_type->name }}
                </option>
                @endforeach
              </select>
              @error('site_ownership_type_id')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <!-- Site Type -->
            <div class="mb-3 col ecommerce-select2-dropdown">
              <label class="form-label mb-1" for="site_type_id">
                Site Type
              </label>
              <select id="site_type_id" name="site_type_id"
                class="select2 form-select @error('site_type_id') is-invalid @enderror" data-placeholder="Select Type">
                <option value="">Select Type</option>
                @foreach ($site_types as $site_type)
                <option value="{{ $site_type->id }}" {{ old('site_type_id', $model->site_type_id ?? '') == $site_type->id ?
                  'selected' : '' }}>
                  {{ $site_type->name }}
                </option>
                @endforeach
              </select>
              @error('site_type_id')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="order_completion_days">Order Completion Days</label>
              <input type="number" class="form-control @error('order_completion_days') is-invalid @enderror"
                id="order_completion_days" placeholder="Order Completion Days" name="order_completion_days"
                aria-label="Order Completion Days"
                value="{{ old('order_completion_days', $model->order_completion_days ?? '') }}">
              @error('order_completion_days')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
          </div>
        </div>
        <!-- /Product Information -->

        <!-- Rankings -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">Rankings</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label" for="moz_da">MOZ DA</label>
              <input type="number" min="0" max="100" class="form-control @error('moz_da') is-invalid @enderror" id="moz_da" placeholder="MOZ DA"
                name="moz_da" aria-label="MOZ DA" value="{{ old('moz_da', $model->moz_da ?? '') }}">
              @error('moz_da')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="semrush_as">SEMRUSH As</label>
              <input type="number" min="0" max="100" class="form-control @error('semrush_as') is-invalid @enderror" id="semrush_as"
                placeholder="SEMRUSH As" name="semrush_as" aria-label="SEMRUSH As"
                value="{{ old('semrush_as', $model->semrush_as ?? '') }}">
              @error('semrush_as')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="semrush_trafic">SEMRUSH Trafic</label>
              <input type="number" class="form-control @error('semrush_trafic') is-invalid @enderror" id="semrush_trafic"
                placeholder="SEMRUSH Trafic" name="semrush_trafic" aria-label="SEMRUSH Trafic"
                value="{{ old('semrush_trafic', $model->semrush_trafic ?? '') }}">
              @error('semrush_trafic')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="ahref_dr">Ahref DR</label>
              <input type="number" min="0" max="100" class="form-control @error('ahref_dr') is-invalid @enderror" id="ahref_dr"
                placeholder="Ahref DR" name="ahref_dr" aria-label="Ahref DR"
                value="{{ old('ahref_dr', $model->ahref_dr ?? '') }}">
              @error('ahref_dr')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="ahref_trafic">Ahref Trafic</label>
              <input type="number" class="form-control @error('ahref_trafic') is-invalid @enderror" id="ahref_trafic"
                placeholder="Ahref Trafic" name="ahref_trafic" aria-label="Ahref Trafic"
                value="{{ old('ahref_trafic', $model->ahref_trafic ?? '') }}">
              @error('ahref_trafic')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="ahref_reffering_domain">Ahref Referring Domains</label>
              <input type="number" class="form-control @error('ahref_reffering_domain') is-invalid @enderror"
                id="ahref_reffering_domain" placeholder="Ahref Referring Domains" name="ahref_reffering_domain"
                aria-label="Ahref Referring Domains"
                value="{{ old('ahref_reffering_domain', $model->ahref_reffering_domain ?? '') }}">
              @error('ahref_reffering_domain')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="ahref_linked_domains">Ahref Linked Domains</label>
              <input type="number" class="form-control @error('ahref_linked_domains') is-invalid @enderror"
                id="ahref_linked_domains" placeholder="Ahref Linked Domains" name="ahref_linked_domains"
                aria-label="Ahref Linked Domains" value="{{ old('ahref_linked_domains', $model->ahref_linked_domains ?? '') }}">
              @error('ahref_linked_domains')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
          </div>
        </div>
        <!-- /Rankings -->
      </div>
      <!-- /First column -->

      <!-- Second column -->
      <div class="col-12 col-lg-4">
        <!-- Pricing Card -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">Pricing</h5>
          </div>
          <div class="card-body">
            <!-- Base Price -->
            <div class="mb-3">
              <label class="form-label" for="price">Price</label>
              <input type="number" class="form-control @error('price') is-invalid @enderror" id="price" placeholder="Price"
                name="price" aria-label="Price" value="{{ old('price', $model->price ?? '') }}">
              @error('price')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
          </div>
        </div>
        <!-- /Pricing Card -->

        <!-- Organize Card -->
        <div class="card mb-4">
          <div class="card-header">
            <h5 class="card-title mb-0">Organize</h5>
          </div>
          <div class="card-body">
            <!-- Language -->
            <div class="mb-3 col ecommerce-select2-dropdown">
              <label class="form-label mb-1" for="language_id">
                Language
              </label>
              <select id="language_id" name="language_id"
                class="select2 form-select @error('language_id') is-invalid @enderror" data-placeholder="Select Language">
                <option value="">Select Language</option>
                @foreach ($languages as $language)
                <option value="{{ $language->id }}" {{ old('language_id', $model->language_id ?? '') == $language->id ?
                  'selected' : '' }}>
                  {{ $language->name }}
                </option>
                @endforeach
              </select>
              @error('language_id')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
            <!-- Category -->
            <div class="mb-3 col ecommerce-select2-dropdown">
              <label class="form-label mb-1 d-flex justify-content-between align-items-center" for="category_id">
                <span>Category</span>
              </label>
              <select id="category_id" name="category_id"
                class="select2 form-select @error('category_id') is-invalid @enderror" data-placeholder="Select Category">
                <option value="">Select Category</option>
                @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id', $model->category_id ?? '') == $category->id ?
                  'selected' : '' }}>
                  {{ $category->name }}
                </option>
                @endforeach
              </select>
              @error('category_id')
              <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
              </span>
              @enderror
            </div>
          </div>
        </div>
        <!-- /Organize Card -->
      </div>
      <!-- /Second column -->
    </div>
  </form>
</div>

@endsection

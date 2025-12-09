@extends('layouts/layoutMaster')

@section('title', 'Site List - Apps')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/app-admin-site.js') }}"></script>
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Sites /</span> List
    </h4>

    <!-- Advanced Search -->
    <div class="card">
      <div class="d-flex justify-content-between">
        <h5 class="card-header">Site Listing</h5>
        <div class="col-md-2 p-4">
          <label class="switch switch-primary">
              <input type="checkbox" name="show_filters"
                  class="switch-input dt-input show_filters" />
              <span class="switch-toggle-slider">
              </span>
              <span class="switch-label">Show Filters</span>
          </label>
      </div>
      </div>
        <!--Search Form -->
        <div class="card-body d-none filterbox">
            <form class="dt_adv_search" id="filterForm" method="GET">
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label class="form-label">Title</label>
                                <input type="text" id="title" name="title" class="form-control dt-input dt-full-name"
                                    data-column=1 placeholder="Title" data-column-index="0">
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label class="form-label">Language</label>
                                <select id="language" name="language" class="form-select dt-input" data-column=5
                                    data-column-index="5">
                                    <option value=""> Select Language </option>
                                    @foreach ($languages as $language)
                                        <option value="{{ $language->id }}"> {{ $language->name }} </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label class="form-label">Category</label>
                                <select id="category" name="category" class="form-select dt-input" data-column=6
                                    data-column-index="6">
                                    <option value=""> Select Category </option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"> {{ $category->name }} </option>
                                    @endforeach
                                </select>
                            </div>
                            {{--  <div class="col-md-2 mb-2">
                                <label class="switch switch-primary">
                                    <input type="checkbox" id="with_articles" name="with_articles" id="with_articles"
                                        class="switch-input dt-input" data-column=2 data-column-index="2" />
                                    <span class="switch-toggle-slider">
                                    </span>
                                    <span class="switch-label">With Articles</span>
                                </label>
                            </div>  --}}
                            <div class="col-md-8 mb-2">
                                <label class="switch switch-primary">
                                    <input type="checkbox" id="is_active" name="is_active" id="is_active" class="switch-input dt-input"
                                        data-column=7 data-column-index="7" />
                                    <span class="switch-toggle-slider">
                                    </span>
                                    <span class="switch-label">Verified</span>
                                </label>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                              <label for="formRange2" class="form-label">Price Range with Articles</label>
                              <input type="range" id="price_with_articles" name="price_with_articles" class="form-range dt-range" data-column="4"
                                  min="{{ $price_with_articles_min }}" max="{{ $price_with_articles_max }}"
                                  value="{{ $price_with_articles_min }}"
                                  id="price">
                              <div class="d-flex justify-content-between">
                                  <div class="price-labels" id="price-labels">{{ $price_with_articles_min }}</div>
                                  <div class="price-labels">{{ $price_with_articles_max }}</div>
                              </div>
                          </div>
                          <div class="col-12 col-sm-6 col-lg-4">
                            <label for="formRange2" class="form-label">Price Range without Articles</label>
                            <input type="range" id="price_without_articles" name="price_without_articles" class="form-range dt-range" data-column="4"
                                min="{{ $price_without_articles_min }}" max="{{ $price_without_articles_max }}"
                                value="{{ $price_without_articles_min }}"
                                id="price">
                            <div class="d-flex justify-content-between">
                                <div class="price-labels" id="price-labels">{{ $price_without_articles_min }}</div>
                                <div class="price-labels">{{ $price_without_articles_max }}</div>
                            </div>
                        </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="formRange2" class="form-label">Moz Domain Authority</label>
                                <input type="range" id="moz_da" name="moz_da" class="form-range dt-range" data-column="3"
                                    min="{{ $moz_da_min }}" max="{{ $moz_da_max }}" value="{{ $moz_da_min }}"
                                    id="formRange2">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $moz_da_min }}</div>
                                    <div class="price-labels">{{ $moz_da_max }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="formRange2" class="form-label">Semrush Authority Score</label>
                                <input type="range" id="semrush_as" name="semrush_as" class="form-range dt-range" data-column="3"
                                    min="{{ $semrush_as_min }}" max="{{ $semrush_as_max }}" value="{{ $semrush_as_min }}"
                                    id="formRange2">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $semrush_as_min }}</div>
                                    <div class="price-labels"> {{ $semrush_as_max }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="formRange2" class="form-label">Semrush Traffic </label>
                                <input type="range" id="semrush_trafic" name="semrush_trafic" class="form-range dt-range" data-column="3"
                                    min="{{ $semrush_trafic_min }}" max="{{ $semrush_trafic_max }}"
                                    value="{{ $semrush_trafic_min }}" id="formRange2">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $semrush_trafic_min }}</div>
                                    <div class="price-labels">{{ $semrush_trafic_max }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="formRange2" class="form-label">Ahrefs Domain Rating</label>
                                <input type="range" id="ahref_dr" name="ahref_dr" class="form-range dt-range" data-column="3"
                                    min="{{ $ahref_dr_min }}" max="{{ $ahref_dr_max }}" value="{{ $ahref_dr_min }}"
                                    id="formRange2">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $ahref_dr_min }}</div>
                                    <div class="price-labels">{{ $ahref_dr_max }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="formRange2" class="form-label">Ahrefs Traffic</label>
                                <input type="range" id="ahref_trafic" name="ahref_trafic" class="form-range dt-range" data-column="3"
                                    min="{{ $ahref_trafic_min }}" max="{{ $ahref_trafic_max }}"
                                    value="{{ $ahref_trafic_min }}" id="formRange2">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $ahref_trafic_min }}</div>
                                    <div class="price-labels">{{ $ahref_trafic_max }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="formRange2" class="form-label">Ahrefs Referring Domains</label>
                                <input type="range" id="ahref_referring_domains" name="ahref_referring_domains" class="form-range dt-range"
                                    data-column="3" min="{{ $ahref_reffering_domain_min }}"
                                    max="{{ $ahref_reffering_domain_max }}" value="{{ $ahref_reffering_domain_min }}"
                                    id="formRange2">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $ahref_reffering_domain_min }}</div>
                                    <div class="price-labels">{{ $ahref_reffering_domain_max }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-4">
                                <label for="formRange2" class="form-label">Ahref Linked Domains</label>
                                <input type="range" id="ahref_linked_domains" name="ahref_linked_domains" class="form-range dt-range"
                                    data-column="3" min="{{ $ahref_linked_domains_min }}"
                                    max="{{ $ahref_linked_domains_max }}" value="{{ $ahref_linked_domains_min }}"
                                    id="formRange2">
                                <div class="d-flex justify-content-between">
                                    <div class="price-labels" id="price-labels">{{ $ahref_linked_domains_min }}</div>
                                    <div class="price-labels">{{ $ahref_linked_domains_max }}</div>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6 col-lg-5">
                                <label class="form-label">Order By</label>
                                <select id="order_by" id="order_by" name="order_by" class="form-select dt-input">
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
                            </div>
                            {{--  <div class="col-12 col-sm-6 col-lg-5">
                              <label class="form-label">Hide Deleted Sites</label>
                              <select name="show_trash_sites" id="show_trash_sites" class="form-select dt-input" data-column=6
                                  data-column-index="6">
                                  <option value=""> Select Value </option>
                                  <option value="1"> With Trash </option>
                                  <option value="0"> without Trash </option>
                              </select>
                          </div>  --}}
                            <div class="col-md-5 pt-4">
                              <label class="switch switch-primary">
                                  <input type="checkbox" name="show_trash_sites" id="show_trash_sites"
                                      class="switch-input dt-input" data-column=2 data-column-index="2" />
                                  <span class="switch-toggle-slider">
                                  </span>
                                  <span class="switch-label">Show Deleted Sites</span>
                              </label>
                          </div>
                            <div class="d-flex justify-content-end">
                                <button id="submitBt" type="submit" class="btn btn-primary">Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        {{--  <div class="d-flex justify-content-end px-4 pb-3">
            <a href="{{ route('authenticated.admin.general.sites.create') }}" type="button" class="btn btn-primary" id="addButton">Add Site</a>
        </div>  --}}
        <hr class="mt-0">
        <div class="card-datatable table-responsive">
            <table class="dt-advanced-search table border-top">
                <thead>
                    <tr>
                        <th></th>
                        {{--  <th></th>  --}}
                        <th>Title</th>
                        <th>Rank</th>
                        <th>price</th>
                        <th>language</th>
                        <th>category</th>
                        <th>Verified</th>
                        <th>actions</th>
                    </tr>
                </thead>

            </table>
        </div>
    </div>


@endsection

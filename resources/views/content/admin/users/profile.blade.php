@extends('layouts/layoutMaster')

@section('title', 'User Profile - Profile')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.css') }}">
@endsection

<!-- Page -->
@section('page-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-profile.css') }}" />
@endsection


@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/app-user-view-account.js') }}"></script>
@endsection

@section('content')
    <div class="d-flex justify-content-between">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">User Profile /</span> Profile
        </h4>
        @if($read_notification->isNotEmpty())
        <div class="col-md-2 p-4">
            <form id="switchForm" action="{{ route('authenticated.user.profile.profile.store') }}" method="POST">
                @csrf
                <label class="switch switch-primary">
                    <input type="checkbox" name="switch_account" class="switch-input dt-input show_filters" />
                    <span class="switch-toggle-slider"></span>
                    @if($user->current_role == \App\Models\User::SELLER)
                    <span class="switch-label">Switch to Buyer</span>
                    @endif
                  @if ($user->current_role == \App\Models\User::BUYER)
                    <span class="switch-label">Switch to Seller</span>
                  @endif
                </label>
                <input type="hidden" name="user_id" value="{{ $user->id }}">

            </form>
        </div>
        @endif
    </div>

    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 mt-5">
                {{--  <div class="user-profile-header-banner">
                    <img src="https://placehold.co/600x400" alt="Banner image" class="rounded-top">
                </div>  --}}
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="https://placehold.co/400" alt="user image"
                            class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img">
                    </div>
                    <div class="flex-grow-1 mt-3 mt-sm-5">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4>{{ $user->displayName() }}</h4>
                                <ul
                                    class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                    <li class="list-inline-item fw-medium">
                                        <i class='bx bx-pen'></i> {{ $user->current_role }}
                                    </li>
                                    <li class="list-inline-item fw-medium">
                                        <i class='bx bx-map'></i> Vatican City
                                    </li>
                                    <li class="list-inline-item fw-medium">
                                        <i class='bx bx-calendar-alt'></i> Joined
                                        {{ Carbon\Carbon::parse($user->created_at)->diffForHumans() }}
                                    </li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between ">

                              @if($notification->isEmpty())
                              @if ($user->current_role == \App\Models\User::BUYER)
                                  <form action="{{ route('authenticated.user.notification.store') }}" method="POST">
                                      @csrf
                                      <button type="submit" class="btn btn-primary text-nowrap me-2">
                                          <i class='bx bx-transfer-alt me-1'></i> Request to Switch to Seller Account
                                      </button>
                                      <input type="text" name="reference_type" value="buyer_account_switch_request" hidden>
                                      <input type="text" name="content" value="Buyer Wants to Switch Account to Seller" hidden>
                                  </form>
                              @endif

                              @if ($user->current_role == \App\Models\User::SELLER)
                                  <form action="{{ route('authenticated.user.notification.store') }}" method="POST">
                                      @csrf
                                      <button type="submit" class="btn btn-primary text-nowrap me-2">
                                          <i class='bx bx-transfer-alt me-1'></i> Request to Switch to Buyer Account
                                      </button>
                                      <input type="text" name="reference_type" value="seller_account_switch_request" hidden>
                                      <input type="text" name="content" value="Seller Wants to Switch Account to Buyer" hidden>
                                  </form>
                              @endif
                          @endif


                                <a href="{{ route('authenticated.user.profile.profile.edit', $user->id) }}"
                                    class="btn btn-primary text-nowrap" data-bs-toggle="offcanvas"
                                    data-bs-target="#offcanvasEditUser">
                                    <i class='bx bx-user-check me-1'></i>Edit Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Header -->

    <!-- Navbar pills -->
    {{--  <div class="row">
        <div class="col-md-12">
            <ul class="nav nav-pills flex-column flex-sm-row mb-4">
                <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class='bx bx-user me-1'></i>
                        Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('pages/profile-teams') }}"><i
                            class='bx bx-group me-1'></i> Teams</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('pages/profile-projects') }}"><i
                            class='bx bx-grid-alt me-1'></i> Projects</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ url('pages/profile-connections') }}"><i
                            class='bx bx-link-alt me-1'></i> Connections</a></li>
            </ul>
        </div>
    </div>  --}}
    <!--/ Navbar pills -->

    <!-- User Profile Content -->
    <div class="row">
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- About User -->
            <div class="card mb-4">
                <div class="card-body">
                    <small class="text-muted text-uppercase">About</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3"><i class="bx bx-user"></i><span
                                class="fw-medium mx-2">Full Name:</span> <span>{{ $user->displayName() }}</span></li>
                        {{--  <li class="d-flex align-items-center mb-3"><i class="bx bx-check"></i><span
                                class="fw-medium mx-2">Status:</span> <span>Active</span></li>  --}}
                        <li class="d-flex align-items-center mb-3"><i class="bx bx-star"></i><span
                                class="fw-medium mx-2">Role:</span> <span>{{ $user->current_role }}</span></li>
                        {{--  <li class="d-flex align-items-center mb-3"><i class="bx bx-flag"></i><span
                                class="fw-medium mx-2">Country:</span> <span>USA</span></li>
                        <li class="d-flex align-items-center mb-3"><i class="bx bx-detail"></i><span
                                class="fw-medium mx-2">Languages:</span> <span>English</span></li>  --}}
                    </ul>
                    <small class="text-muted text-uppercase">Contacts</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex align-items-center mb-3"><i class="bx bx-phone"></i><span
                                class="fw-medium mx-2">Contact:</span> <span>{{ $user->phone_number }}</span></li>
                        {{--  <li class="d-flex align-items-center mb-3"><i class="bx bx-chat"></i><span
                                class="fw-medium mx-2">Skype:</span> <span>john.doe</span></li>  --}}
                        <li class="d-flex align-items-center mb-3"><i class="bx bx-envelope"></i><span
                                class="fw-medium mx-2">Email:</span> <span>{{ $user->email }}</span></li>
                    </ul>
                    <small class="text-muted text-uppercase">Teams</small>
                    {{--  <ul class="list-unstyled mt-3 mb-0">
                        <li class="d-flex align-items-center mb-3"><i class="bx bxl-github text-primary me-2"></i>
                            <div class="d-flex flex-wrap"><span class="fw-medium me-2">Backend Developer</span><span>(126
                                    Members)</span></div>
                        </li>
                        <li class="d-flex align-items-center"><i class="bx bxl-react text-info me-2"></i>
                            <div class="d-flex flex-wrap"><span class="fw-medium me-2">React Developer</span><span>(98
                                    Members)</span></div>
                        </li>
                    </ul>  --}}
                </div>
            </div>
            <!--/ About User -->
            <!-- Profile Overview -->
            {{--  <div class="card mb-4">
                <div class="card-body">
                    <small class="text-muted text-uppercase">Overview</small>
                    <ul class="list-unstyled mt-3 mb-0">
                        <li class="d-flex align-items-center mb-3"><i class="bx bx-check"></i><span
                                class="fw-medium mx-2">Site Created:</span> <span>13.5k</span></li>
                        <li class="d-flex align-items-center mb-3"><i class='bx bx-customize'></i><span
                                class="fw-medium mx-2">Orders:</span> <span>146</span></li>
                        <li class="d-flex align-items-center"><i class="bx bx-user"></i><span
                                class="fw-medium mx-2">Connections:</span> <span>897</span></li>
                    </ul>
                </div>
            </div>  --}}
            <!--/ Profile Overview -->
        </div>
        <div class="col-xl-8 col-lg-7 col-md-7">
            <!-- Activity Timeline -->
            <div class="card card-action mb-4">
                {{--  <div class="card-header align-items-center">
                    <h5 class="card-action-title mb-0"><i class='bx bx-list-ul me-2'></i>Activity Timeline</h5>
                    <div class="card-action-element">
                        <div class="dropdown">
                            <button type="button" class="btn dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"
                                aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="javascript:void(0);">Share timeline</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0);">Suggest edits</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="javascript:void(0);">Report bug</a></li>
                            </ul>
                        </div>
                    </div>
                </div>  --}}
                {{--  <div class="card-body">
                    <ul class="timeline ms-2">
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point-wrapper"><span
                                    class="timeline-point timeline-point-warning"></span></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Client Meeting</h6>
                                    <small class="text-muted">Today</small>
                                </div>
                                <p class="mb-2">Project meeting with john @10:15am</p>
                                <div class="d-flex flex-wrap">
                                    <div class="avatar me-3">
                                        <img src="{{ asset('assets/img/avatars/3.png') }}" alt="Avatar"
                                            class="rounded-circle" />
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Lester McCarthy (Client)</h6>
                                        <span>CEO of Infibeam</span>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point-wrapper"><span
                                    class="timeline-point timeline-point-info"></span></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Create a new project for client</h6>
                                    <small class="text-muted">2 Day Ago</small>
                                </div>
                                <p class="mb-0">Add files to new design folder</p>
                            </div>
                        </li>
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point-wrapper"><span
                                    class="timeline-point timeline-point-primary"></span></span>
                            <div class="timeline-event">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Shared 2 New Project Files</h6>
                                    <small class="text-muted">6 Day Ago</small>
                                </div>
                                <p class="mb-2">Sent by Mollie Dixon <img src="{{ asset('assets/img/avatars/4.png') }}"
                                        class="rounded-circle ms-3" alt="avatar" height="20" width="20"></p>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="javascript:void(0)" class="me-3">
                                        <img src="{{ asset('assets/img/icons/misc/pdf.png') }}" alt="Document image"
                                            width="20" class="me-2">
                                        <span class="h6">App Guidelines</span>
                                    </a>
                                    <a href="javascript:void(0)">
                                        <img src="{{ asset('assets/img/icons/misc/doc.png') }}" alt="Excel image"
                                            width="20" class="me-2">
                                        <span class="h6">Testing Results</span>
                                    </a>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-item timeline-item-transparent">
                            <span class="timeline-point-wrapper"><span
                                    class="timeline-point timeline-point-success"></span></span>
                            <div class="timeline-event pb-0">
                                <div class="timeline-header mb-1">
                                    <h6 class="mb-0">Project status updated</h6>
                                    <small class="text-muted">10 Day Ago</small>
                                </div>
                                <p class="mb-0">Woocommerce iOS App Completed</p>
                            </div>
                        </li>
                        <li class="timeline-end-indicator">
                            <i class="bx bx-check-circle"></i>
                        </li>
                    </ul>
                </div>
            </div>  --}}
            <!--/ Activity Timeline -->
            {{--  <div class="row">
                <!-- Connections -->
                <div class="col-lg-12 col-xl-6">
                    <div class="card card-action mb-4">
                        <div class="card-header align-items-center">
                            <h5 class="card-action-title mb-0">Connections</h5>
                            <div class="card-action-element">
                                <div class="dropdown">
                                    <button type="button" class="btn dropdown-toggle hide-arrow p-0"
                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                            class="bx bx-dots-vertical-rounded"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="javascript:void(0);">Share connections</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Suggest edits</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Report bug</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/avatars/2.png') }}" alt="Avatar"
                                                    class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Cecilia Payne</h6>
                                                <small class="text-muted">45 Connections</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <button class="btn btn-label-primary btn-icon btn-sm"><i
                                                    class="bx bx-user"></i></button>
                                        </div>
                                    </div>
                                </li>
                                <li class="mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/avatars/3.png') }}" alt="Avatar"
                                                    class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Curtis Fletcher</h6>
                                                <small class="text-muted">1.32k Connections</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <button class="btn btn-primary btn-icon btn-sm"><i
                                                    class="bx bx-user"></i></button>
                                        </div>
                                    </div>
                                </li>
                                <li class="mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/avatars/10.png') }}" alt="Avatar"
                                                    class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Alice Stone</h6>
                                                <small class="text-muted">125 Connections</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <button class="btn btn-primary btn-icon btn-sm"><i
                                                    class="bx bx-user"></i></button>
                                        </div>
                                    </div>
                                </li>
                                <li class="mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/avatars/7.png') }}" alt="Avatar"
                                                    class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Darrell Barnes</h6>
                                                <small class="text-muted">456 Connections</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <button class="btn btn-label-primary btn-icon btn-sm"><i
                                                    class="bx bx-user"></i></button>
                                        </div>
                                    </div>
                                <li class="mb-3">
                                    <div class="d-flex align-items-start">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/avatars/12.png') }}" alt="Avatar"
                                                    class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Eugenia Moore</h6>
                                                <small class="text-muted">1.2k Connections</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <button class="btn btn-label-primary btn-icon btn-sm"><i
                                                    class="bx bx-user"></i></button>
                                        </div>
                                    </div>
                                </li>
                                <li class="text-center">
                                    <a href="javascript:;">View all connections</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>  --}}
                <!--/ Connections -->
                <!-- Teams -->
                {{--  <div class="col-lg-12 col-xl-6">
                    <div class="card card-action mb-4">
                        <div class="card-header align-items-center">
                            <h5 class="card-action-title mb-0">Teams</h5>
                            <div class="card-action-element">
                                <div class="dropdown">
                                    <button type="button" class="btn dropdown-toggle hide-arrow p-0"
                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                            class="bx bx-dots-vertical-rounded"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="javascript:void(0);">Share teams</a></li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Suggest edits</a></li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li><a class="dropdown-item" href="javascript:void(0);">Report bug</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <li class="mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/icons/brands/react-label.png') }}"
                                                    alt="Avatar" class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">React Developers</h6>
                                                <small class="text-muted">72 Members</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:;"><span
                                                    class="badge bg-label-danger">Developer</span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/icons/brands/support-label.png') }}"
                                                    alt="Avatar" class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Support Team</h6>
                                                <small class="text-muted">122 Members</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:;"><span class="badge bg-label-primary">Support</span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/icons/brands/figma-label.png') }}"
                                                    alt="Avatar" class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">UI Designers</h6>
                                                <small class="text-muted">7 Members</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:;"><span class="badge bg-label-info">Designer</span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/icons/brands/vue-label.png') }}"
                                                    alt="Avatar" class="rounded-circle" />
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Vue.js Developers</h6>
                                                <small class="text-muted">289 Members</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:;"><span
                                                    class="badge bg-label-danger">Developer</span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-start">
                                            <div class="avatar me-3">
                                                <img src="{{ asset('assets/img/icons/brands/twitter-label.png') }}"
                                                    alt="Avatar" class="rounded-circle" />
                                            </div>
                                            <div class="me-w">
                                                <h6 class="mb-0">Digital Marketing</h6>
                                                <small class="text-muted">24 Members</small>
                                            </div>
                                        </div>
                                        <div class="ms-auto">
                                            <a href="javascript:;"><span
                                                    class="badge bg-label-secondary">Marketing</span></a>
                                        </div>
                                    </div>
                                </li>
                                <li class="text-center">
                                    <a href="javascript:;">View all teams</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!--/ Teams -->
            </div>  --}}
            <!-- Projects table -->
            {{--  <div class="card mb-4">
                <h5 class="card-header">Projects List</h5>
                <div class="table-responsive mb-3">
                    <table class="table datatable-project">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th></th>
                                <th>Project</th>
                                <th class="text-nowrap">Total Task</th>
                                <th>Progress</th>
                                <th>Hours</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>  --}}
            <!--/ Projects table -->
        </div>
    </div>
    <!--/ User Profile Content -->


    <!-- Offcanvas to edit user -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEditUser" aria-labelledby="offcanvasEditUserLabel">
        <div class="offcanvas-header">
            <h5 id="offcanvasEditUserLabel" class="offcanvas-title">Edit User</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body mx-0 flex-grow-0">
            {{--  <form action="{{ route('authenticated.user.profile.profile.update',['profile' => $user->id]) }}" class="add-new-user pt-0" id="EditUserForm" method="POST" enctype="multipart/form-data">  --}}
            <form action="{{ route('authenticated.user.profile.profile.update', $user->id) }}" class="add-new-user pt-0"
                id="EditUserForm" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')
                <input type="hidden" value="{{ $user->id }}" name="id" id="user_id">
                <div class="mb-3">
                    <label class="form-label" for="first_name">First Name</label>
                    <input type="text" class="form-control" value="{{ $user->first_name }}" id="first_name"
                        placeholder="John Doe" name="first_name" aria-label="John Doe" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="last_name">First Name</label>
                    <input type="text" class="form-control" value="{{ $user->last_name }}" id="last_name"
                        placeholder="John Doe" name="last_name" aria-label="John Doe" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="text" id="email" class="form-control" value="{{ $user->email }}"
                        placeholder="john.doe@example.com" aria-label="john.doe@example.com" name="email" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="phone_number">Phone Number</label>
                    <input type="text" id="phone_number" class="form-control" value="{{ $user->phone_number }}"
                        placeholder="" aria-label="" name="phone_number" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="whatsaap">Whatsapp</label>
                    <input type="text" id="whatsaap" class="form-control" value="{{ $user->whatsaap }}"
                        placeholder="Whatsaap" aria-label="sebt_batch_number" name="whatsaap" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="sebt_batch_number">Company</label>
                    <input type="text" id="sebt_batch_number" name="sebt_batch_number" class="form-control"
                        placeholder="SEBT Batch Number" aria-label="sebt_batch_number" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" class="form-control" placeholder="Password"
                        aria-label="password" name="password" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password_confirmation">Confirm Password</label>
                    <input type="password" id="password_confirmation" class="form-control"
                        placeholder="Confirm Password" aria-label="password_confirmation" name="password_confirmation" />
                </div>
                <div class="mb-3">
                    <label class="form-label" for="register_type">User Role</label>
                    <select id="register_type" class="form-select" name="register_type">
                        <option value="">Select Register Type</option>
                        {{--  @foreach ($roles as $role_name)
          <option value="{{ $role_name }}">{{ $role_name }}</option>
          @endforeach  --}}
                    </select>
                </div>
                <div class="mb-3">
                    <label for="identity_number" class="form-label">CNIC/passport Number</label>
                    <input value="{{ old('identity_number') }}" type="text"
                        class="form-control @error('identity_number') is-invalid @enderror" id="cnic_number"
                        name="identity_number" placeholder="Enter your CNIC/passport Number">
                    @error('identity_number')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="identity_file" class="form-label">CNIC/Passport Picture</label>
                    <input type="file" class="form-control @error('identity_file') is-invalid @enderror"
                        id="identity_file" name="identity_file">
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

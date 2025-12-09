@extends('layouts/layoutMaster')

@section('title', 'Site View - Pages')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/@form-validation/umd/styles/index.min.css') }}" />
@endsection

@section('page-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-user-view.css') }}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/moment/moment.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/cleavejs/cleave-phone.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/bundle/popular.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-bootstrap5/index.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/@form-validation/umd/plugin-auto-focus/index.min.js') }}"></script>
@endsection

@section('page-script')
    {{--  <script src="{{asset('assets/js/app-buyer-order-list.js')}}"></script>  --}}
    <script src="{{ asset('assets/js/app-ticket-view.js') }}"></script>
    {{--  <script src="{{asset('assets/js/app-site-view-account.js')}}"></script>  --}}
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Ticket / View </span>
    </h4>
    <div class="row">
        @if (@session('status'))
            <span class="alert alert-success"> {{ session('status') }}</span>
        @endif
        <!-- Site Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
            <!-- Site Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="site-avatar-section">
                        <div class=" d-flex align-items-center flex-column">
                            <div class="site-info text-center">
                                <h4 class="mb-2">{{ $ticket->subject }}</h4>
                                <span class="badge bg-label-secondary">{{ $ticket->type->name }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-around flex-wrap my-4 py-3">
                        <div class="d-flex align-items-start me-4 mt-3 gap-3">
                            <span class="badge bg-label-primary p-2 rounded"><i class='bx bx-check bx-sm'></i></span>
                            <div>
                                <h5 class="mb-0">0</h5>
                                <span>Order</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-start mt-3 gap-3">
                            <span class="badge bg-label-primary p-2 rounded"><i class='bx bx-customize bx-sm'></i></span>
                            <div>
                                <h5 class="mb-0">0</h5>
                                <span>Domains</span>
                            </div>
                        </div>
                    </div>
                    <h5 class="pb-2 border-bottom mb-4">Details</h5>
                    <div class="info-container">
                        <ul class="list-unstyled">
                            <li class="mb-3">
                                <span class="fw-medium me-2">Ticket Created By:</span>
                                <span>{{ $ticket->creator->first_name }} {{ $ticket->creator->last_name }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Ticket Assign to:</span>
                                <span>{{ $ticket->assignee->first_name }} {{ $ticket->assignee->last_name }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Ticket Description:</span>
                                <span>{{ $ticket->description }}</span>
                            </li>
                            <li class="mb-3">
                                <span class="fw-medium me-2">Ticket Status:</span>
                                <span>{{ $ticket->statuses->last()->name }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12 order-1 order-md-0">
                <!-- Site Card -->
                <div class="card mb-4">
                  <div class="card-body">
                    @foreach ($attachments->attachments as $attachment)
                        <div class="accordion-header d-flex justify-content-between align-items-center flex-wrap flex-sm-nowrap">
                            <a class="accordion-button collapsed" data-bs-toggle="collapse"
                                data-bs-target="#ecommerceBillingAddressHome" aria-expanded="false"
                                aria-controls="headingHome" role="button"
                                href="{{ route('authenticated.download.attachment', $attachment) }}">{{ basename($attachment['file_path']) }}</a>
                            <div class="d-flex gap-3 p-4 p-sm-0 pt-0 ms-1 ms-sm-0">
                                <a href="{{ route('authenticated.download.attachment', $attachment) }}" download>
                                    <i class="bx bx-download text-primary fs-4"></i>
                                </a>
                                <a href="#" class="preview-link"
                                    data-src="{{ route('authenticated.download.attachment', $attachment) }}">
                                    <i class="bx bx-show text-primary fs-4"></i>
                                </a>
                            </div>
                        </div>
                        <div class="p-3">
                            <img id="previewImage" src="{{ route('authenticated.download.attachment', $attachment) }}"
                                alt="Preview Image" style="max-width: 100%;">
                        </div>
                    @endforeach
                </div>

                </div>
            </div>
        </div>
        <!-- Activity Timeline -->
        <div class="col-xl-8 col-8 mb-4 order-3">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title m-0 me-2">Comments</h5>
                </div>
                <div class="card-body">
                    <ul class="timeline">
                        <li class="imeline-item-transparent">
                            <div class="">
                                <div class=" mb-4">
                                    <form id="commentForm"
                                        action="{{ route('authenticated.admin.general.comments.store') }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        <input type="text" name="user_id" value="{{ Auth::user()->id }}" hidden>
                                        <input type="text" name="ticket_id" value="{{ $ticket->id }}" hidden>
                                        <div class="d-flex justify-content-between">
                                            <div class="col-md-10 mb-4">
                                                <label for="ticketStatus" class="form-label">Change Ticket Status</label>
                                                <select id="ticketStatus" name="ticketStatus"
                                                    class="select2 form-select form-select-lg" data-allow-clear="true">
                                                    <option value="">Select Ticket Status</option>
                                                    @foreach ($ticketstatus as $status)
                                                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md mb-2 d-flex justify-content-end align-items-center">
                                                <label class="switch switch-primary">
                                                    <input type="checkbox" name="is_private" class="switch-input" />
                                                    <span class="switch-toggle-slider">
                                                        <span class="switch-on"><i class="bx bx-check"></i></span>
                                                        <span class="switch-off"><i class="bx bx-x"></i></span>
                                                    </span>
                                                    <span class="switch-label">Private</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div>
                                            <label for="comment">Add Comment</label>
                                            <textarea type="text" class="form-control" id="comment" name="comment" rows="5"></textarea>
                                        </div>
                                        <div class="my-4">
                                            <label for="comment">Attache File</label>
                                            <input type="file" class="form-control" id="comment_file"
                                                name="comment_file[]"></input>
                                        </div>
                                        <div class="my-4">
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </li>
                        @foreach ($comments as $comment)
                            @if ($comment->user_id == Auth::id())
                                @if ($comment->isPrivate())
                                    <li class="timeline-item timeline-item-transparent d-flex justify-content-end">
                                        <div class="timeline-event">
                                            <div class="text-primary">{{ $comment->users->first_name }}
                                                {{ $comment->users->last_name }}</div>
                                            <div class="timeline-header mb-1">
                                                <h6 class="mb-0">{{ $comment->comment }}</h6>
                                                <small
                                                    class="text-muted">{{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</small>
                                            </div>
                                            <div>
                                                <small class="text-danger">Private Comment</small>
                                            </div>
                                        </div>
                                    </li>
                                @else
                                    <li class="timeline-item timeline-item-transparent d-flex justify-content-end">
                                        <div class="timeline-event">
                                            <div class="text-primary">{{ $comment->users->first_name }}
                                                {{ $comment->users->last_name }}</div>
                                            <div class="timeline-header mb-1">
                                                <h6 class="mb-0">{{ $comment->comment }}</h6>
                                                <small
                                                    class="text-muted">{{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</small>
                                            </div>
                                            @foreach ($comment->attachments as $attachment)
                                                <div class="accordion-header d-flex align-items-center flex-wrap flex-sm-nowrap"
                                                    id="headingHome">
                                                    <a class="accordion-button collapsed" data-bs-toggle="collapse"
                                                        data-bs-target="#ecommerceBillingAddressHome"
                                                        aria-expanded="false" aria-controls="headingHome" role="button"
                                                        href="{{ route('authenticated.download.attachment', $attachment) }}">{{ basename($attachment['file_path']) }}</a>
                                                    <div class="d-flex gap-3 p-4 p-sm-0 pt-0 ms-1 ms-sm-0">
                                                      <a href="{{ route('authenticated.download.attachment', $attachment) }}" download>
                                                        <i class="bx bx-download text-primary fs-4"></i>
                                                    </a>
                                                    </div>

                                                </div>
                                            @endforeach
                                        </div>
                                    </li>
                                @endif
                            @else
                                <li class="timeline-item timeline-item-transparent d-flex justify-content-end">
                                    <div class="timeline-event">
                                        <div class="text-success">{{ $comment->users->first_name }}
                                            {{ $comment->users->last_name }}</div>
                                        <div class="timeline-header mb-1">
                                            <h6 class="mb-0">{{ $comment->comment }}</h6>
                                            <small
                                                class="text-muted">{{ \Carbon\Carbon::parse($comment->created_at)->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                    <!-- /Activity Timeline -->
                </div>
            </div>
        </div>
        <!--/ Activity Timeline -->
    </div>
    <!-- Modal -->
    {{-- @include('_partials/_modals/modal-edit-site', ['site' => $site])
@include('_partials/_modals/modal-upgrade-plan') --}}
    <!-- /Modal -->

@endsection

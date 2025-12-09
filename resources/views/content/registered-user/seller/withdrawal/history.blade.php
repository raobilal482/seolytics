@extends('layouts/layoutMaster')

@section('title', 'WithDrawal History List - Apps')

@section('vendor-style')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />

    <!-- Vendor Styles -->
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/toastr/toastr.css')}}" />
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/animate-css/animate.css')}}" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>

    <script src="{{asset('assets/vendor/libs/toastr/toastr.js')}}"></script>
@endsection

@section('page-script')
    <script src="{{ asset('assets/js/app-selller-order-withdrawal-list.js') }}"></script>
@endsection

@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Withdrawal History/</span> List
    </h4>



    <!-- Advanced Search -->
    <div class="card">

        <div class="card-datatable table-responsive">
            <table class="dt-advanced-search table border-top">
                <thead>
                    <tr>
                        <th></th>
                        <th>id</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                </thead>

            </table>
        </div>
    </div>




@endsection

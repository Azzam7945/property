@extends('admin.layouts.master')
@section('title', 'Subscriptions')
@push('styles')
    <link rel="stylesheet" href="{{ asset('build/assets/custom.datatable.css') }}">
    <style>
        .badge-warning {
            background-color: #ffc107;
            color: #fff;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-danger {
            background-color: #dc3545;
        }

        .badge-secondary {
            background-color: #6c757d;
        }
    </style>
@endpush
@section('content')
    <!-- MAIN-CONTENT -->
    <div class="main-content app-content">
        <div class="container-fluid">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <!-- Page Header -->
            <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                <h1 class="page-title fw-semibold fs-18 mb-0">Subscriptions</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Subscriptions</a></li>
                            <li class="breadcrumb-item active" aria-current="page">All Subscriptions</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- Start:: row-3 -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header d-flex " style="justify-content:space-between">
                            <div class="card-title">
                                All Subscriptions
                            </div>
                            <div class="add-category">
                               
                            </div>
                        </div>
                        <div class="card-body">
                         
                            <div class="table-responsive">
                                <table id="DataTable" class="table table-bordered  w-100 text-center">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Username</th>
                                            <th>Plan Name</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->user->name }}</td>
                                                <td>{{ $item->plan->name_en }}</td>
                                                <td>
                                                    <span
                                                        class="badge @if ($item->status_id == 1) badge-warning @elseif($item->status_id == 2) badge-success @elseif($item->status_id == 3) badge-danger @else badge-secondary @endif">
                                                        @if ($item->status_id == 1)
                                                            Pending
                                                        @elseif($item->status_id == 2)
                                                            Accepted
                                                        @elseif($item->status_id == 3)
                                                            Rejected
                                                        @else
                                                            Unknown
                                                        @endif
                                                    </span>
                                                </td>
                                                
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End:: row-3 -->
        </div>
    </div>

    <!-- END MAIN-CONTENT -->
@endsection
@push('scripts')
    <script src="//cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="//cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#DataTable').dataTable({
                responsive: true,
                dom: '<"dataTables_filter_wrapper"f> <"dataTables_length"l>rtip'
            });
        });
    </script>
@endpush

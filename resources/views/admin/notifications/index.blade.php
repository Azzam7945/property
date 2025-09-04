@extends('admin.layouts.master')
@section('title','Notifcations')

@push('styles')

<link rel="stylesheet" href="{{ asset('build/assets/custom.datatable.css') }}">



@endpush
@section('content')
<!-- MAIN-CONTENT -->
@if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


<div class="main-content app-content">


    <div class="container-fluid">

        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <h1 class="page-title fw-semibold fs-18 mb-0">Notifcations</h1>
            <div class="ms-md-1 ms-0">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Notifcations</a></li>
                        <li class="breadcrumb-item active" aria-current="page">All Notifcations</li>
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
                            All Notifcations
                        </div>
                        <div class="add-banner">
                            <a class="badge rounded-pill bg-primary p-2 px-4 border-0 fs-6 fw-normal" href="{{ route('notification.create') }}">Add a New Notifcation</a> </div>


                    </div>

                    <div class="card-body">
                        <div class="table-responsive">


                            <table id="DataTable" class="table table-bordered  w-100 text-center">

                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title En</th>
                                        <th>Title Ar</th>
                                        <th>Description En</th>
                                        <th>Description Ar</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($data as $item )
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->title_en }}</td>
                                        <td>{{ $item->title_ar }}</td>
                                        <td>{{ $item->description_en }}</td>
                                        <td>{{ $item->description_ar }}</td>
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
            dom: '<"dataTables_filter_wrapper"f> <"dataTables_length"l>rtip',
        });
    });
</script>
@endpush


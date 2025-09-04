@extends('admin.layouts.master')

@section('title','Customers')

@push('styles')
<link rel="stylesheet" href="{{ asset('build/assets/custom.datatable.css') }}">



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
            <h1 class="page-title fw-semibold fs-18 mb-0">Customers</h1>
            <div class="ms-md-1 ms-0">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Customers</a></li>
                        <li class="breadcrumb-item active" aria-current="page">All Customers</li>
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
                            All Customers
                        </div>
                        <div class="add-employee">

                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="DataTable" class="table table-bordered  w-100 text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Phone Number</th>
                                        <th>Created At</th>
                                        <th>Account Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item )
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <div class="form-check form-switch d-flex justify-content-center">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    id="flexSwitchCheckChecked"
                                                    data-route="{{ route('customer.updateActivation') }}"
                                                    data-item-id="{{ $item->id }}" {{ $item->is_active ?
                                                'checked' : '' }}>
                                                <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                                            </div>
                                        </td>

                                        <td class="d-flex justify-content-center">

                                            <a href="{{ route('property.user',$item->id) }}"
                                                class="btn btn-icon btn-sm btn-info-transparent rounded-pill me-2 show-user">
                                             
                                                <i class="las la-home"></i>
                                            </a>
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
<div class="modal fade" id="exampleModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel1">Show User</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <div class="table-responsive">
                    <table class="table table-bordered text-center">
                        <thead>
                            <th>Name</th>
                            <th>Email</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="name"></td>
                                <td class="email"></td>
                            </tr>
                        </tbody>

                    </table>
                </div>
              
                <div class="table-responsive">
                    <table class="table table-bordered text-center">

                        <thead>
                            <th>Birthday</th>
                            <th>City</th>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="birthday"></td>
                                <td class="city"></td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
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
            responsive: true
            , dom: '<"dataTables_filter_wrapper"f> <"dataTables_length"l>rtip'
        , });
    });

</script>

<script>
    $(document).ready(function() {
        $('.show-user').on('click', function() {
            var button = $(this);
            var id = button.data('id');
            var name = button.data('name');
            var email = button.data('email');
            var phone = button.data('phone');
            var whatsapp = button.data('whatsapp');
            var birthday = button.data('gender');
            var city = button.data('city');

            var modal = $('#exampleModal2');
            modal.find('.name').text(name);
            modal.find('.email').text(email); 
            modal.find('.phone').text(phone);
            modal.find('.whatsapp').text(whatsapp);
            modal.find('.birthday').text(birthday);
            modal.find('.city').text(city);
        });
    });

</script>



<script>
    $(document).ready(function() {
        $('.form-check-input').on('change', function() {
            var itemId = $(this).data('item-id');
            var checked = $(this).is(':checked');
            var route = $(this).data('route');

            $.ajax({
                url: route
                , type: 'POST'
                , data: {
                    id: itemId
                    , _token: "{{ csrf_token() }}"
                }
                , success: function(response) {
                    console.log(response);
                }
                , error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });

    });

</script>




@endpush
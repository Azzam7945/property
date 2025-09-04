@extends('admin.layouts.master')
@section('title', 'Properties')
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
                <h1 class="page-title fw-semibold fs-18 mb-0">Properties</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Properties</a></li>
                            <li class="breadcrumb-item active" aria-current="page">All Properties</li>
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
                                All Properties
                            </div>
                            <div class="add-category">
                                <button class="btn btn-outline-primary mb-3" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
                                    <i class="las la-filter"></i> Filters
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                          
                            <div class="collapse mb-3" id="filterCollapse">
                                <div class="card card-body">
                                    <form action="{{ route('property.index') }}" method="GET">
                                        <div class="row">
                                            <!-- City Filter -->
                                            <div class="col-md-3">
                                                <label for="city" class="form-label">City</label>
                                                <select name="city" id="city" class="form-select">
                                                    <option value="">All Cities</option>
                                                    @foreach ($cities as $city)
                                                        <option value="{{ $city->id }}">{{ $city->title_en }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- Category Filter -->
                                            <div class="col-md-3">
                                                <label for="category" class="form-label">Category</label>
                                                <select name="category" id="category" class="form-select">
                                                    <option value="">All Categories</option>
                                                    @foreach ($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->title_en }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <!-- Price Range Filter -->
                                            <div class="col-md-3">
                                                <label for="min_price" class="form-label">Min Price</label>
                                                <input type="number" name="min_price" id="min_price" class="form-control"
                                                    placeholder="Min Price">
                                            </div>
                                            <div class="col-md-3">
                                                <label for="max_price" class="form-label">Max Price</label>
                                                <input type="number" name="max_price" id="max_price" class="form-control"
                                                    placeholder="Max Price">
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <!-- Bedrooms Filter -->
                                            <div class="col-md-3">
                                                <label for="bedrooms" class="form-label">Bedrooms</label>
                                                <input type="number" name="bedrooms" id="bedrooms" class="form-control"
                                                    placeholder="Number of Bedrooms">
                                            </div>
                                            <!-- Bathrooms Filter -->
                                            <div class="col-md-3">
                                                <label for="bathrooms" class="form-label">Bathrooms</label>
                                                <input type="number" name="bathrooms" id="bathrooms" class="form-control"
                                                    placeholder="Number of Bathrooms">
                                            </div>
                                            <!-- Size Filter -->
                                            <div class="col-md-3">
                                                <label for="size" class="form-label">Size</label>
                                                <input type="number" name="size" id="size" class="form-control"
                                                    placeholder="Size">
                                            </div>
                                            <!-- Status Filter -->
                                            <div class="col-md-3">
                                                <label for="status" class="form-label">Status</label>
                                                <select name="status" id="status" class="form-select">
                                                    <option value="">All Statuses</option>
                                                    <option value="1">Pending</option>
                                                    <option value="2">Accepted</option>
                                                    <option value="3">Rejected</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <!-- Type Filter -->
                                            <div class="col-md-3">
                                                <label for="type" class="form-label">Rental Type</label>
                                                <select name="type" id="type" class="form-select">
                                                    <option value="">All Types</option>
                                                    <option value="1">Rent</option>
                                                    <option value="2">Sale</option>
                                                </select>
                                            </div>
                                            <!-- Filter Button -->
                                            <div class="col-md-3 align-self-end">
                                                <button type="submit" class="btn btn-primary">Apply Filters</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="DataTable" class="table table-bordered  w-100 text-center">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Username</th>
                                            <th>City</th>
                                            <th>Category</th>
                                            <th>Rental Type</th>
                                            <th>Price</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td><a href="{{route('property.user',$item->user->id)}}">{{ $item->user->name }}</a></td>
                                                <td>{{ $item->city->title_en }}</td>
                                                <td>{{ $item->category->title_en }}</td>
                                                <td>{{ $item['type']['title_en'] }}</td>
                                                <td>{{ $item->price }} S.P</td>
                                                <td>
                                                    <span
                                                        class="badge @if ($item->status_id == 1) badge-warning @elseif($item->status_id == 2) badge-success @elseif($item->status_id == 3) badge-danger @else badge-secondary @endif">
                                                        @if ($item->status_id == 1)
                                                            Pending
                                                        @elseif($item->status_id == 2)
                                                            Accepted
                                                        @elseif($item->status_id == 3)
                                                            Rejected
                                                        @elseif($item->status_id == 4)
                                                            Paused
                                                        @endif
                                                    </span>
                                                </td>

                                                <td class="d-flex justify-content-center">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="flexSwitchCheckChecked"
                                                            data-route="{{ route('property.updateActivation') }}"
                                                            data-item-id="{{ $item->id }}"
                                                            {{ $item->status_id != 4 ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="flexSwitchCheckChecked"></label>
                                                    </div>
                                                    <a href="{{ route('property.show', $item->id) }}" title="Show"
                                                        class="btn btn-icon btn-sm btn-primary-transparent rounded-pill me-3">
                                                        <i class="las la-eye"></i>
                                                    </a>
                                                    <a type="button" title="Accept"
                                                        class="btn btn-icon btn-sm btn-success-transparent rounded-pill me-3 accept {{ $item->status_id != 1 ? 'd-none' : '' }}"
                                                        data-property_id="{{ $item->id }}">
                                                        <i class="las la-check"></i>
                                                    </a>
                                                    <a type="button" title="Cancel"
                                                        class="btn btn-icon btn-sm btn-danger-transparent rounded-pill reject {{ $item->status_id != 1 ? 'd-none' : '' }}"
                                                        data-property_id="{{ $item->id }}">
                                                        <i class="las la-times"></i>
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

            $('.accept').on('click', function(e) {
                e.preventDefault();
                var propertyId = $(this).data('property_id');
                updateStatus(2, propertyId); // Status 2 for Accepted
            });

            $('.reject').on('click', function(e) {
                e.preventDefault();
                var propertyId = $(this).data('property_id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Please provide a reason for rejection:",
                    icon: 'warning',
                    input: 'text',
                    inputPlaceholder: 'Enter rejection reason here...',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, reject it!',
                    preConfirm: (reason) => {
                        if (!reason) {
                            Swal.showValidationMessage('Reason is required for rejection');
                        }
                        return reason;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        var reason = result.value;
                        updateStatus(3, propertyId, reason); // Status 3 for Rejected
                    }
                });
            });

            function updateStatus(statusId, propertyId, reason = '') {
                let confirmationText = statusId === 2 ? "You won't be able to revert this!" : `Reason: ${reason}`;
                let confirmButtonText = statusId === 2 ? 'Yes, accept it!' : 'Yes, reject it!';
                Swal.fire({
                    title: 'Are you sure?',
                    text: confirmationText,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: confirmButtonText
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('property.updateStatus') }}",
                            type: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                status_id: statusId,
                                property_id: propertyId,
                                reason: reason
                            },
                            success: function(response) {
                                Swal.fire(
                                    'Updated!',
                                    'The status has been updated.',
                                    'success'
                                ).then(() => {
                                    location.reload();
                                });
                                console.log('Status updated:', response);
                            },
                            error: function(xhr, status, error) {
                                Swal.fire(
                                    'Error!',
                                    'There was an error updating the status. Please try again.',
                                    'error'
                                );
                                console.error('Error updating status:', error);
                            }
                        });
                    }
                });
            }
        });
    </script>
      <script>
        $(document).ready(function() {
            $('.form-check-input').on('change', function() {
                var itemId = $(this).data('item-id');
                var checked = $(this).is(':checked');
                var route = $(this).data('route');
                $.ajax({
                    url: route,
                    type: 'POST',
                    data: {
                        id: itemId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        location.reload()
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endpush

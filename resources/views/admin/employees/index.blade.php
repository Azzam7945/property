@extends('admin.layouts.master')

@section('title','Employees')

@push('styles')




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
            <h1 class="page-title fw-semibold fs-18 mb-0">Employees</h1>
            <div class="ms-md-1 ms-0">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Employees</a></li>
                        <li class="breadcrumb-item active" aria-current="page">All Employees</li>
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
                            All Employees
                        </div>
                        <div class="add-employee">
                            <a class="badge rounded-pill bg-primary p-2 px-4 border-0 fs-6 fw-normal"
                                data-bs-toggle="modal" data-bs-target="#exampleModal" role="button">Add a New
                                Employee</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="DataTable" class="table table-bordered  w-100 text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($data as $item )
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td class="d-flex justify-content-center">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" role="switch"
                                                    id="flexSwitchCheckChecked"
                                                    data-route="{{ route('employee.updateActivation') }}"
                                                    data-item-id="{{ $item->id }}" {{ $item->is_active ?
                                                'checked' : '' }}>
                                                <label class="form-check-label" for="flexSwitchCheckChecked"></label>
                                            </div>


                                            <form id="delete-form-{{ $item->id }}"
                                                action="{{ route('employee.destroy',$item->id) }}" method="POST"
                                                style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" title="Delete"
                                                    class="btn btn-icon btn-sm btn-danger-transparent rounded-pill"
                                                    onclick="event.preventDefault(); showDeleteConfirmation('Are you sure you want to delete?', '{{ $item->id }}');">
                                                    <i class="ri-delete-bin-line"></i>
                                                </button>
                                            </form>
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
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel1">Add a New Employee</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="store-employee" action="{{ route('employee.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" name="role" id="role" value="admin">

                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Name:</label>
                            <input type="text" class="form-control rounded-pill" id="name"
                                placeholder="Enter Name......" name="name">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12">
                            <label for="input-rounded-pill" class="form-label">Email:</label>
                            <input type="email" class="form-control" name="email" id="email"
                                placeholder="Enter Email......"></input>

                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12">
                            <label for="input-rounded-pill" class="form-label">Phone:</label>
                            <input type="email" class="form-control" name="phone" id="phone"
                                placeholder="Enter Phone......"></input>

                        </div>
                    </div>
                    <div class="row form-group mt-3">
                        <div class="col-12">
                            <label for="input-rounded-pill" class="form-label">Password:</label>
                            <input type="password" class="form-control" name="password" id="password"
                                placeholder="Enter password......"></input>

                        </div>
                    </div>
                    <div class="row form-group mt-3">
                        <div class="col-12">
                            <label for="input-rounded-pill" class="form-label">Confirm Password:</label>
                            <input type="password" class="form-control" name="password_confirmation" id="confirm_password"
                                placeholder="Enter confirm password......"></input>

                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success">Save changes</button>
                </div>


            </form>
        </div>
    </div>
</div>


<!-- END MAIN-CONTENT -->
@endsection
@push('scripts')

{!! JsValidator::formRequest('\App\Http\Requests\Admin\EmployeeRequest')->selector('#store-employee') !!}
<script>
    $(document).ready(function() {
        $('.edit-employee').on('click', function() {

            var button = $(this)
            var id = button.data('id')
            var name = button.data('name')
            var email = button.data('email')
            var modal = $('#exampleModal2')
            modal.find('.modal-body #id').val(id);
            modal.find('.modal-body #name').val(name);
            modal.find('.modal-body #email').val(email);
        })


    });

</script>


<script>
    $(document).ready(function(){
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

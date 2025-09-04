@extends('admin.layouts.master')
@section('title','Plans')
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
            <h1 class="page-title fw-semibold fs-18 mb-0">Plans</h1>
            <div class="ms-md-1 ms-0">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="javascript:void(0);">Plans</a></li>
                        <li class="breadcrumb-item active" aria-current="page">All Plans</li>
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
                            All Plans
                        </div>
                        <div class="add-plan">
                            <a class="badge rounded-pill bg-primary p-2 px-4 border-0 fs-6 fw-normal"
                                data-bs-toggle="modal" data-bs-target="#exampleModal" role="button">Add a New
                                Plan</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="DataTable" class="table table-bordered  w-100 text-center">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Post Count</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $item )
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name_en }}</td>
                                        <td>{{ $item->price }}</td>
                                        <td>{{ $item->post_count }}</td>

                                    </td>
                                        <td class="d-flex justify-content-center">

                                            <button type="button" title="Edit"
                                            class="btn btn-icon btn-sm btn-info-transparent rounded-pill me-3 edit-plan" data-id="{{ $item->id }}" data-name_en="{{ $item->name_en }}" data-name_ar="{{ $item->name_ar }}" data-price="{{ $item->price }}" data-duration="{{ $item->duration }}" data-post_count="{{ $item->post_count }}" data-bs-toggle="modal" data-bs-target="#edit-modal" role="button">
                                            <i class="las la-edit"></i>
                                        </button>
                                            <form id="delete-form-{{ $item->id }}"
                                                action="{{ route('plan.destroy',$item->id) }}" method="POST"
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
                <h6 class="modal-title" id="exampleModalLabel1">Add a New Plan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="store-plan" action="{{ route('plan.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Name En:</label>
                            <input type="text" class="form-control rounded-pill" id="name_en"
                                placeholder="Enter Name In English......" name="name_en">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Name Ar:</label>
                            <input type="text" class="form-control rounded-pill" id="name_ar"
                                placeholder="Enter Name In Arabic......" name="name_ar">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Post Count:</label>
                            <input type="number" class="form-control rounded-pill" id="post_count"
                                placeholder="Enter Post Count......" name="post_count">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Price:</label>
                            <input type="number" class="form-control rounded-pill" id="price"
                                placeholder="Enter Price......" name="price">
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
<div class="modal fade" id="edit-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel1">Edit a plan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="update-plan" action="{{ route('plan.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="id" name="id" value="">
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Name En:</label>
                            <input type="text" class="form-control rounded-pill" id="name_en"
                                placeholder="Enter Name In English......" name="name_en">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Name Ar:</label>
                            <input type="text" class="form-control rounded-pill" id="name_ar"
                                placeholder="Enter Name In Arabic......" name="name_ar">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Post Count:</label>
                            <input type="number" class="form-control rounded-pill" id="post_count"
                                placeholder="Enter Post Count......" name="post_count">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Price:</label>
                            <input type="number" class="form-control rounded-pill" id="price"
                                placeholder="Enter Price......" name="price">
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
{!! JsValidator::formRequest('\App\Http\Requests\Admin\PlanRequest')->selector('#store-plan') !!}
{!! JsValidator::formRequest('\App\Http\Requests\Admin\PlanRequest')->selector('#update-plan') !!}
<script>
    $(document).ready(function() {
        $('.edit-plan').on('click', function() {

            var button = $(this)
            var id = button.data('id')
            var name_en = button.data('name_en')
            var name_ar = button.data('name_ar')
            var price = button.data('price')
            var post_count = button.data('post_count')
            var duration = button.data('duration')
            var modal = $('#edit-modal')
            modal.find('.modal-body #id').val(id);
            modal.find('.modal-body #name_en').val(name_en);
            modal.find('.modal-body #name_ar').val(name_ar);
            modal.find('.modal-body #price').val(price);
            modal.find('.modal-body #post_count').val(post_count);
            modal.find('.modal-body #duration').val(duration);
        })
    });
x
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

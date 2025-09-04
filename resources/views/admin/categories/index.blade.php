@extends('admin.layouts.master')
@section('title', 'Categories')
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
                <h1 class="page-title fw-semibold fs-18 mb-0">Categories</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Categories</a></li>
                            <li class="breadcrumb-item active" aria-current="page">All Categories</li>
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
                                All Categories
                            </div>
                            <div class="add-category">
                                <a class="badge rounded-pill bg-primary p-2 px-4 border-0 fs-6 fw-normal"
                                    data-bs-toggle="modal" data-bs-target="#exampleModal" role="button">Add a New
                                    Category</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="DataTable" class="table table-bordered  w-100 text-center">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Title En</th>
                                            <th>Title Ar</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td> <img src="{{ asset($item->image) }}" alt=""
                                                        style="width: 70px; height: 70px; border-radius: 25%;">
                                                </td>
                                                <td>{{ $item->title_en }}</td>
                                                <td>{{ $item->title_ar }}</td>

                                                <td class="d-flex justify-content-center">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="flexSwitchCheckChecked"
                                                            data-route="{{ route('category.updateActivation') }}"
                                                            data-item-id="{{ $item->id }}"
                                                            {{ $item->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label"
                                                            for="flexSwitchCheckChecked"></label>
                                                    </div>
                                                    <button type="button" title="Edit"
                                                        class="btn btn-icon btn-sm btn-info-transparent rounded-pill me-3 edit-category"
                                                        data-id="{{ $item->id }}" data-title_en="{{ $item->title_en }}"
                                                        data-title_ar="{{ $item->title_ar }}" data-bs-toggle="modal"
                                                        data-bs-target="#edit-modal" role="button">
                                                        <i class="las la-edit"></i>
                                                    </button>
                                                    <form id="delete-form-{{ $item->id }}"
                                                        action="{{ route('category.destroy', $item->id) }}" method="POST"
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
                    <h6 class="modal-title" id="exampleModalLabel1">Add a New category</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="store-category" action="{{ route('category.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Title En:</label>
                                <input type="text" class="form-control rounded-pill" id="title_en"
                                    placeholder="Enter Title In English......" name="title_en">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Title Ar:</label>
                                <input type="text" class="form-control rounded-pill" id="title_ar"
                                    placeholder="Enter Title In Arabic......" name="title_ar">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Image:</label>
                                <input type="file" class="form-control rounded-pill" id="image" name="image">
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
                    <h6 class="modal-title" id="exampleModalLabel1">Edit a category</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="update-category" action="{{ route('category.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id" value="">

                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Title En:</label>
                                <input type="text" class="form-control rounded-pill" id="title_en"
                                    placeholder="Enter Title In English......" name="title_en">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Title Ar:</label>
                                <input type="text" class="form-control rounded-pill" id="title_ar"
                                    placeholder="Enter Title In Arabic......" name="title_ar">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Image:</label>
                                <input type="file" class="form-control rounded-pill" id="image" name="image">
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
    {!! JsValidator::formRequest('\App\Http\Requests\Admin\CategoryRequest')->selector('#store-category') !!}
    {!! JsValidator::formRequest('\App\Http\Requests\Admin\TemplateRequest')->selector('#update-category') !!}
    <script>
        $(document).ready(function() {
            $('.edit-category').on('click', function() {

                var button = $(this)
                var id = button.data('id')
                var title_en = button.data('title_en')
                var title_ar = button.data('title_ar')
                var modal = $('#edit-modal')
                modal.find('.modal-body #id').val(id);
                modal.find('.modal-body #title_en').val(title_en);
                modal.find('.modal-body #title_ar').val(title_ar);
            })
        });
        x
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
                        console.log(response);
                    },
                    error: function(xhr) {
                        console.log(xhr.responseText);
                    }
                });
            });
        });
    </script>
@endpush

@extends('admin.layouts.master')
@section('title', 'Banners')
@push('styles')
<style>
    
    .badge-success {
        background-color: #28a745;
    }

    .badge-danger {
        background-color: #dc3545;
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
                <h1 class="page-title fw-semibold fs-18 mb-0">Banners</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Banners</a></li>
                            <li class="breadcrumb-item active" aria-current="page">All Banners</li>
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
                                All Banners
                            </div>
                            <div class="add-banner">
                                <a class="badge rounded-pill bg-primary p-2 px-4 border-0 fs-6 fw-normal"
                                    data-bs-toggle="modal" data-bs-target="#exampleModal" role="button">Add a New
                                    Banner</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="DataTable" class="table table-bordered  w-100 text-center">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>User</th>
                                            <th>Title En</th>
                                            <th>Title Ar</th>
                                            <th>Expire Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td> <img src="{{ asset($item->attachment) }}" alt=""
                                                        style="width: 70px; height: 70px; border-radius: 25%;">
                                                </td>
                                                <td>{{ $item->user->name }}</td>
                                                <td>{{ $item->title_en }}</td>
                                                <td>{{ $item->title_ar }}</td>
                                                <td>{{ $item->expire_date }}</td>
                                                <td>
                                                    <span
                                                    class="badge @if ($item->is_active == 1) badge-success @elseif($item->is_active == 0) badge-danger @endif">
                                                  @if($item->is_active == 1)
                                                        Accepted
                                                    @else
                                                        Rejected
                                                 
                                                    @endif
                                                </span>
                                                </td>
                                                <td class="d-flex justify-content-center">
                                                    <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                    id="flexSwitchCheckChecked"
                                                    data-route="{{ route('banner.accept') }}"
                            
                                                    data-item-id="{{ $item->id }}"
                                                    {{ $item->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label"
                                                    for="flexSwitchCheckChecked"></label>
                                            </div>
                                                
                                                    <button type="button" title="Edit"
                                                        class="btn btn-icon btn-sm btn-info-transparent rounded-pill me-3 edit-banner"
                                                        data-id="{{ $item->id }}" data-title_en="{{ $item->title_en }}"
                                                        data-title_ar="{{ $item->title_ar }}" data-description_en="{{ $item->description_en }}"
                                                        data-description_ar="{{ $item->description_ar }}" data-expire_date="{{ $item->expire_date }}" data-bs-toggle="modal"
                                                        data-bs-target="#edit-modal" role="button">
                                                        <i class="las la-edit"></i>
                                                    </button>
                                                    <form id="delete-form-{{ $item->id }}"
                                                        action="{{ route('banner.destroy', $item->id) }}" method="POST"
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
                    <h6 class="modal-title" id="exampleModalLabel1">Add a New banner</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="store-banner" action="{{ route('banner.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    <input type="hidden" name="is_active" value="1">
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
                                <label for="input-rounded-pill" class="form-label">Description En:</label>
                                <input type="text" class="form-control rounded-pill" id="description_en"
                                    placeholder="Enter Description In English......" name="description_en">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Description Ar:</label>
                                <input type="text" class="form-control rounded-pill" id="description_ar"
                                    placeholder="Enter description In Arabic......" name="description_ar">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Expire At:</label>
                                <input type="date" class="form-control rounded-pill" id="expire_date"
                                     name="expire_date">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Attachment:</label>
                                <input type="file" class="form-control rounded-pill" id="attachment" name="attachment">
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
                    <h6 class="modal-title" id="exampleModalLabel1">Edit a banner</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="update-banner" action="{{ route('banner.update') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')
               
                <div class="modal-body">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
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
                            <label for="input-rounded-pill" class="form-label">Description En:</label>
                            <input type="text" class="form-control rounded-pill" id="description_en"
                                placeholder="Enter Description In English......" name="description_en">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Description Ar:</label>
                            <input type="text" class="form-control rounded-pill" id="description_ar"
                                placeholder="Enter description In Arabic......" name="description_ar">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Expire At:</label>
                            <input type="date" class="form-control rounded-pill" id="expire_date"
                                 name="expire_date">
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-12 mb-3">
                            <label for="input-rounded-pill" class="form-label">Attachment:</label>
                            <input type="file" class="form-control rounded-pill" id="attachment" name="attachment">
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
    {!! JsValidator::formRequest('\App\Http\Requests\Admin\bannerRequest')->selector('#store-banner') !!}
    {!! JsValidator::formRequest('\App\Http\Requests\Admin\TemplateRequest')->selector('#update-banner') !!}
    <script>
        $(document).ready(function() {
            $('.edit-banner').on('click', function() {
                var button = $(this)
                var id = button.data('id')
                var title_en = button.data('title_en')
                var title_ar = button.data('title_ar')
                var description_en = button.data('description_en')
                var description_ar = button.data('description_ar')
                var expire_date = button.data('expire_date')
                var modal = $('#edit-modal')
                modal.find('.modal-body #id').val(id);
                modal.find('.modal-body #title_en').val(title_en);
                modal.find('.modal-body #title_ar').val(title_ar);
                modal.find('.modal-body #description_en').val(description_en);
                modal.find('.modal-body #description_ar').val(description_ar);
                modal.find('.modal-body #expire_date').val(expire_date);
            })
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

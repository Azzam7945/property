@extends('admin.layouts.master')
@section('title','Create Notification')
@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
<div class="main-content app-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
            <h1 class="page-title fw-semibold fs-18 mb-0">Create Notification</h1>
            <div class="ms-md-1 ms-0">
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Create Notification</li>
                    </ol>
                </nav>
            </div>
        </div>
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif
        <!-- Start:: row-3 -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card custom-card">
                    <div class="card-header d-flex " style="justify-content:space-between">
                        <div class="card-title">
                            Create Notification
                        </div>
                    </div>
                    <form id="Create Notification-form" action="{{route('notification.store')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body form-group">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="">Title En:</label>
                                    <input type="text" class="form-control" name="title_en" value="">
                                </div>
                                <div class="col-6">
                                    <label for="">Title Ar:</label>
                                    <input type="text" class="form-control" name="title_ar" value="">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label for="">Description En:</label>
                                    <input type="text" class="form-control" name="description_en" value="">
                                </div>
                                <div class="col-6">
                                    <label for="">Description Ar:</label>
                                    <input type="text" class="form-control" name="description_ar" value="">
                                </div>
                            </div>
                         
                            <div class="row mt-3">
                                <div class="form-group">
                                    <label>Select Target</label>
                                    <div class="custom-control custom-radio mb-2">
                                        <input type="radio" id="allOption" name="target" class="custom-control-input"
                                            value="all">
                                        <label class="custom-control-label" for="allOption">All</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="customOption" name="target" class="custom-control-input"
                                            value="custom">
                                        <label class="custom-control-label" for="customOption">Custom</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row" style="display: none;" id="users-row">
                                <div class="col-xl-12 mb-3">
                                    <label class="form-label">Users :</label>
                                    <select class="form-control js-example-basic-single" name="user_ids[]" multiple>
                                        <option value="" disabled>Select Users</option>
                                        @foreach ($users as $item)
                                        <option value="{{ $item->id }}" {{ old('user_id')==$item->id ? 'selected' :
                                            '' }}>
                                            {{ $item->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mb-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- End:: row-3 -->
    </div>
</div>
@endsection
@push('scripts')
{!! JsValidator::formRequest('\App\Http\Requests\Admin\NotificationRequest') !!}
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
$('.js-example-basic-single').select2({
 placeholder: "Select users",
closeOnSelect: false
});
$('.custom-control-input').on('change',function(e){
    e.preventDefault();
    var value = $(this).val();
    if(value == 'custom'){
        $('#users-row').show();
    }else{
        $('#users-row').hide();
    }
});
});
</script>
@endpush
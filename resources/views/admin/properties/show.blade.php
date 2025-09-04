@extends('admin.layouts.master')
@section('title', 'Property Details')
@push('styles')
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

        .features-list {
            column-count: 2;
            column-gap: 20px;
            padding: 0;
            list-style: none;
        }

        .features-list li {
            line-height: 1.5;
        }

        .card.custom-card .card-img {
            height: 200px;
            object-fit: cover;
        }

        .custom-shadow {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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
                <h1 class="page-title fw-semibold fs-18 mb-0">Property Details</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Property Details</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Property Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- Start:: row-3 -->
            <div class="row">
                <div class="col-xl-8">
                    <div class="card custom-card">
                        <div class="card-header d-flex " style="justify-content:space-between">
                            <div class="card-title">
                                Property Details
                            </div>
                            <div class="add-category">

                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-3">
                                    <strong>Username :</strong>
                                    <span>{{ $data->user->name }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>City :</strong>
                                    <span>{{ $data->city->title_en }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Area :</strong>
                                    <span>{{ $data->area->title_en }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Category :</strong>
                                    <span>{{ $data->category->title_en }}</span>
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <strong>Address :</strong>
                                    <span>{{ $data->address }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Size :</strong>
                                    <span>{{ $data->size }} m<sup>2</sup></span>
                                </div>
                                <div class="col-3">
                                    <strong>Type :</strong>
                                    <span>{{ $data['type']['title_en'] }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Views Count :</strong>
                                    <span>{{ $data->views_count }}</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-3">
                                    <strong>Num Bedrooms</strong>
                                    <span>{{ $data->num_bedrooms }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Num Bathrooms</strong>
                                    <span>{{ $data->num_bathrooms }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Price</strong>
                                    <span>{{ $data->price }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Status :</strong>
                                    <span
                                        class="badge @if ($data->status_id == 1) badge-warning @elseif($data->status_id == 2) badge-success @elseif($data->status_id == 3) badge-danger @else badge-secondary @endif">
                                        @if ($data->status_id == 1)
                                            Pending
                                        @elseif($data->status_id == 2)
                                            Accepted
                                        @elseif($data->status_id == 3)
                                            Rejected
                                        @else
                                            Unknown
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-9">
                                    <strong>Description :</strong>
                                    <span>{{ $data->description ?? '' }}</span>
                                </div>
                                <div class="col-3">
                                    <strong>Created At :</strong>
                                    <span>{{ Carbon\Carbon::parse($data->created_at)->toDateString() }}</span>
                                </div>
                            </div>
                            @if (isset($data->cause_reject))
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <strong>Cancel Reason :</strong>
                                        <span class="text-danger">{{ $data->cause_reject ?? '' }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <div class="card custom-card">
                        <div class="card-header d-flex " style="justify-content:space-between">
                            <div class="card-title">
                                Property Feautres
                            </div>
                            <div class="add-category">

                            </div>
                        </div>
                        <div class="card-body" style="height:200px; overflow-y:auto;">
                            <div class="row">
                                <div class="col-12">
                                    <ul class="features-list">
                                        @foreach ($data->features as $feature)
                                            <li class="mb-3">{{ $loop->iteration }} - {{ $feature->title_en }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-12">
                        <div class="card custom-card">
                            <div class="card-header d-flex justify-content-between">
                                <div class="card-title">
                                    Property Media
                                </div>

                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @foreach ($data->media as $media)
                                        <div class="col-md-3 col-sm-6">
                                            <div class="card custom-shadow" style="width: 100%; height: 200px;cursor: pointer;">
                                                @if (in_array(strtolower(pathinfo($media->file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'svg', 'webp']))
                                                    <img src="{{ asset($media->file) }}" class="card-img media-clickable"
                                                        alt="Media Image" data-media-type="image"
                                                        data-media-src="{{ asset($media->file) }}"
                                                        style="height: 200px; object-fit: cover;cursor: pointer;">
                                                @elseif (in_array(strtolower(pathinfo($media->file, PATHINFO_EXTENSION)), ['mp4', 'webm', 'avi', 'm4a']))
                                                    <video class="card-img media-clickable" controls data-media-type="video"
                                                        data-media-src="{{ asset($media->file) }}"
                                                        style="height: 200px; object-fit: cover;">
                                                        <source src="{{ asset($media->file) }}"
                                                            type="video/{{ pathinfo($media->file, PATHINFO_EXTENSION) }}">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- End:: row-3 -->
            </div>
        </div>
        <!-- END MAIN-CONTENT -->
        <!-- Modal -->
        <div class="modal fade" id="mediaModal" tabindex="-1" aria-labelledby="mediaModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="mediaModalLabel">Media Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="mediaContent" style="width: 100%; height: 46rem;"></div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('.media-clickable').on('click', function() {
                    var mediaType = $(this).data('media-type');
                    var mediaSrc = $(this).data('media-src');
                    var mediaContent = '';

                    if (mediaType === 'image') {
                        mediaContent = '<img src="' + mediaSrc + '" class="img-fluid w-100 h-100" alt="Media Image">';
                    } else if (mediaType === 'video') {
                        mediaContent = '<video class="w-100 h-100" controls><source src="' + mediaSrc +
                            '" type="video/mp4">Your browser does not support the video tag.</video>';
                    }

                    $('#mediaContent').html(mediaContent);
                    $('#mediaModal').modal('show');
                });
            });
        </script>
    @endpush

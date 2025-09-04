@extends('admin.layouts.master')
@section('title', 'Wallets')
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
                <h1 class="page-title fw-semibold fs-18 mb-0">Wallets</h1>
                <div class="ms-md-1 ms-0">
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Wallets</a></li>
                            <li class="breadcrumb-item active" aria-current="page">All Wallets</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!-- Start:: row-3 -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card custom-card">
                        <div class="card-header d-flex" style="justify-content:space-between">
                            <div class="card-title">
                                All Wallets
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
                                            <th>User</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $item->user->name }}</td>
                                                <td>{{ $item->balance }}</td>
                                                <td>
                                                    <span
                                                    class="badge @if ($item->status == 'active') badge-success @elseif($item->status == 'closed')  badge-danger @endif">
                                                    {{  ucfirst($item->status) }}
                                                </span>
                                                </td>
                                              <td>
                                                <button type="button" title="charge"
                                                class="btn btn-icon btn-sm btn-info-transparent rounded-pill me-3 charge"
                                                data-id="{{ $item->id }}"  
                                               data-bs-toggle="modal"
                                                data-bs-target="#charge-modal" role="button">
                                                <i class="las la-plus"></i>
                                            </button>
                                            <a href="{{ route('wallet.transactions',$item->id) }}" class="btn btn-icon btn-sm btn-success-transparent rounded-pill me-3 charge">
                                                <i class="las la-wallet"></i>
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
    <div class="modal fade" id="charge-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="exampleModalLabel1">Add a Charge</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="store-banner" action="{{ route('wallet.charge') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id" value="">
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Amount :</label>
                                <input type="number" class="form-control rounded-pill" id="amount"
                                    placeholder="Enter Amount......" name="amount">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Transaction Date :</label>
                                <input type="date" class="form-control rounded-pill" id="transaction_date"
                                    placeholder="Enter Transaction Date......" name="transaction_date">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-12 mb-3">
                                <label for="input-rounded-pill" class="form-label">Description :</label>
                                <input type="text" class="form-control rounded-pill" id="description"
                                    placeholder="Enter Description......" name="description">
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
<script>
    $(document).ready(function() {
        $('.charge').on('click', function() {
            var button = $(this)
            var id = button.data('id')
          
            var modal = $('#charge-modal')
            modal.find('.modal-body #id').val(id);
     
        })
    });
    
</script>
@endpush

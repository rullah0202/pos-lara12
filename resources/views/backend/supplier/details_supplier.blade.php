@extends('admin_dashboard')
@section('admin')

<div class="content">
    <div class="container-fluid">

        <!-- Start Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('all.supplier') }}">All Supplier</a></li>
                            <li class="breadcrumb-item active">Supplier Details</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Supplier Details</h4>
                </div>
            </div>
        </div>     
        <!-- End Page Title -->

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                                    
                        <div class="tab-pane active" id="supplier-details">
                            
                            <!-- Header Info Block with Back Button -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="text-uppercase m-0">
                                    <i class="mdi mdi-account-card-details-outline me-1"></i> Full Profile of {{ $supplier->name }}
                                </h5>
                                <a href="{{ route('all.supplier') }}" class="btn btn-secondary btn-sm rounded-pill waves-effect waves-light">
                                    <i class="mdi mdi-arrow-left me-1"></i> Back to List
                                </a>
                            </div>

                            <div class="row">
                                <!-- Supplier Image View -->
                                <div class="col-md-12 mb-4 text-center text-md-start">
                                    <label class="form-label d-block text-muted">Supplier Image</label>
                                    <img id="showImage" src="{{ (!empty($supplier->image) && file_exists(public_path($supplier->image))) ? asset($supplier->image) : asset('upload/no_image.jpg') }}" 
                                         class="rounded-circle avatar-xl img-thumbnail" 
                                         style="width: 120px; height: 120px; object-fit: cover;"
                                         alt="{{ $supplier->name }}">
                                </div>

                                <!-- Supplier Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Supplier Name</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->name }}</h5>
                                </div>

                                <!-- Supplier Email -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Supplier Email</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->email }}</h5>
                                </div>

                                <!-- Supplier Phone -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Supplier Phone</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->phone ?? 'N/A' }}</h5>
                                </div>

                                <!-- Supplier Address -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Supplier Address</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->address ?? 'N/A' }}</h5>
                                </div>

                                <!-- Supplier Shop Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Supplier Shop Name</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->shopname ?? 'N/A' }}</h5>
                                </div>

                                <!-- Supplier Type -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Supplier Type</label>
                                    <div class="mt-1">
                                        <span class="badge {{ $supplier->type == 'Distributor' ? 'bg-soft-info text-info' : 'bg-soft-success text-success' }} px-2 py-1 fs-13">
                                            {{ $supplier->type }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Divider line for Financial Details -->
                                <div class="col-12">
                                    <hr class="my-3 text-muted">
                                    <h6 class="text-uppercase text-secondary mb-3"><i class="mdi mdi-bank me-1"></i> Bank Account Information</h6>
                                </div>

                                <!-- Account Holder -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Account Holder</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->account_holder ?? 'N/A' }}</h5>
                                </div>

                                <!-- Account Number -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Account Number</label>
                                    <h5 class="text-dark font-16 mt-0 text-monospace">{{ $supplier->account_number ?? 'N/A' }}</h5>
                                </div>

                                <!-- Bank Name -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Bank Name</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->bank_name ?? 'N/A' }}</h5>
                                </div>

                                <!-- Bank Branch -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Bank Branch</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->bank_branch ?? 'N/A' }}</h5>
                                </div>

                                <!-- Supplier City -->
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-muted mb-1">Supplier City</label>
                                    <h5 class="text-dark font-16 mt-0">{{ $supplier->city ?? 'N/A' }}</h5>
                                </div>
                            </div> <!-- end row -->

                        </div> <!-- end tab-pane -->
                                       
                    </div>
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div> <!-- end row-->

    </div> <!-- container -->
</div> <!-- content -->

@endsection

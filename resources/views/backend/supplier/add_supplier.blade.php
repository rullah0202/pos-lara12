@extends('admin_dashboard')
@section('admin')

<!-- jQuery CDNs (If not already included in layout) -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<!-- jQuery Validation Plugin for Client-side Validation -->
<script src="https://cloudflare.com"></script>

<div class="content">
    <div class="container-fluid">
        
        <!-- Start Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Add Supplier</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Add Supplier</h4>
                </div>
            </div>
        </div>
        <!-- End Page Title -->

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">
                        
                        <form id="myForm" method="POST" action="{{ route('supplier.store') }}" enctype="multipart/form-data">
                            @csrf
                            
                            <h5 class="mb-4 text-uppercase">
                                <i class="mdi mdi-account-circle me-1"></i> Supplier Information
                            </h5>

                            <div class="row">
                                <!-- Supplier Name -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="name" class="form-label">Supplier Name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Enter supplier name">
                                    @error('name')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Supplier Email -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="email" class="form-label">Supplier Email <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Enter supplier email">
                                    @error('email')
                                        <span class="text-danger small">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Supplier Phone -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="phone" class="form-label">Supplier Phone</label>
                                    <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone') }}" placeholder="Enter phone number">
                                </div>

                                <!-- Supplier Address -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="address" class="form-label">Supplier Address</label>
                                    <input type="text" name="address" id="address" class="form-control" value="{{ old('address') }}" placeholder="Enter address">
                                </div>

                                <!-- Supplier Shop Name -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="shopname" class="form-label">Supplier Shop Name</label>
                                    <input type="text" name="shopname" id="shopname" class="form-control" value="{{ old('shopname') }}" placeholder="Enter shop name">
                                </div>

                                <!-- Supplier Type -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="type" class="form-label">Supplier Type</label>
                                    <select name="type" id="type" class="form-select">
                                        <option selected disabled>Select Type</option>
                                        <option value="Distributor" {{ old('type') == 'Distributor' ? 'selected' : '' }}>Distributor</option>
                                        <option value="Whole Seller" {{ old('type') == 'Whole Seller' ? 'selected' : '' }}>Whole Seller</option>
                                    </select>
                                </div>

                                <!-- Account Holder -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="account_holder" class="form-label">Account Holder</label>
                                    <input type="text" name="account_holder" id="account_holder" class="form-control" value="{{ old('account_holder') }}" placeholder="Enter account holder name">
                                </div>

                                <!-- Account Number -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="account_number" class="form-label">Account Number</label>
                                    <input type="text" name="account_number" id="account_number" class="form-control" value="{{ old('account_number') }}" placeholder="Enter account number">
                                </div>

                                <!-- Bank Name -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="bank_name" class="form-label">Bank Name</label>
                                    <input type="text" name="bank_name" id="bank_name" class="form-control" value="{{ old('bank_name') }}" placeholder="Enter bank name">
                                </div>

                                <!-- Bank Branch -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="bank_branch" class="form-label">Bank Branch</label>
                                    <input type="text" name="bank_branch" id="bank_branch" class="form-control" value="{{ old('bank_branch') }}" placeholder="Enter bank branch">
                                </div>

                                <!-- Supplier City -->
                                <div class="col-md-6 form-group mb-3">
                                    <label for="city" class="form-label">Supplier City</label>
                                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city') }}" placeholder="Enter city">
                                </div>

                                <!-- Supplier Image Input -->
                                <div class="col-md-12 form-group mb-3">
                                    <label for="image" class="form-label">Supplier Image <span class="text-danger">*</span></label>
                                    <input type="file" name="image" id="image" class="form-control">
                                </div>

                                <!-- Image Preview Window -->
                                <div class="col-md-12 mb-3">
                                    <img id="showImage" src="{{ url('upload/no_image.jpg') }}" class="rounded-circle avatar-lg img-thumbnail" alt="supplier-image" style="width: 100px; height: 100px; object-fit: cover;">
                                </div>
                            </div>

                            <!-- Form Submission Button -->
                            <div class="text-end">
                                <button type="submit" class="btn btn-success waves-effect waves-light mt-2">
                                    <i class="mdi mdi-content-save text-white me-1"></i> Save Supplier
                                </button>
                            </div>
                        </form>

                    </div> 
                </div> 
            </div> 
        </div> 

    </div> 
</div> 

// Custom Scripts for Image Preview & Validation
<script type="text/javascript">
    $(document).ready(function() {
        // Real-time Image Preview
        $('#image').change(function(e) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#showImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files[0]);
        });

        // jQuery Client-side Validation
        $('#myForm').validate({
            rules: {
                name: { required: true },
                email: { required: true, email: true },
                image: { required: true }
            },
            messages: {
                name: { required: 'Please enter the supplier name.' },
                email: { 
                    required: 'Please enter an email address.',
                    email: 'Please enter a valid email address.'
                },
                image: { required: 'Please upload a supplier image.' }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass) {
                $(element).removeClass('is-invalid');
            }
        }); // এখানে ভ্যালিডেশন ক্লোজ হয়েছে
    }); // এখানে ডকুমেণ্ট রেডি ক্লোজ হয়েছে
</script>

@endsection

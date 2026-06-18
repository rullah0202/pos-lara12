@extends('admin_dashboard')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>

<div class="content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript:void(0);">Add Customer</a></li>
                        </ol>
                    </div>
                    <h4 class="page-title">Add Customer</h4>
                </div>
            </div>
        </div>     
        <div class="row">
            <div class="col-lg-8 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        
                        <div class="tab-pane" id="settings">
                            <form id="myForm" method="post" action="{{ route('customer.store') }}" enctype="multipart/form-data">
                                @csrf

                                <h5 class="mb-4 text-uppercase">
                                    <i class="mdi mdi-account-circle me-1"></i> Add Customer
                                </h5>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="name" class="form-label">Customer Name</label>
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{old('name')}}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="email" class="form-label">Customer Email</label>
                                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{old('email')}}">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="phone" class="form-label">Customer Phone</label>
                                            <input type="text" name="phone" id="phone" class="form-control" value="{{old('phone')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="address" class="form-label">Customer Address</label>
                                            <input type="text" name="address" id="address" class="form-control" value="{{old('address')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="shopname" class="form-label">Customer Shop Name</label>
                                            <input type="text" name="shopname" id="shopname" class="form-control" value="{{old('shopname')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="account_holder" class="form-label">Account Holder</label>
                                            <input type="text" name="account_holder" id="account_holder" class="form-control" value="{{old('account_holder')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="account_number" class="form-label">Account Number</label>
                                            <input type="text" name="account_number" id="account_number" class="form-control"value="{{old('account_number')}}" >
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="bank_name" class="form-label">Bank Name</label>
                                            <input type="text" name="bank_name" id="bank_name" class="form-control" value="{{old('bank_name')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="bank_branch" class="form-label">Bank Branch</label>
                                            <input type="text" name="bank_branch" id="bank_branch" class="form-control" value="{{old('bank_branch')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3 form-group">
                                            <label for="city" class="form-label">Customer City</label>
                                            <input type="text" name="city" id="city" class="form-control" value="{{old('city')}}">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3 form-group">
                                            <label for="image" class="form-label">Customer Image</label>
                                            <input type="file" name="image" id="image" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <img id="showImage" src="{{ url('upload/no_image.jpg') }}" class="rounded-circle avatar-lg img-thumbnail" alt="profile-image">
                                        </div>
                                    </div>
                                </div> <div class="text-end">
                                    <button type="submit" class="btn btn-success waves-effect waves-light mt-2">
                                        <i class="mdi mdi-content-save"></i> Save
                                    </button>
                                </div>
                            </form>
                        </div> </div> </div> </div> </div> </div> </div> <script type="text/javascript">
    $(document).ready(function(){
        // Image Live Preview
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });

        // Form Validation
        $('#myForm').validate({
            rules: {
                name: {
                    required: true,
                }, 
                email: {
                    required: true,
                    email: true
                }, 
                image: {
                    required: true,
                }, 
            },
            messages: {
                name: {
                    required: 'Please Enter Customer Name',
                }, 
                email: {
                    required: 'Please Enter Email',
                    email: 'Please Enter a Valid Email Address'
                },
                image: {
                    required: 'Please Insert an Image',
                },
            },
            errorElement: 'span', 
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
</script>

@endsection
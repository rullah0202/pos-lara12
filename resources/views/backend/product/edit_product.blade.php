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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Products</a></li>
                            <li class="breadcrumb-item active">Edit Product</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Product</h4>
                </div>
            </div>
        </div>     
        <div class="row">
            <div class="col-xl-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        
                        <form id="myForm" method="post" action="{{ route('product.update') }}" enctype="multipart/form-data" novalidate>
                            @csrf

                            <input type="hidden" name="id" value="{{ $product->id }}">

                            <h5 class="mb-4 text-uppercase text-primary">
                                <i class="mdi mdi-package-variant-closed me-1"></i> Update Product Information
                            </h5>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="product_name" class="form-label">Product Name</label>
                                        <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" value="{{ old('product_name', $product->product_name) }}">
                                        @error('product_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="category_id" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                                        <select name="category_id" id="category_id" class="form-select">
                                            <option selected disabled value="">Select Category</option>
                                            @foreach($category as $cat)
                                                <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                                    {{ $cat->category_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="supplier_id" class="form-label fw-semibold">Supplier <span class="text-danger">*</span></label>
                                        <select name="supplier_id" id="supplier_id" class="form-select">
                                            <option selected disabled value="">Select Supplier</option>
                                            @foreach($supplier as $sup)
                                                <option value="{{ $sup->id }}" {{ $sup->id == $product->supplier_id ? 'selected' : '' }}>
                                                    {{ $sup->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="product_code" class="form-label">Product Code</label>
                                        <input type="text" name="product_code" class="form-control @error('product_code') is-invalid @enderror" value="{{ old('product_code', $product->product_code) }}">
                                        @error('product_code')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="product_garage" class="form-label fw-semibold">Product Garage <span class="text-danger">*</span></label>
                                        <input type="text" name="product_garage" id="product_garage" class="form-control" value="{{ $product->product_garage }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="product_store" class="form-label fw-semibold">Product Store <span class="text-danger">*</span></label>
                                        <input type="text" name="product_store" id="product_store" class="form-control" value="{{ $product->product_store }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="buying_date" class="form-label fw-semibold">Buying Date <span class="text-danger">*</span></label>
                                        <input type="date" name="buying_date" id="buying_date" class="form-control" value="{{ $product->buying_date }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="expire_date" class="form-label fw-semibold">Expire Date</label>
                                        <input type="date" name="expire_date" id="expire_date" class="form-control" value="{{ $product->expire_date }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="buying_price" class="form-label fw-semibold">Buying Price <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" name="buying_price" id="buying_price" class="form-control" value="{{ $product->buying_price }}">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="selling_price" class="form-label fw-semibold">Selling Price <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" name="selling_price" id="selling_price" class="form-control" value="{{ $product->selling_price }}">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="image" class="form-label fw-semibold">Product Image</label>
                                        <input type="file" name="product_image" id="image" class="form-control">
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <div class="p-2 border rounded d-inline-block bg-light">
                                            <img id="showImage" src="{{ (!empty($product->product_image)) ? asset($product->product_image) : url('upload/no_image.jpg') }}" class="avatar-xl img-thumbnail" alt="product-image" style="width: 120px; height: 120px; object-fit: cover;">
                                        </div>
                                    </div>
                                </div>
                            </div> <div class="text-end border-top pt-3 mt-3">
                                <a href="{{ route('all.product') }}" class="btn btn-light waves-effect me-2">Cancel</a>
                                <button type="submit" class="btn btn-success waves-effect waves-light">
                                    <i class="mdi mdi-content-save me-1"></i> Update Product
                                </button>
                            </div>
                        </form>

                    </div>
                </div> </div> </div> </div> </div> <style>
    .invalid-feedback {
        font-size: 85%;
        color: #dc3545;
        margin-top: 0.25rem;
    }
    .is-invalid {
        border-color: #dc3545 !important;
    }
</style>

<script type="text/javascript">
    $(document).ready(function (){
        // jQuery Form Validation Configuration
        $('#myForm').validate({
            rules: {
                product_name: { required : true }, 
                category_id: { required : true }, 
                supplier_id: { required : true }, 
                product_code: { required : true }, 
                product_garage: { required : true }, 
                product_store: { required : true }, 
                buying_date: { required : true }, 
                buying_price: { required : true, number: true }, 
                selling_price: { required : true, number: true }
            },
            messages: {
                product_name: { required : 'Please enter product name' }, 
                category_id: { required : 'Please select a category' },
                supplier_id: { required : 'Please select a supplier' },
                product_code: { required : 'Please enter product code' },
                product_garage: { required : 'Please enter product garage' },
                product_store: { required : 'Please enter product store' },
                buying_date: { required : 'Please select buying date' },
                buying_price: { required : 'Please enter buying price', number: 'Enter a valid amount' },
                selling_price: { required : 'Please enter selling price', number: 'Enter a valid amount' }
            },
            errorElement : 'span', 
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                if (element.hasClass('form-select')) {
                    error.insertAfter(element);
                } else {
                    element.closest('.form-group').append(error);
                }
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            }
        });

        // Real-time Image Preview Script
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src', e.target.result);
            }
            if(e.target.files[0]) {
                reader.readAsDataURL(e.target.files[0]);
            }
        });
    });
</script>
@endsection
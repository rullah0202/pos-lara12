@extends('admin_dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="page-title text-dark fw-bold">Edit Role</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Role Management</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>     
        <!-- end page title -->

        <div class="row mt-3">
            <div class="col-lg-8 col-xl-8">
                <!-- এখানে টাইপো 10px变量 ফিক্স করে স্ট্যান্ডার্ড সিএসএস 10px করা হয়েছে -->
                <div class="card shadow-sm border-0" style="border-radius: 10px;">
                    <div class="card-body p-4">
                                    
                        <div class="tab-pane" id="settings">
                            <form id="myForm" method="post" action="{{ route('roles.update') }}" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="id" value="{{ $roles->id }}">

                                <h5 class="mb-4 text-uppercase text-muted fw-bold fs-14">
                                    <i class="mdi mdi-account-cog me-1 text-primary"></i> Update Role Information
                                </h5>

                                <div class="row">
                                    <div class="col-md-8">
                                        <div class="form-group mb-3">
                                            <label for="name" class="form-label fw-semibold text-secondary">Role Name</label>
                                            
                                            <!-- লারাভেল ভ্যালিডেশন এরর ক্লাস এবং ওল্ড ভ্যালু ওল্ড ইনপুট সিস্টেমে আপডেট করা হয়েছে -->
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                                                   value="{{ old('name', $roles->name) }}" 
                                                   {{ $roles->id == 1 ? 'readonly style=background-color:#f1f3fa;' : '' }}>
                                            
                                            <!-- ব্যাকএন্ড থেকে আসা ইউনিক ভ্যালিডেশন এরর মেসেজ দেখার জন্য ডিরেক্টিভ -->
                                            @error('name')
                                                <span class="text-danger fw-medium mt-1 d-block">
                                                    <i class="mdi mdi-alert-circle-outline"></i> {{ $message }}
                                                </span>
                                            @enderror

                                            @if($roles->id == 1)
                                                <small class="text-danger mt-1 d-block fw-medium">
                                                    <i class="mdi mdi-alert-circle-outline"></i> Core System Role: Name cannot be modified.
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                </div> <!-- end row -->
                     
                                <div class="text-start mt-3">
                                    <!-- Super Admin (ID 1) হলে সেভ বাটন ডিজেবল থাকবে -->
                                    <button type="submit" class="btn btn-success waves-effect waves-light px-4 rounded-pill" {{ $roles->id == 1 ? 'disabled' : '' }}>
                                        <i class="mdi mdi-content-save me-1"></i> Save Changes
                                    </button>
                                    <a href="{{ route('all.roles') }}" class="btn btn-light waves-effect ms-1 px-4 rounded-pill">Cancel</a>
                                </div>
                            </form>
                        </div>
                        <!-- end settings content-->
                                       
                    </div>
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div>
        <!-- end row-->

    </div> <!-- container -->
</div> <!-- content -->

<!-- Validation Script -->
<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                name: {
                    required : true,
                }, 
            },
            messages :{
                name: {
                    required : 'Please Enter Role Name',
                }, 
            },
            errorElement : 'span', 
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight : function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight : function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
</script>

@endsection

@extends('admin_dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<!-- ভ্যালিডেশন স্ক্রিপ্টটি এখানে নিয়ে আসা হয়েছে যেন নিচের জেকুয়েরি কোড কাজ করে -->
<script src="{{ asset('backend/assets/js/validate.min.js') }}"></script>

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Add Admin</a></li>
                        </ol>
                    </div>
                    <h4 class="page-title">Add Admin</h4>
                </div>
            </div>
        </div>     
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-8 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="tab-pane" id="settings">
                            
                            <form id="myForm" method="post" action="{{ route('admin.store') }}">
                                @csrf

                                <h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle me-1"></i> Add Admin</h5>

                                <div class="row">
                                    <!-- User Name -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="username" class="form-label">User Name</label>
                                            <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}">
                                            @error('username')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Name -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                                            @error('email')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Phone -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}">
                                            @error('phone')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Password -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                                            @error('password')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Confirm Password (কন্ট্রোলারের 'confirmed' রুলের জন্য এটি বাধ্যতামূলক) -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                                        </div>
                                    </div>

                                    <!-- Assign Roles -->
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="example-select" class="form-label">Assign Roles</label>
                                            <select name="roles" class="form-select @error('roles') is-invalid @enderror" id="example-select">
                                                <option selected disabled>Select Role</option>
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->name }}" @if(old('roles') == $role->name) selected @endif>{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('roles')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div> <!-- end row -->
                                
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success waves-effect waves-light mt-2"><i class="mdi mdi-content-save"></i> Save</button>
                                </div>
                            </form>

                        </div> <!-- end settings content-->
                    </div>
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div> <!-- end row-->
    </div> <!-- container -->
</div> <!-- content -->

<!-- jQuery Form Validation -->
<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: {
                username: { required: true }, 
                name: { required: true }, 
                email: { required: true, email: true }, 
                phone: { required: true }, 
                password: { required: true, minlength: 8 }, 
                password_confirmation: { required: true, equalTo: "#password" }, 
                roles: { required: true }, 
            },
            messages: {
                username: { required: 'Please Enter User Name' }, 
                name: { required: 'Please Enter Name' }, 
                email: { 
                    required: 'Please Enter User Email',
                    email: 'Please Enter a Valid Email'
                },
                phone: { required: 'Please Enter User Phone' }, 
                password: { 
                    required: 'Please Enter User Password',
                    minlength: 'Password must be at least 8 characters long'
                },
                password_confirmation: {
                    required: 'Please Confirm Your Password',
                    equalTo: 'Passwords do not match'
                },
                roles: { required: 'Please Select User Role' }, 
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

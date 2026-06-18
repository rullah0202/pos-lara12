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
                            <li class="breadcrumb-item"><a href="{{ route('all.permission') }}">All Permissions</a></li>
                            <li class="breadcrumb-item active">Edit Permission</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Permission</h4>
                </div>
            </div>
        </div>     
        <!-- End Page Title -->

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">

                        <div class="tab-pane" id="settings">
                            <form id="myForm" method="POST" action="{{ route('permission.update') }}">
                                @csrf

                                <!-- Permission ID Hidden Input -->
                                <input type="hidden" name="id" value="{{ $permission->id }}">

                                <h5 class="mb-4 text-uppercase">
                                    <i class="mdi mdi-shield-edit me-1"></i> Update Permission Details
                                </h5>

                                <div class="row">
                                    <!-- Permission Name -->
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="name" class="form-label">Permission Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $permission->name) }}" placeholder="e.g., supplier.edit">
                                        @error('name')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Group Name Selection -->
                                    <div class="col-md-6 form-group mb-3">
                                        <label for="group_name" class="form-label">Group Name <span class="text-danger">*</span></label>
                                        <select name="group_name" id="group_name" class="form-select @error('group_name') is-invalid @enderror">
                                            <option disabled>Select Group</option>
                                            <option value="pos" {{ old('group_name', $permission->group_name) == 'pos' ? 'selected' : '' }}>Pos</option>
                                            <option value="employee" {{ old('group_name', $permission->group_name) == 'employee' ? 'selected' : '' }}>Employee</option>
                                            <option value="customer" {{ old('group_name', $permission->group_name) == 'customer' ? 'selected' : '' }}>Customer</option>
                                            <option value="supplier" {{ old('group_name', $permission->group_name) == 'supplier' ? 'selected' : '' }}>Supplier</option>
                                            <option value="salary" {{ old('group_name', $permission->group_name) == 'salary' ? 'selected' : '' }}>Salary</option>
                                            <option value="attendence" {{ old('group_name', $permission->group_name) == 'attendence' ? 'selected' : '' }}>Attendance</option>
                                            <option value="category" {{ old('group_name', $permission->group_name) == 'category' ? 'selected' : '' }}>Category</option>
                                            <option value="product" {{ old('group_name', $permission->group_name) == 'product' ? 'selected' : '' }}>Product</option>
                                            <option value="expense" {{ old('group_name', $permission->group_name) == 'expense' ? 'selected' : '' }}>Expense</option>
                                            <option value="orders" {{ old('group_name', $permission->group_name) == 'orders' ? 'selected' : '' }}>Orders</option>
                                            <option value="stock" {{ old('group_name', $permission->group_name) == 'stock' ? 'selected' : '' }}>Stock</option>
                                            <option value="roles" {{ old('group_name', $permission->group_name) == 'roles' ? 'selected' : '' }}>Roles</option> 
                                            <option value="admin" {{ old('group_name', $permission->group_name) == 'admin' ? 'selected' : '' }}>Admin</option> 
                                        </select>
                                        @error('group_name')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div> <!-- end row -->
                     
                                <!-- Form Submission Button -->
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success waves-effect waves-light mt-2">
                                        <i class="mdi mdi-content-save me-1"></i> Update Permission
                                    </button>
                                </div>
                            </form>
                        </div> <!-- end tab-pane -->
                                       
                    </div>
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div> <!-- end row-->

    </div> <!-- container -->
</div> <!-- content -->

<!-- Custom Scripts for Form Validation -->
<script type="text/javascript">
    $(document).ready(function () {
        $('#myForm').validate({
            rules: {
                name: {
                    required: true,
                }, 
                group_name: {
                    required: true,
                }
            },
            messages: {
                name: {
                    required: 'Please enter the permission name.',
                }, 
                group_name: {
                    required: 'Please select a group name.',
                }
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
            }
        }); // ভ্যালিডেশন অবজেক্ট ক্লোজিং
    }); // ডকুমেন্ট রেডি ফাংশন ক্লোজিং
</script>

@endsection

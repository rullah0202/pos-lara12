@extends('admin_dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<style type="text/css">
    .form-check-label {
        text-transform: capitalize;
    }
</style>

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="page-title text-dark fw-bold">Add Role In Permission</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Role & Permission</a></li>
                            <li class="breadcrumb-item active">Assign</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>     
        <!-- end page title -->

        <div class="row mt-3">
            <div class="col-lg-8 col-xl-12">
                <div class="card shadow-sm border-0" style="border-radius: 10px;">
                    <div class="card-body p-4">
                                    
                        <div class="tab-pane" id="settings">
                            <form id="myForm" method="post" action="{{ route('role.permission.store') }}" enctype="multipart/form-data">
                                @csrf

                                <h5 class="mb-4 text-uppercase text-muted fw-bold fs-14">
                                    <i class="mdi mdi-account-key me-1 text-primary"></i> Assign Permissions To Role
                                </h5>

                                <div class="row"> 
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label Lifor="example-select" class="form-label fw-semibold text-secondary">All Roles</label>
                                            <select name="role_id" class="form-select @error('role_id') is-invalid @enderror" id="example-select">
                                                <option value="" selected disabled>Select a Role...</option>
                                                @foreach($roles as $role)          
                                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}> {{ $role->name }}</option> 
                                                @endforeach
                                            </select>
                                            
                                            <!-- ব্যাকএন্ড এরর মেসেজ প্রদর্শনের ব্যবস্থা -->
                                            @error('role_id')
                                                <span class="text-danger fw-medium mt-1 d-block">
                                                    <i class="mdi mdi-alert-circle-outline"></i> {{ $message }}
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="form-check mb-3 form-check-primary ms-2">
                                        <input class="form-check-input" type="checkbox" value="" id="customckeck15">
                                        <label class="form-check-label fw-bold text-dark" for="customckeck15">Select All Permissions</label>
                                    </div>
                             
                                    <hr class="mb-4">

                                    @foreach($permission_groups as $key => $group)
                                    <div class="row mb-3 group-row">
                                        <div class="col-3">
                                            <div class="form-check mb-2 form-check-primary">
                                                <!-- আইডি ডাইনামিক করা হয়েছে এবং group-checkbox ক্লাস দেওয়া হয়েছে -->
                                                <input class="form-check-input group-checkbox" type="checkbox" value="" id="groupcheck{{ $key }}">
                                                <label class="form-check-label fw-bold text-primary" for="groupcheck{{ $key }}">{{ $group->group_name }}</label>
                                            </div>
                                        </div>

                                        <div class="col-9">
                                            @php
                                                $permissions = App\Models\User::getpermissionByGroupName($group->group_name);
                                            @endphp            

                                            @foreach($permissions as $permission)
                                            <div class="form-check mb-2 form-check-primary">
                                                <!-- সাব-পারমিশনে নির্দিষ্ট ক্লাস sub-permission-checkbox যুক্ত করা হয়েছে -->
                                                <input class="form-check-input sub-permission-checkbox" type="checkbox" name="permission[]" value="{{ $permission->name }}" id="customckeck{{ $permission->id }}">
                                                <label class="form-check-label" for="customckeck{{ $permission->id }}">{{ $permission->name }}</label>
                                            </div>
                                            @endforeach
                                            <br>
                                        </div>
                                    </div> <!-- end row -->
                                    @endforeach

                                </div> <!-- end row -->
                     
                                <div class="text-start mt-3">
                                    <button type="submit" class="btn btn-success waves-effect waves-light px-4 rounded-pill">
                                        <i class="mdi mdi-content-save me-1"></i> Save Assignment
                                    </button>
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

<!-- jQuery Smart Checkbox Scripts -->
<script type="text/javascript">
    $(document).ready(function() {
        
        // ১. 'Select All' চেকবক্স লজিক
        $('#customckeck15').click(function() {
            if ($(this).is(':checked')) {
                $('input[type=checkbox]').prop('checked', true);
            } else {
                $('input[type=checkbox]').prop('checked', false);
            } 
        });

        // ২. গ্রুপ ভিত্তিক পারমিশন সিলেক্ট লজিক
        $('.group-checkbox').click(function() {
            var subCheckboxes = $(this).closest('.group-row').find('.sub-permission-checkbox');
            if ($(this).is(':checked')) {
                subCheckboxes.prop('checked', true);
            } else {
                subCheckboxes.prop('checked', false);
            }
            checkSelectAllState();
        });

        // ৩. কোনো একক সাব-পারমিশন আনচেক করলে গ্রুপ চেকবক্স এবং Select All স্ট্যাটাস বদলানোর লজیک
        $('.sub-permission-checkbox').click(function() {
            var groupRow = $(this).closest('.group-row');
            var allSub = groupRow.find('.sub-permission-checkbox');
            var checkedSub = groupRow.find('.sub-permission-checkbox:checked');
            
            if (allSub.length === checkedSub.length) {
                groupRow.find('.group-checkbox').prop('checked', true);
            } else {
                groupRow.find('.group-checkbox').prop('checked', false);
            }
            checkSelectAllState();
        });

        // ৪. গ্লোবাল 'Select All' এর অবস্থা চেক করার ফাংশন
        function checkSelectAllState() {
            var totalBoxes = $('.sub-permission-checkbox, .group-checkbox').length;
            var totalChecked = $('.sub-permission-checkbox:checked, .group-checkbox:checked').length;
            
            if (totalBoxes === totalChecked && totalBoxes > 0) {
                $('#customckeck15').prop('checked', true);
            } else {
                $('#customckeck15').prop('checked', false);
            }
        }
    });
</script>

<!-- JQuery Validation Script -->
<script type="text/javascript">
$(document).ready(function() {
	$('#myForm').validate({
		rules: {
			role_id: {
				required: true,
			},
		},
		messages: {
			role_id: {
				required: 'Please Select Role Name',
			},
		},
		errorElement: 'span',
		errorPlacement: function(error, element) {
			error.addClass('invalid-feedback');
			element.closest('.form-group').append(error);
		},
		highlight: function(element, errorClass, validClass) {
			$(element).addClass('is-invalid');
		},
		unhighlight: function(element, errorClass, validClass) {
			$(element).removeClass('is-invalid');
		},
	});
});
</script>
<script src="{{ asset('backend/assets/js/validate.min.js') }}"></script>

@endsection

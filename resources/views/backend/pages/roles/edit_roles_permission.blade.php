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
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Edit Role In Permission</a></li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Role In Permission</h4>
                </div>
            </div>
        </div>     
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-8 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        
                        <div class="tab-pane" id="settings">
                            <form id="myForm" method="post" action="{{ route('role.permission.update',$role->id) }}" enctype="multipart/form-data">
                                @csrf

                                <div class="row"> 
                                    <div class="col-md-6">
                                        <div class="form-group mb-3">
                                            <label for="firstname" class="form-label"> Roles Name </label>
                                            <h3> {{ $role->name }} </h3>
                                        </div>
                                    </div>

                                    <div class="form-check mb-2 form-check-primary">
                                        <!-- Super Admin (ID 1) হলে Select All চেকবক্স ডিসেবল থাকবে -->
                                        <input class="form-check-input select-all-checkbox" type="checkbox" value="" id="customckeck15" {{ $role->id == 1 ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="customckeck15">Select All Permissions</label>
                                    </div>
                             
                                    <hr>

                                    @foreach($permission_groups as $key => $group)
                                    <div class="row mb-3">
                                        <div class="col-3">
                                            @php
                                            $permissions = App\Models\User::getpermissionByGroupName($group->group_name);
                                            @endphp  

                                            <div class="form-check mb-2 form-check-primary">
                                                <!-- গ্রুপ চেকবক্সের ID ডাইনামিক করা হয়েছে এবং ক্লাস group-checkbox দেওয়া হয়েছে -->
                                                <input class="form-check-input group-checkbox" type="checkbox" value="" id="groupckeck{{ $key }}" {{ App\Models\User::roleHasPermissions($role, $permissions) ? 'checked' : ''}} {{ $role->id == 1 ? 'disabled' : '' }}>
                                                <label class="form-check-label" for="groupckeck{{ $key }}"><strong>{{ $group->group_name }}</strong></label>
                                            </div>
                                        </div>

                                        <div class="col-9">
                                            @foreach($permissions as $permission)
                                            <div class="form-check mb-2 form-check-primary">
                                                <!-- সাব-পারমিশনে নির্দিষ্ট গ্রুপের ক্লাস role-permission-checkbox যুক্ত করা হয়েছে -->
                                                <input class="form-check-input role-permission-checkbox" type="checkbox" name="permission[]" {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }} value="{{ $permission->name }}" id="customckeck{{ $permission->id }}" {{ $role->id == 1 ? 'disabled' : '' }}>
                                                <label class="form-check-label" for="customckeck{{ $permission->id }}">{{ $permission->name }}</label>
                                            </div>
                                            @endforeach
                                            <br>
                                        </div>
                                    </div> <!-- end row -->
                                    @endforeach

                                </div> <!-- end row -->
                     
                                <div class="text-end">
                                    <!-- Super Admin (ID 1) হলে Save বাটন ডিসেবল থাকবে এবং ক্লিক করা যাবে না -->
                                    <button type="submit" class="btn btn-success waves-effect waves-light mt-2" {{ $role->id == 1 ? 'disabled' : '' }}>
                                        <i class="mdi mdi-content-save"></i> Save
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

<script type="text/javascript">
    $(document).core || $(document).ready(function() {
        
        // ১. 'Select All' চেকবক্স লজিক
        $('#customckeck15').click(function() {
            if ($(this).is(':checked')) {
                $('input[type=checkbox]').not(':disabled').prop('checked', true);
            } else {
                $('input[type=checkbox]').not(':disabled').prop('checked', false);
            } 
        });

        // ২. গ্রুপভিত্তিক পারমিশন সিলেক্ট লজিক
        $('.group-checkbox').click(function() {
            // ক্লিক করা গ্রুপের ভেতরের সব পারমিশন চেকবক্স একসাথে অন/অফ হবে
            var checkboxes = $(this).closest('.row').find('.role-permission-checkbox');
            if ($(this).is(':checked')) {
                checkboxes.prop('checked', true);
            } else {
                checkboxes.prop('checked', false);
            }
            checkSelectAllState();
        });

        // ৩. কোনো একটি সাব-পারমিশন আনচেক করলে মেইন গ্রুপ ও Select All আনচেক করার লজিক
        $('.role-permission-checkbox').click(function() {
            var groupRow = $(this).closest('.row');
            var allSubCheckboxes = groupRow.find('.role-permission-checkbox');
            var checkedSubCheckboxes = groupRow.find('.role-permission-checkbox:checked');
            
            // সব সাব-পারমিশন চেকড হলে গ্রুপ চেকবক্স টিক হবে, না হলে উঠে যাবে
            if (allSubCheckboxes.length === checkedSubCheckboxes.length) {
                groupRow.find('.group-checkbox').prop('checked', true);
            } else {
                groupRow.find('.group-checkbox').prop('checked', false);
            }
            checkSelectAllState();
        });

        // ৪. 'Select All' এর অবস্থা চেক করার ফাংশন
        function checkSelectAllState() {
            var totalCheckboxes = $('.role-permission-checkbox, .group-checkbox').length;
            var totalChecked = $('.role-permission-checkbox:checked, .group-checkbox:checked').length;
            
            if (totalCheckboxes === totalChecked && totalCheckboxes > 0) {
                $('#customckeck15').prop('checked', true);
            } else {
                $('#customckeck15').prop('checked', false);
            }
        }
        
        // পেজ লোড হওয়ার সময় 'Select All' অটো চেক করার জন্য একবার কল করা হলো
        checkSelectAllState();
    });
</script>

@endsection

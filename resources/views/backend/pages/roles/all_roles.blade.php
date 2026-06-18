@extends('admin_dashboard')
@section('admin')

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="page-title text-dark fw-bold">Role Management</h4>
                    <div class="page-title-right">
                        <a href="{{ route('add.roles') }}" class="btn btn-primary rounded-pill waves-effect waves-light shadow-sm">
                            <i class="mdi mdi-plus-circle me-1"></i> Add New Role
                        </a>  
                    </div>
                </div>
            </div>
        </div>     
        <!-- end page title --> 

        <div class="row mt-3">
            <div class="col-12">
                <div class="card shadow-sm border-0" style="border-radius: 10px;">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="header-title text-muted">All Registered Roles</h5>
                        </div>
                         
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table table-hover table-centered dt-responsive nowrap w-100">
                                <thead class="table-light text-uppercase fs-13 text-secondary">
                                    <tr>
                                        <th style="width: 10%;">Sl</th>
                                        <th style="width: 60%;">Roles Name</th> 
                                        <th style="width: 30%;" class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                            
                                <tbody>
                                    @foreach($roles as $key => $item)
                                    <tr class="align-middle">
                                        <td>
                                            <span class="fw-bold text-muted">#{{ $key+1 }}</span>
                                        </td> 
                                        <td>
                                            <span class="fw-semibold text-dark fs-14">{{ $item->name }}</span>
                                        </td> 
                                        <td class="text-end pe-3">
                                            @if($item->id == 1)
                                                <!-- Super Admin Protection Badge -->
                                                <span class="badge bg-soft-danger text-danger p-2 px-3 rounded-pill fw-bold">
                                                    <i class="mdi mdi-lock me-1"></i> Super Admin (System Locked)
                                                </span>
                                            @else
                                                <!-- Action Buttons with Icons -->
                                                <a href="{{ route('edit.roles',$item->id) }}" class="btn btn-sm btn-soft-info rounded-pill waves-effect waves-light me-1 px-3">
                                                    <i class="mdi mdi-square-edit-outline me-1"></i> Edit
                                                </a>
                                                
                                                <a href="{{ route('delete.roles',$item->id) }}" class="btn btn-sm btn-soft-warning rounded-pill waves-effect waves-light px-3" id="reset_permissions">
                                                    <i class="mdi mdi-refresh me-1"></i> Reset Permissions
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div> <!-- end table responsive -->

                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
        <!-- end row-->
        
    </div> <!-- container -->
</div> <!-- content -->

@endsection

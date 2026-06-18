@extends('admin_dashboard')
@section('admin')

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="page-title text-dark fw-bold">Roles Permissions Mapping</h4>
                    <div class="page-title-right">
                        <a href="{{ route('add.roles.permission') }}" class="btn btn-primary rounded-pill waves-effect waves-light shadow-sm">
                            <i class="mdi mdi-plus-circle me-1"></i> Add Role in Permission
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
                            <h5 class="header-title text-muted">Role-wise Permission Matrix</h5>
                        </div>
                         
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table table-hover table-centered dt-responsive nowrap w-100">
                                <thead class="table-light text-uppercase fs-13 text-secondary">
                                    <tr>
                                        <th style="width: 5%;">Sl</th>
                                        <th style="width: 15%;">Roles Name</th>
                                        <th style="width: 62%;">Permission Name</th> 
                                        <th style="width: 18%;" class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                            
                                <tbody>
                                    @foreach($roles as $key => $item)
                                    <tr class="align-middle">
                                        <td>
                                            <span class="fw-bold text-muted">#{{ $key+1 }}</span>
                                        </td> 
                                        <td>
                                            <span class="fw-bold text-dark fs-14">{{ $item->name }}</span>
                                        </td>
                                        <td> 
                                            <div class="d-flex flex-wrap gap-1" style="max-width: 750px;">
                                                @forelse($item->permissions as $perm)
                                                    <!-- পারমিশনের নামগুলোকে আরও প্রিমিয়াম হালকা নীল/ডার্ক ব্যাজে রূপান্তর করা হয়েছে -->
                                                    <span class="badge bg-soft-info text-info font-12 p-1 px-2 rounded">
                                                        {{ $perm->name }}
                                                    </span>
                                                @empty
                                                    <!-- কোনো পারমিশন না থাকলে নোটিফিকেশন ব্যাজ -->
                                                    <span class="badge bg-soft-secondary text-muted font-12 p-1 px-2 rounded-pill">
                                                        <i class="mdi mdi-alert-circle-outline"></i> No Permissions Assigned
                                                    </span>
                                                @endforelse
                                            </div>
                                        </td> 
                                        <td class="text-end pe-3">
                                            @if($item->id == 1)
                                                <!-- Super Admin Protection Block -->
                                                <span class="badge bg-soft-danger text-danger p-2 px-3 rounded-pill fw-bold">
                                                    <i class="mdi mdi-lock me-1"></i> System Locked
                                                </span>
                                            @else
                                                <!-- সাধারণ রোলগুলোর জন্য অ্যাকশন বাটন -->
                                                <a href="{{ route('admin.edit.roles',$item->id) }}" class="btn btn-sm btn-soft-info rounded-pill waves-effect waves-light me-1 px-3">
                                                    <i class="mdi mdi-square-edit-outline me-1"></i> Edit
                                                </a>
                                                
                                                <a href="{{ route('admin.delete.roles',$item->id) }}" class="btn btn-sm btn-soft-warning rounded-pill waves-effect waves-light px-3" id="delete">
                                                    <i class="mdi mdi-refresh me-1"></i> Reset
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

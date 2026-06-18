@extends('admin_dashboard')
@section('admin')

<div class="content">
    <div class="container-fluid">
        
        <!-- Start Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li>
                                <a href="{{ route('add.permission') }}" class="btn btn-primary rounded-pill waves-effect waves-light">
                                    <i class="mdi mdi-plus-circle me-1"></i> Add Permission
                                </a>
                            </li>
                        </ol>
                    </div>
                    <h4 class="page-title">All Permission</h4>
                </div>
            </div>
        </div>     
        <!-- End Page Title --> 

        <!-- Permission Data Table Row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                         
                        <table id="basic-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%">Sl</th>
                                    <th>Permission Name</th>
                                    <th>Group Name</th> 
                                    <th width="15%" class="text-center">Action</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach($permissions as $item)
                                    <tr>
                                        <!-- Laravel Smart Loop Iteration -->
                                        <td>{{ $loop->iteration }}</td> 
                                        
                                        <!-- Permission Name with Bold Accent -->
                                        <td class="fw-semibold text-dark">{{ $item->name }}</td>
                                        
                                        <!-- Group Name with Badge Style -->
                                        <td>
                                            <span class="badge bg-soft-secondary text-secondary px-2 py-1 fs-12 text-uppercase">
                                                {{ $item->group_name }}
                                            </span>
                                        </td> 
                                        
                                        <!-- Action Buttons -->
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <!-- Edit Button -->
                                                <a href="{{ route('edit.permission', $item->id) }}" class="btn btn-blue btn-sm rounded-pill waves-effect waves-light" title="Edit Permission">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                
                                                <!-- Delete Button (SweetAlert Trigger ID Included) -->
                                                <a href="{{ route('delete.permission', $item->id) }}" class="btn btn-danger btn-sm rounded-pill waves-effect waves-light" id="delete" title="Delete Permission">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div>
        <!-- end row-->
                        
    </div> <!-- container -->
</div> <!-- content -->

@endsection

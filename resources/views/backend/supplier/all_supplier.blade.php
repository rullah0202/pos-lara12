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
                                <a href="{{ route('add.supplier') }}" class="btn btn-primary rounded-pill waves-effect waves-light">
                                    <i class="mdi mdi-plus-circle me-1"></i> Add Supplier
                                </a>
                            </li>
                        </ol>
                    </div>
                    <h4 class="page-title">All Supplier</h4>
                </div>
            </div>
        </div>     
        <!-- End Page Title --> 

        <!-- Supplier Data Table Row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                         
                        <table id="basic-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">Sl</th>
                                    <th width="10%">Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Type</th>
                                    <th width="15%" class="text-center">Action</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach($supplier as $item)
                                    <tr>
                                        <!-- Laravel Smart Loop Iteration -->
                                        <td>{{ $loop->iteration }}</td>
                                        
                                        <!-- Supplier Image with Fallback and Object Fit -->
                                        <td> 
                                            <img src="{{ (!empty($item->image) && file_exists(public_path($item->image))) ? asset($item->image) : asset('upload/no_image.jpg') }}" 
                                                 class="rounded img-thumbnail" 
                                                 style="width: 50px; height: 50px; object-fit: cover;" 
                                                 alt="{{ $item->name }}"> 
                                        </td>
                                        
                                        <!-- Supplier Information -->
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->phone ?? 'N/A' }}</td>
                                        
                                        <!-- Supplier Type with Badge Style -->
                                        <td>
                                            <span class="badge {{ $item->type == 'Distributor' ? 'bg-soft-info text-info' : 'bg-soft-success text-success' }} px-2 py-1 fs-13">
                                                {{ $item->type }}
                                            </span>
                                        </td>
                                        
                                        <!-- Action Buttons -->
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <!-- Edit Button -->
                                                <a href="{{ route('edit.supplier', $item->id) }}" class="btn btn-blue btn-sm rounded-pill waves-effect waves-light" title="Edit Supplier">
                                                    <i class="fa fa-pencil"></i>
                                                </a>
                                                
                                                <!-- Details Button -->
                                                <a href="{{ route('details.supplier', $item->id) }}" class="btn btn-info btn-sm rounded-pill waves-effect waves-light" title="View Details">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                <!-- Delete Button (SweetAlert Trigger ID Included) -->
                                                <a href="{{ route('delete.supplier', $item->id) }}" class="btn btn-danger btn-sm rounded-pill waves-effect waves-light" id="delete" title="Delete Supplier">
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

@extends('admin_dashboard')
@section('admin')

<div class="content">
    <div class="container-fluid">
                        
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <a href="{{ route('add.customer') }}" class="btn btn-primary rounded-pill waves-effect waves-light">
                                <i class="mdi mdi-plus-circle me-1"></i> Add Customer
                            </a>  
                        </ol>
                    </div>
                    <h4 class="page-title">All Customer</h4>
                </div>
            </div>
        </div>     
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                     
                        <table id="basic-datatable" class="table dt-responsive nowrap w-100 table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Sl</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Shop Name</th>
                                    <th style="width: 120px;">Action</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach($customer as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td> 
                                            <img src="{{ (!empty($item->image)) ? asset($item->image) : url('upload/no_image.jpg') }}" class="rounded avatar-sm img-thumbnail" alt="customer-img" style="width: 50px; height: 40px; object-fit: cover;"> 
                                        </td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->shopname ?? 'N/A' }}</td>
                                        <td>
                                            <a href="{{ route('edit.customer', $item->id) }}" class="btn btn-blue rounded-pill waves-effect waves-light btn-sm" title="Edit">Edit</a>
                                            <a href="{{ route('delete.customer', $item->id) }}" class="btn btn-danger rounded-pill waves-effect waves-light btn-sm" id="delete" title="Delete">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div> 
                </div> 
            </div>
        </div> 
    </div> 
</div> 
@endsection
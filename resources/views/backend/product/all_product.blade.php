@extends('admin_dashboard')
@section('admin')

<div class="content">
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('import.product') }}" class="btn btn-info rounded-pill waves-effect waves-light me-1">
                                <i class="mdi mdi-upload me-1"></i> Import
                            </a>  
                            <a href="{{ route('export') }}" class="btn btn-danger rounded-pill waves-effect waves-light me-1">
                                <i class="mdi mdi-download me-1"></i> Export
                            </a>  
                            <a href="{{ route('add.product') }}" class="btn btn-primary rounded-pill waves-effect waves-light">
                                <i class="mdi mdi-plus-circle me-1"></i> Add Product
                            </a>  
                        </div>
                    </div>
                    <h4 class="page-title">All Products</h4>
                </div>
            </div>
        </div>     
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                         
                        <table id="basic-datatable" class="table table-hover dt-responsive nowrap w-100 vertical-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">Sl</th>
                                    <th width="10%">Image</th>
                                    <th>Name</th>
                                    <th>Category</th>
                                    <th>Supplier</th>
                                    <th>Code</th>
                                    <th>Price</th>
                                    <th width="15%">Action</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach($product as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td> 
                                        <img src="{{ (!empty($item->product_image) && file_exists(public_path($item->product_image))) ? asset($item->product_image) : url('upload/no_image.jpg') }}" 
                                             class="rounded border" 
                                             style="width: 50px; height: 40px; object-fit: cover;"> 
                                    </td>
                                    <td class="fw-semibold text-dark text-wrap" style="max-width: 200px;">
                                        {{ $item->product_name }}
                                    </td>
                                    
                                    <td>{{ $item->category->category_name ?? 'No Category' }}</td>
                                    <td>{{ $item->supplier->name ?? 'No Supplier' }}</td>
                                    
                                    <td><span class="badge bg-soft-secondary text-secondary font-13">{{ $item->product_code }}</span></td>
                                    <td class="fw-bold">${{ number_format($item->selling_price, 2) }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <a href="{{ route('edit.product', $item->id) }}" class="btn btn-sm btn-blue rounded-pill waves-effect waves-light" title="Edit">
                                                <i class="fa fa-pencil"></i>
                                            </a>
                                            <a href="{{ route('barcode.product', $item->id) }}" class="btn btn-sm btn-info rounded-pill waves-effect waves-light" title="Barcode">
                                                <i class="fa fa-barcode"></i>
                                            </a>
                                            <a href="{{ route('delete.product', $item->id) }}" class="btn btn-sm btn-danger rounded-pill waves-effect waves-light" id="delete" title="Delete">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div> </div> </div></div> </div> </div> <style>
    /* টেবিলের কন্টেন্টগুলো যাতে লম্বালম্বিভাবে একদম মাঝখানে (Center alignment) থাকে */
    .table.vertical-middle td, .table.vertical-middle th {
        vertical-middle: middle !important;
        display: table-cell;
        vertical-align: middle;
    }
</style>

@endsection
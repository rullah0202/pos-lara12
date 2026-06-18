@extends('admin_dashboard')
@section('admin')

<div class="content">
    <div class="container-fluid">
        
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-flex align-items-center justify-content-between">
                    <h4 class="page-title mb-0">All Products Stock</h4>

                    <div class="page-title-right">
                        <div class="d-flex gap-2">
                            <a href="{{ route('import.product') }}" class="btn btn-info rounded-pill waves-effect waves-light">
                                <i class="mdi mdi-upload me-1"></i> Import
                            </a>  
                            <a href="{{ route('export') }}" class="btn btn-danger rounded-pill waves-effect waves-light">
                                <i class="mdi mdi-download me-1"></i> Export
                            </a>  
                            <a href="{{ route('add.product') }}" class="btn btn-primary rounded-pill waves-effect waves-light">
                                <i class="mdi mdi-plus-circle me-1"></i> Add Product
                            </a>  
                        </div>
                    </div>
                </div>
            </div>
        </div>     
        
        <div class="row mt-3">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                         
                        <div class="table-responsive">
                            <table id="basic-datatable" class="table table-centered table-nowrap table-borderless table-hover mb-0 w-100">
                                <thead class="table-light">
                                    <tr>
                                        <th>Sl</th>
                                        <th>Image</th>
                                        <th style="width: 25%;">Product Name</th>
                                        <th>Category</th>
                                        <th>Supplier</th>
                                        <th>Code</th>
                                        <th>Stock Status</th> 
                                    </tr>
                                </thead>
                            
                                <tbody>
                                    @foreach($product as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            
                                            {{-- ইমেজ নাল সেফটি হ্যান্ডলিং --}}
                                            <td> 
                                                <img src="{{ (!empty($item->product_image)) ? asset($item->product_image) : asset('upload/no_image.jpg') }}" class="rounded img-thumbnail" style="width: 50px; height: 40px; object-fit: cover;"> 
                                            </td>
                                            
                                            <td class="text-wrap text-break fw-semibold text-dark" style="max-width: 220px;">
                                                {{ $item->product_name }}
                                            </td>
                                            
                                            {{-- অবজেক্ট ফরম্যাটে রিলেশন ডেটা --}}
                                            <td>{{ $item->category->category_name ?? 'N/A' }}</td>
                                            <td>{{ $item->supplier->name ?? 'N/A' }}</td>
                                            
                                            <td><span class="badge bg-light text-dark border">{{ $item->product_code }}</span></td>
                                            
                                            {{-- ডাইনামিক স্টক অ্যালার্ট ব্যাজ --}}
                                            <td> 
                                                @if($item->product_store == 0)
                                                    <span class="badge bg-danger font-13 px-2 py-1">Stock Out (0)</span>
                                                @elseif($item->product_store <= 5)
                                                    <span class="badge bg-warning text-dark font-13 px-2 py-1">Low Stock ({{ $item->product_store }})</span>
                                                @else
                                                    <span class="badge bg-success font-13 px-2 py-1">Available ({{ $item->product_store }})</span>
                                                @endif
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
</div> 
@endsection

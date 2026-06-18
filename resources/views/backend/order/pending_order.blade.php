@extends('admin_dashboard')
@section('admin')

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <!-- ব্রেডক্রাম্ব খালি থাকলে এখানে হোম লিংক দিতে পারেন -->
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Pending Orders</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Pending Orders</h4>
                </div>
            </div>
        </div>     
        <!-- end page title --> 

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                         
                        <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Order Date</th>
                                    <th>Payment</th>
                                    <th>Invoice</th>
                                    <th>Pay</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach($orders as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    
                                    <!-- কাস্টমার বা ইমেজ না থাকলে ক্র্যাশ করবে না, ডিফল্ট নো-ইমেজ দেখাবে -->
                                    <td> 
                                        <img src="{{ (!empty($item->customer->image)) ? asset($item->customer->image) : asset('upload/no_image.jpg') }}" style="width:50px; height: 40px; object-fit: cover;"> 
                                    </td>
                                    
                                    <!-- অবজেক্ট ফরম্যাটে কাস্টমার নেম (সেফটি সহ) -->
                                    <td>{{ $item->customer->name ?? 'Unknown Customer' }}</td>
                                    <td>{{ $item->order_date }}</td>
                                    
                                    <!-- পেমেন্ট স্ট্যাটাস ডাইনামিক কালার (ঐচ্ছিক কিন্তু সুন্দর দেখায়) -->
                                    <td>
                                        <span class="badge {{ $item->payment_status == 'paid' ? 'bg-success' : 'bg-warning' }}">
                                            {{ $item->payment_status }}
                                        </span>
                                    </td>
                                    
                                    <td>{{ $item->invoice_no }}</td>
                                    <td>{{ $item->pay }}</td>
                                    <td> <span class="badge bg-danger">{{ $item->order_status }}</span> </td>
                                    <td>
                                        <a href="{{ route('order.details', $item->id) }}" class="btn btn-blue rounded-pill waves-effect waves-light"> Details </a> 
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

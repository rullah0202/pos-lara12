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
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Complete Orders</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Complete Orders</h4>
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
                            @foreach($orders as $key=> $item)
                            <tr>
                                <td>{{ $key+1 }}</td>
                                
                                {{-- ইমেজ নাল থাকলে নো-ইমেজ দেখাবে --}}
                                <td> 
                                    <img src="{{ (!empty($item->customer->image)) ? asset($item->customer->image) : asset('upload/no_image.jpg') }}" style="width:50px; height: 40px; object-fit: cover;"> 
                                </td>
                                
                                {{-- অবজেক্ট ফরম্যাটে কাস্টমার নেম --}}
                                <td>{{ $item->customer->name ?? 'Unknown Customer' }}</td>
                                <td>{{ $item->order_date }}</td>
                                <td>{{ $item->payment_status }}</td>
                                <td>{{ $item->invoice_no }}</td>
                                <td>{{ $item->pay }}</td>
                                <td> <span class="badge bg-success">{{ $item->order_status }}</span> </td>
                                <td>
                                    {{-- আপনার দেওয়া ইনভয়েস লিঙ্কটি রাউট দিয়ে লেখা নিরাপদ --}}
                                    <a href="{{ route('order.invoice.download', $item->id) }}" class="btn btn-blue rounded-pill waves-effect waves-light" target="_blank"> PDF Invoice </a> 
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

@extends('admin_dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Order Details </a></li>
                        </ol>
                    </div>
                    <h4 class="page-title">Order Details</h4>
                </div>
            </div>
        </div>     
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        
                        <div class="tab-pane" id="settings">
                            <form method="post" action="{{ route('order.status.update') }}">
                                @csrf

                                <input type="hidden" name="id" value="{{ $order->id }}">

                                <h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle me-1"></i> Order Details</h5>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Customer Image</label><br>
                                            <img id="showImage" src="{{ (!empty($order->customer->image)) ? asset($order->customer->image) : asset('upload/no_image.jpg') }}" class="rounded-circle avatar-lg img-thumbnail" alt="profile-image" style="width:100px; height:100px; object-fit:cover;">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Customer Name</label>
                                            <p class="text-dark font-weight-bold"> {{ $order->customer->name ?? 'Unknown Customer' }} </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Customer Email</label>
                                            <p class="text-dark"> {{ $order->customer->email ?? 'N/A' }} </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Customer Phone</label>
                                            <p class="text-dark"> {{ $order->customer->phone ?? 'N/A' }} </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Order Date </label>
                                            <p class="text-danger"> {{ $order->order_date }} </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Order Invoice </label>
                                            <p class="text-danger"> #{{ $order->invoice_no }} </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Payment Status </label>
                                            <p class="text-dark"> 
                                                <span class="badge {{ $order->payment_status == 'paid' ? 'bg-success' : 'bg-warning' }}">{{ $order->payment_status }}</span> 
                                            </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Paid Amount </label>
                                            <p class="text-dark"> ${{ number_format($order->pay, 2) }} </p>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Due Amount </label>
                                            <p class="text-dark"> ${{ number_format($order->due, 2) }} </p>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Order Status </label>
                                            <p class="text-dark"> 
                                                <span class="badge {{ $order->order_status == 'complete' ? 'bg-success' : 'bg-danger' }}">{{ $order->order_status }}</span> 
                                            </p>
                                        </div>
                                    </div>
                                </div> <!-- end row -->
                     
                                <div class="text-end">
                                    {{-- অর্ডার পেন্ডিং থাকলেই শুধু বাটনটি দেখাবে --}}
                                    @if($order->order_status == 'pending')
                                        <button type="submit" class="btn btn-success waves-effect waves-light mt-2"><i class="mdi mdi-content-save"></i> Complete Order </button>
                                    @else
                                        <button type="button" class="btn btn-secondary mt-2" disabled><i class="mdi mdi-check-all"></i> Already Completed </button>
                                    @endif
                                </div>
                            </form>
                        </div> <!-- end settings content-->

                        <br><hr><br>

                        <!-- প্রোডাক্ট টেবিল -->
                        <div class="row">
                            <div class="col-12">
                                <h4 class="mb-3 text-uppercase">Ordered Products</h4>
                                <table class="table dt-responsive nowrap w-100 table-bordered">
                                    <thead class="bg-light">
                                        <tr> 
                                            <th>Image</th>
                                            <th>Product Name</th>
                                            <th>Product Code</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                            <th>Total(+vat)</th> 
                                        </tr>
                                    </thead>
                                
                                    <tbody>
                                        @foreach($orderItem as $item)
                                        <tr>
                                            <td> <img src="{{ (!empty($item->product->product_image)) ? asset($item->product->product_image) : asset('upload/no_image.jpg') }}" style="width:50px; height: 40px; object-fit: cover;"> </td>
                                            <td>{{ $item->product->product_name ?? 'Product Deleted' }}</td>
                                            <td>{{ $item->product->product_code ?? 'N/A' }}</td>
                                            <td>{{ $item->quantity }}</td>
                                            <td>${{ number_format($item->product->selling_price, 2) }}</td>
                                            <td>${{ number_format($item->total, 2) }}</td> 
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div> <!-- end col -->
        </div> <!-- end row-->

    </div> <!-- container -->
</div> <!-- content -->

@endsection

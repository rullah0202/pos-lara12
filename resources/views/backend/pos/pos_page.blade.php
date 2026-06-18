@extends('admin_dashboard')
@section('admin')
<script src="https://googleapis.com"></script>
<script src="https://cloudflare.com"></script>

<div class="content" style="overflow-x: hidden;">
    <div class="container-fluid py-2">
        
        <!-- Page Title -->
        <div class="row mb-2">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="page-title text-primary fw-bold m-0">POS System</h4>
                <ol class="breadcrumb m-0"><li class="breadcrumb-item">POS</li></ol>
            </div>
        </div>     

        <div class="row">
            <!-- বাম পাশ: কার্ট ও কাস্টমার ফর্ম -->
            <div class="col-lg-6 col-12 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-2"> 
                        
                        <!-- কার্ট টেবিল (স্ক্রিন ফিট স্ক্রোল ফিক্স) -->
                        <div class="table-responsive" style="max-height: 250px; overflow-y: auto; width: 100%;">
                            <table class="table table-hover table-sm align-middle mb-0" style="min-width: 400px;">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Name</th>
                                        <th style="width: 85px;">QTY</th>
                                        <th>Price</th>
                                        <th>Total</th>
                                        <th class="text-center" style="width: 40px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse(Cart::content() as $cart)
                                    <tr>
                                        <td class="text-truncate" style="max-width: 130px;" title="{{ $cart->name }}">{{ $cart->name }}</td>
                                        <td>
                                            <form method="post" action="{{ url('/cart-update/'.$cart->rowId) }}" class="d-flex m-0">
                                                @csrf
                                                <input type="number" name="qty" value="{{ $cart->qty }}" class="form-control form-control-sm text-center p-0 me-1" style="width: 38px;" min="1">
                                                <button type="submit" class="btn btn-sm btn-success px-1 py-0"><i class="fas fa-check font-10"></i></button>   
                                            </form> 
                                        </td>
                                        <td>{{ number_format($cart->price, 2) }}</td>
                                        <td class="fw-bold text-secondary">{{ number_format($cart->price * $cart->qty, 2) }}</td>
                                        <td class="text-center"> 
                                            <a href="{{ url('/cart-remove/'.$cart->rowId) }}" class="btn btn-sm p-0"><i class="fas fa-trash-alt text-danger"></i></a> 
                                        </td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="5" class="text-center text-muted py-3">Cart is empty</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- হিসাব-নিকাশ প্যানেল -->
                        <div class="card bg-primary text-white p-2 my-2 border-0" style="background: linear-gradient(135deg, #3b5de7, #1e3bb3);">
                            <div class="d-flex justify-content-between font-13 mb-1"><span>Qty: {{ Cart::count() }}</span> <span>SubTotal: {{ Cart::subtotal() }}</span></div>
                            <div class="d-flex justify-content-between font-13 mb-1"><span>Vat(15%): {{ Cart::tax() }}</span></div>
                            <hr class="bg-white opacity-20 my-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="m-0 fw-bold">Grand Total:</h6>
                                <h4 class="m-0 fw-bolder">{{ Cart::total() }}</h4>
                            </div>
                        </div>

                        <!-- কাস্টমার ফর্ম -->
                        <form id="myForm" method="post" action="{{ url('/create-invoice') }}">
                            @csrf
                            <div class="form-group mb-2">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold mb-0">Select Customer</label>
                                    <a href="{{ route('add.customer') }}" class="btn btn-outline-primary btn-xs py-0 px-2 font-11 rounded-pill">Add Customer</a>  
                                </div>
                                <select name="customer_id" required class="form-select border-primary shadow-none py-1" id="example-select">
                                    <option selected disabled value="">-- Select --</option>
                                    @foreach($customer as $cus)
                                        <option value="{{ $cus->id }}">{{ $cus->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-grid"><button type="submit" class="btn btn-primary py-1 fw-bold">Create Invoice</button></div>
                        </form>

                    </div>                                 
                </div> 
            </div> 

            <!-- ডান পাশ: প্রোডাক্ট লিস্ট টেবিল -->
            <div class="col-lg-6 col-12 mb-3">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-2"> 
                        
                        <!-- প্রোডাক্ট টেবিল কন্টেইনার (ফিক্সড লেআউট ও ওভারফ্লো লক) -->
                        <div class="table-responsive" style="max-height: 460px; overflow-y: auto; width: 100%;">
                            <table class="table table-hover table-sm align-middle mb-0" style="width: 100%; table-layout: fixed;">
                                <colgroup>
                                    <col style="width: 12%;">
                                    <col style="width: 18%;">
                                    <col style="width: 55%;">
                                    <col style="width: 15%;">
                                </colgroup>
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th>Sl</th>
                                        <th>Image</th>
                                        <th>Name</th> 
                                        <th class="text-center">Add</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($product as $key=> $item)
                                    <tr>
                                        <td><span class="text-muted small">{{ $key+1 }}</span></td>
                                        <td><img src="{{ asset($item->product_image) }}" class="rounded" style="width:35px; height: 30px; object-fit: cover;"></td>
                                        <td class="text-dark fw-semibold text-truncate" title="{{ $item->product_name }}">{{ $item->product_name }}</td>
                                        <td class="text-center">
                                            <form method="post" action="{{ url('/add-cart') }}" class="m-0">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $item->id }}">
                                                <input type="hidden" name="name" value="{{ $item->product_name }}">
                                                <input type="hidden" name="qty" value="1">
                                                <input type="hidden" name="price" value="{{ $item->selling_price }}">
                                                <button type="submit" class="btn btn-sm p-0 border-0 text-primary"><i class="fas fa-plus-square font-20"></i></button> 
                                            </form>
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

<!-- ভ্যালিডেশন স্ক্রিপ্ট লজিক -->
<script type="text/javascript">
    $(document).ready(function (){
        $('#myForm').validate({
            rules: { customer_id: { required : true } },
            messages :{ customer_id: { required : 'Please Select Customer' } },
            errorElement : 'span', 
            errorPlacement: function (error,element) {
                error.addClass('invalid-feedback d-block small mt-1');
                element.closest('.form-group').append(error);
            },
            highlight : function(element){ $(element).addClass('is-invalid'); },
            unhighlight : function(element){ $(element).removeClass('is-invalid'); }
        });
    });
</script>
@endsection

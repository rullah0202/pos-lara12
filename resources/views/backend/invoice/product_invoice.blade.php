@extends('admin_dashboard')
@section('admin')
<div class="content"><div class="container-fluid">
    <div class="row d-print-none"><div class="col-12"><div class="page-title-box"><div class="page-title-right"><ol class="breadcrumb m-0"><li class="breadcrumb-item"><a href="javascript:void(0);">Customer Invoice</a></li></ol></div><h4 class="page-title">Customer Invoice</h4></div></div></div>     
    <div class="row"><div class="col-12"><div class="card shadow-sm border-0"><div class="card-body p-4">
        <div class="row align-items-center pb-3 border-bottom mb-4">
            <div class="col-6 text-end"><h4 class="m-0 d-print-none fw-bold text-uppercase text-muted" style="letter-spacing:1px;">Invoice</h4></div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6 col-sm-12 mb-3"><p class="fs-15 mb-2"><b>Hello, {{ $customer->name }}</b></p><h5 class="text-muted text-uppercase fs-12 fw-bold mb-1">Billing Address</h5><address class="text-muted lh-base mb-0">{{ $customer->address }} - {{ $customer->city }}<br><span class="text-dark fw-medium">Shop Name:</span> {{ $customer->shopname }}<br><span class="text-dark fw-medium">Phone:</span> {{ $customer->phone }}<br><span class="text-dark fw-medium">Email:</span> {{ $customer->email }}</address></div>
            <div class="col-md-4 offset-md-2 col-sm-12 text-md-end"><h5 class="text-muted text-uppercase fs-12 fw-bold mb-1">Invoice Details</h5><p class="text-muted mb-0"><strong>Order Date :</strong> <span class="text-dark">{{ date("Y/m/d") }}</span><br><strong>Order Status :</strong> <span class="badge bg-danger px-2 py-1">Unpaid</span><br><strong>Invoice No. :</strong> <span class="text-dark fw-semibold">000028</span></p></div>
        </div>
        <div class="table-responsive shadow-sm rounded border mb-4">
            <table class="table table-centered table-hover m-0" data-bs-theme="light">
                <thead class="table-light">
                    <tr>
                        <th style="width:5%" class="text-center text-dark">#</th>
                        <th class="text-dark">Item Description</th>
                        <th style="width:12%" class="text-center text-dark">Qty</th>
                        <th style="width:15%" class="text-end text-dark">Unit Cost</th>
                        <th style="width:15%" class="text-end text-dark">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $sl = 1; @endphp
                    @foreach($contents as $key => $item)
                    <tr class="">
                        <td class="text-center text-secondary fw-medium">{{ $sl++ }}</td>
                        <td><span class="text-dark fw-bold">{{ $item->name }}</span></td>
                        <td class="text-center fw-semibold text-dark">{{ $item->qty }}</td>
                        <td class="text-end text-secondary">${{ number_format($item->price, 2) }}</td>
                        <td class="text-end fw-bold text-dark">${{ number_format($item->price * $item->qty, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="row pt-2">
            <div class="col-sm-6 mb-3"><h6 class="text-muted text-uppercase fs-12 fw-bold mb-1">Notes:</h6><p class="text-muted small mb-0">Thank you for your business. Please review the items and complete payment.</p></div>
            <div class="col-sm-5 offset-sm-1"><div class="bg-light p-3 rounded border shadow-sm">
                <div class="d-flex justify-content-between mb-2"><span class="text-muted fw-medium">Sub-total:</span><span class="fw-bold text-dark">${{ Cart::subtotal() }}</span></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted fw-medium">Vat (21%):</span><span class="fw-bold text-dark">${{ Cart::tax() }}</span></div>
                <hr class="my-2 border-secondary border-opacity-25"><div class="d-flex justify-content-between align-items-center"><h5 class="m-0 fw-bold text-dark text-uppercase fs-13">Grand Total:</h5><h3 class="m-0 fw-bold text-primary">${{ Cart::total() }} USD</h3></div>
            </div></div>
        </div>
        <div class="text-end mt-4 d-print-none">
            <a href="javascript:window.print()" class="btn btn-outline-secondary waves-effect me-1"><i class="mdi mdi-printer me-1"></i> Print</a>
            <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#signup-modal"><i class="mdi mdi-check-all me-1"></i> Create Invoice</button> 
        </div>
    </div></div></div></div>
</div></div>
<div id="signup-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content shadow-lg border-0">
    <div class="modal-header bg-primary text-white py-3"><h5 class="modal-title text-white">Invoice Of {{ $customer->name }}</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
    <div class="modal-body p-4"> 
        <div class="text-center mb-4"><p class="text-muted mb-1 text-uppercase fs-12 fw-semibold">Total Payable Amount</p><h2 class="text-primary fw-bold">${{ Cart::total() }}</h2></div>
        <form class="px-1" method="post" action="{{ url('/final-invoice') }}">
            @csrf
            <div class="mb-3"><label class="form-label fw-semibold text-dark">Payment Method</label><select name="payment_status" class="form-select shadow-sm" required><option selected disabled value="">Select Payment Method</option><option value="HandCash">Hand Cash</option><option value="Cheque">Cheque</option><option value="Due">Due</option></select></div>
            <div class="mb-4"><label class="form-label fw-semibold text-dark">Pay Now</label><div class="input-group shadow-sm"><span class="input-group-text bg-light">$</span><input class="form-control" type="number" step="0.01" name="pay" placeholder="0.00" required></div></div>
            <input type="hidden" name="customer_id" value="{{ $customer->id }}"><input type="hidden" name="order_date" value="{{ date('d-m-y') }}"><input type="hidden" name="order_status" value="pending"><input type="hidden" name="total_products" value="{{ Cart::count() }}"><input type="hidden" name="sub_total" value="{{ Cart::subtotal() }}"><input type="hidden" name="vat" value="{{ Cart::tax() }}"><input type="hidden" name="total" value="{{ Cart::total() }}"> 
            <div class="d-grid text-center"><button class="btn btn-primary btn-lg fw-bold shadow-sm" type="submit">Complete Order</button></div>
        </form>
    </div>
</div></div></div>
@endsection

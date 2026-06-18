@extends('admin_dashboard')
@section('admin')
<!-- jQuery Core -->
<script src="https://googleapis.com"></script>

<!-- প্রিন্ট করার জন্য নিখুঁত CSS স্টাইল -->
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #printArea, #printArea * {
            visibility: visible;
        }
        #printArea {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        .barcode-sticker {
            page-break-inside: avoid;
            margin-bottom: 20px;
        }
    }
    /* স্ক্রিনে এবং প্রিন্টে স্টিকারগুলোর গ্রিড ডিজাইন */
    .sticker-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }
    .barcode-sticker {
        border: 1px dashed #ccc;
        padding: 15px;
        text-align: center;
        background: #fff;
        width: 210px;
        display: inline-block;
    }
    /* SVG বারকোডটি যাতে বক্সের বাইরে না যায় */
    .barcode-svg-wrapper svg {
        width: 100% !important;
        height: 50px !important;
    }
</style>

<div class="content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item">
                                <a class="btn btn-primary rounded-pill waves-effect waves-light" href="{{ route('all.product') }}">Back</a>
                            </li>
                        </ol>
                    </div>
                    <h4 class="page-title">Generate Multiple Barcodes</h4>
                </div>
            </div>
        </div>     
        <!-- end page title -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        
                        <!-- স্টিকার সংখ্যা ইনপুট করার ফরম -->
                        <div class="row mb-4 align-items-end">
                            <div class="col-md-4">
                                <label for="quantity" class="form-label font-weight-bold">How many barcode stickers do you want?</label>
                                <input type="number" id="quantity" class="form-control" value="12" min="1" max="100">
                            </div>
                            <div class="col-md-4">
                                <button onclick="generateAndPrint()" class="btn btn-danger waves-effect waves-light">
                                    <i class="mdi mdi-printer"></i> Generate & Print Barcodes
                                </button>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-4 text-uppercase"><i class="mdi mdi-barcode-scan me-1"></i> Preview Area</h5>

                        <!-- এই অংশটি প্রিন্ট হবে -->
                        <div id="printArea">
                            <div class="sticker-grid" id="barcodeContainer">
                                <!-- জাভাস্ক্রিপ্ট দিয়ে এখানে লুপ চালিয়ে বারকোড বসানো হবে -->
                            </div>
                        </div>

                    </div>
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div> <!-- end row-->

    </div> <!-- container -->
</div> <!-- content -->

@php
    // HTML এর পরিবর্তে SVG জেনারেটর ব্যবহার করা হলো (এটি জাভাস্ক্রিপ্টে একদম নিখুঁত কাজ করে)
    $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
    $barcodeSvg = $generator->getBarcode($product->product_code, $generator::TYPE_CODE_128, 2, 50);
    $productCode = $product->product_code;
    $productName = $product->product_name ?? '';
@endphp

<!-- জাভাস্ক্রিপ্ট লজিক -->
<script type="text/javascript">
    // পিএইচপি থেকে SVG স্ট্রিনং এবং ডাটা নেওয়া হলো
    var barcodeSvg = `{!! $barcodeSvg !!}`;
    var productCode = "{{ $productCode }}";
    var productName = "{{ $productName }}";

    // পেজ লোড হওয়ার সাথে সাথে ডিফল্ট ১২টি বারকোড দেখাবে
    $(document).ready(function() {
        renderBarcodes(12);
    });

    // নির্দিষ্ট সংখ্যক বারকোড তৈরি করার ফাংশন
    function renderBarcodes(qty) {
        var container = $('#barcodeContainer');
        container.empty(); // আগেরগুলো ক্লিয়ার করা

        for (var i = 0; i < qty; i++) {
            var sticker = `
                <div class="barcode-sticker">
                    <div style="font-size: 11px; font-weight: bold; margin-bottom: 5px; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">
                        ${productName}
                    </div>
                    <div class="barcode-svg-wrapper" style="margin-bottom: 5px; display: block;">
                        ${barcodeSvg}
                    </div>
                    <div style="font-size: 11px; letter-spacing: 2px; font-weight: bold;">
                        ${productCode}
                    </div>
                </div>
            `;
            container.append(sticker);
        }
    }

    // বাটন ক্লিক করলে জেনারেট করে প্রিন্ট দেওয়ার ফাংশন
    function generateAndPrint() {
        var qty = $('#quantity').val();
        
        if(qty < 1) {
            alert('Please enter a valid quantity.');
            return;
        }

        // ১. প্রথমে ইউজার যতটি চেয়েছে ততটি বারকোড রেন্ডার হবে
        renderBarcodes(qty);

        // ২. পিডিএফ ফাইলের নাম যা দিতে চান (এখানে প্রোডাক্টের কোড ও নাম দেওয়া হয়েছে)
        var originalTitle = document.title;
        document.title = "Barcode_" + productCode + "_" + productName.replace(/[^a-zA-Z0-9]/g, "_");

        // ৩. ব্রাউজারকে রেন্ডার করার সময় দিয়ে প্রিন্ট উইন্ডো চালু করা
        setTimeout(function() {
            window.print();
            
            // ৪. প্রিন্ট উইন্ডো বন্ধ হওয়ার পর আবার আগের টাইটেল ফিরিয়ে আনা
            document.title = originalTitle;
        }, 300);
    }

</script>

</script>
@endsection

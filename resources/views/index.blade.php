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
                                        <form class="d-flex align-items-center mb-3">
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control border-0" id="dash-daterange">
                                                <span class="input-group-text bg-blue border-blue text-white">
                                                    <i class="mdi mdi-calendar-range"></i>
                                                </span>
                                            </div>
                                            <a href="javascript: void(0);" class="btn btn-blue btn-sm ms-2">
                                                <i class="mdi mdi-autorenew"></i>
                                            </a>
                                            <a href="javascript: void(0);" class="btn btn-blue btn-sm ms-1">
                                                <i class="mdi mdi-filter-variant"></i>
                                            </a>
                                        </form>
                                    </div>
                                    <h4 class="page-title">Dashboard</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title --> 

<div class="row">
<!-- Card 1: Total Paid -->
<div class="col-md-6 col-xl-3">
    <div class="widget-rounded-circle card">
        <div class="card-body">
            <div class="row">
                <div class="col-6">
                    <!-- ডলা চিহ্নযুক্ত ওয়ালেট বা পেমেন্ট আইকন -->
                    <div class="avatar-lg rounded-circle bg-primary border-primary border shadow">
                        <i class="fe-dollar-sign font-22 avatar-title text-white"></i>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-end">
                        <h3 class="text-dark mt-1">$<span data-plugin="counterup">{{ number_format($totalPaid, 2) ?? '0.00' }}</span></h3>
                        <p class="text-muted mb-1 text-truncate">Total Paid </p>
                    </div>
                </div>
            </div> <!-- end row-->
        </div>
    </div> <!-- end widget-rounded-circle-->
</div> <!-- end col-->

<!-- Card 2: Total Due -->
<div class="col-md-6 col-xl-3">
    <div class="widget-rounded-circle card">
        <div class="card-body">
            <div class="row">
                <div class="col-6">
                    <!-- ডিউ বা বকেয়া বোঝাতে ক্রেডিট কার্ড/টাকা কাটার অ্যালার্ট আইকন -->
                    <div class="avatar-lg rounded-circle bg-success border-success border shadow">
                        <i class="fe-credit-card font-22 avatar-title text-white"></i>
                    </div>
                </div>
                <div class="col-6">
                      <div class="text-end">
                        <h3 class="text-dark mt-1">$<span data-plugin="counterup">{{ $totalDue ?? '0.00' }}</span></h3>
                        <p class="text-muted mb-1 text-truncate">Total Due </p>
                    </div>
                </div>
            </div> <!-- end row-->
        </div>
    </div> <!-- end widget-rounded-circle-->
</div> <!-- end col-->

<!-- Card 3: Complete Order -->
<div class="col-md-6 col-xl-3">
    <div class="widget-rounded-circle card">
        <div class="card-body">
            <div class="row">
                <div class="col-6">
                    <!-- কমপ্লিট বা সফল অর্ডার বোঝাতে শপিং ব্যাগ ও টিক চিহ্ন আইকন -->
                    <div class="avatar-lg rounded-circle bg-info border-info border shadow">
                        <i class="fe-shopping-bag font-22 avatar-title text-white"></i>
                    </div>
                </div>
                <div class="col-6">
                   <div class="text-end">
                        <h3 class="text-dark mt-1"> <span data-plugin="counterup">{{ $completeOrders ?? '0' }}</span></h3>
                        <p class="text-muted mb-1 text-truncate">Complete Order </p>
                    </div>
                </div>
            </div> <!-- end row-->
        </div>
    </div> <!-- end widget-rounded-circle-->
</div> <!-- end col-->

<!-- Card 4: Pending Order -->
<div class="col-md-6 col-xl-3">
    <div class="widget-rounded-circle card">
        <div class="card-body">
            <div class="row">
                <div class="col-6">
                    <!-- পেন্ডিং বা অপেক্ষমাণ অর্ডার বোঝাতে ঘড়ি/টাইমার আইকন -->
                    <div class="avatar-lg rounded-circle bg-warning border-warning border shadow">
                        <i class="fe-clock font-22 avatar-title text-white"></i>
                    </div>
                </div>
                <div class="col-6">
                   <div class="text-end">
                        <h3 class="text-dark mt-1"> <span data-plugin="counterup">{{ $pendingOrders ?? '0' }}</span></h3>
                        <p class="text-muted mb-1 text-truncate">Pending Order </p>
                    </div>
                </div>
            </div> <!-- end row-->
        </div>
    </div> <!-- end widget-rounded-circle-->
</div> <!-- end col-->
</div>
                        <!-- end row-->
                        
                    </div> <!-- container -->

                </div> <!-- content -->
@endsection

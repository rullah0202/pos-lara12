@extends('admin_dashboard')
@section('admin')

<div class="content">
    <!-- Start Content-->
    <div class="container-fluid">
        
        <!-- Start Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li>
                                <button type="button" class="btn btn-primary rounded-pill waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#signup-modal">
                                    <i class="mdi mdi-plus-circle me-1"></i> Add Category
                                </button>
                            </li>
                        </ol>
                    </div>
                    <h4 class="page-title">All Category</h4>
                </div>
            </div>
        </div>     
        <!-- End Page Title --> 

        <!-- Category Data Table Row -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                         
                        <!-- ঠিক সাপ্লায়ার টেবিলের মতো ক্লাস এবং এলাইনমেন্ট -->
                        <table id="basic-datatable" class="table table-bordered table-striped dt-responsive nowrap w-100 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%">Sl</th>
                                    <th>Category Name</th>
                                    <th width="15%" class="text-center">Action</th>
                                </tr>
                            </thead>
                        
                            <tbody>
                                @foreach($category as $item)
                                    <tr>
                                        <!-- সাপ্লায়ার টেবিলের মতো লারাভেল স্মার্ট লুপ ইটারেটর -->
                                        <td>{{ $loop->iteration }}</td>
                                        
                                        <!-- ক্যাটাগরি নাম -->
                                        <td>{{ $item->category_name }}</td>
                                        
                                        <!-- অ্যাকশন বাটন গ্রুপিং এবং ওভাল রাউন্ডেড ডিজাইন -->
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <!-- এডিট বাটন -->
                                                <a href="{{ route('edit.category', $item->id) }}" class="btn btn-blue btn-sm rounded-pill waves-effect waves-light" title="Edit Category">
                                                    <i class="fa fa-pencil"></i> Edit
                                                </a>
                                                
                                                <!-- ডিলিট বাটন (সুইট অ্যালার্ট ট্রিগারসহ) -->
                                                <a href="{{ route('delete.category', $item->id) }}" class="btn btn-danger btn-sm rounded-pill waves-effect waves-light" id="delete" title="Delete Category">
                                                    <i class="fa fa-trash"></i> Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                    </div> <!-- end card body-->
                </div> <!-- end card -->
            </div><!-- end col-->
        </div> <!-- end row-->
        
    </div> <!-- container -->
</div> <!-- content -->

<!-- Signup modal content -->
<div id="signup-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold fs-16">Create New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body px-4 pb-4 pt-3">

                <form method="post" action="{{ route('category.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="category_name" class="form-label font-13 mb-1.5">Category Name <span class="text-danger">*</span></label>
                        <input class="form-control rounded-2 @error('category_name') is-invalid @enderror" type="text" name="category_name" id="category_name" placeholder="Add Category" required>
                        
                        @error('category_name')
                            <div class="invalid-feedback font-12 mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                        <button class="btn btn-primary rounded-pill px-4 shadow-sm" type="submit">Save Changes</button>
                    </div>

                </form>

            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

@if($errors->has('category_name'))
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById('signup-modal'));
            myModal.show();
        });
    </script>
@endif

@endsection

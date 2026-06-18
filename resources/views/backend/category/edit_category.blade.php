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
                            <li class="breadcrumb-item"><a href="{{ route('all.category') }}">All Category</a></li>
                            <li class="breadcrumb-item active">Edit Category</li>
                        </ol>
                    </div>
                    <h4 class="page-title">Edit Category</h4>
                </div>
            </div>
        </div>     
        <!-- end page title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        
                        <form method="post" action="{{ route('category.update') }}">
                            @csrf
                            
                            <!-- Hidden ID Input -->
                            <input type="hidden" name="id" value="{{ $category->id }}">

                            <h5 class="mb-4 text-uppercase">
                                <i class="mdi mdi-folder-edit-outline me-1"></i> Edit Category Info
                            </h5>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category_name" class="form-label">Category Name</label>
                                        <input type="text" name="category_name" id="category_name" 
                                               class="form-control @error('category_name') is-invalid @enderror" 
                                               value="{{ old('category_name', $category->category_name) }}" required>
                                        
                                        @error('category_name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div> <!-- end row --> 
                            
                            <div class="text-start">
                                <button type="submit" class="btn btn-success waves-effect waves-light mt-2">
                                    <i class="mdi mdi-content-save"></i> Update Category
                                </button>
                            </div>
                        </form>

                    </div> <!-- end card-body -->
                </div> <!-- end card-->
            </div> <!-- end col -->
        </div> <!-- end row-->

    </div> <!-- container -->
</div> <!-- content -->

@endsection

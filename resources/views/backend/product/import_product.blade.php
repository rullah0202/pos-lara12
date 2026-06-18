@extends('admin_dashboard')
@section('admin')
<!-- jQuery Core -->
<script src="https://googleapis.com"></script>

<!-- Toastr CSS -->
<link rel="stylesheet" type="text/css" href="https://cloudflare.com" >

<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <a href="{{ route('export') }}" class="btn btn-primary rounded-pill waves-effect waves-light">Download Xlsx</a>  
                        </ol>
                    </div>
                    <h4 class="page-title">Import Product</h4>
                </div>
            </div>
        </div>     

        <div class="row">
            <div class="col-lg-8 col-xl-12">
                <div class="card">
                    <div class="card-body">
                        <div class="tab-pane" id="settings">
                            {{-- ১. ভ্যালিডেশনের একাধিক এরর (যেমন: mimes এবং max একসাথে) দেখানোর জন্য --}}
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <h5 class="alert-heading">Import Errors found:</h5>
                                    <ul class="mb-0" style="padding-left: 20px;">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- ২. ডাটাবেজ বা ট্রাই-ক্যাচ (Try-Catch) থেকে আসা এরর দেখানোর জন্য --}}
                            @if(Session::has('message') && Session::get('alert-type') == 'error' && !$errors->any())
                                <div class="alert alert-danger">
                                    {{ Session::get('message') }}
                                </div>
                            @endif

                            {{-- ৩. সাকসেস মেসেজ দেখানোর জন্য --}}
                            @if(Session::has('message') && Session::get('alert-type') == 'success')
                                <div class="alert alert-success">
                                    {{ Session::get('message') }}
                                </div>
                            @endif
                            <form id="myForm" method="post" action="{{ route('import') }}" enctype="multipart/form-data">
                                @csrf
                     
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group mb-3">
                                            <label for="import_file" class="form-label">Xlsx file Import</label>
                                            <input type="file" name="import_file" id="import_file" class="form-control" accept=".xlsx, .xls, .csv">
                                            
                                            <!-- লারাভেল ভ্যালিডেশন এরর মেসেজ ডিসপ্লে -->
                                            @error('import_file')
                                                <span class="text-danger mt-1 d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                     
                                <div class="text-end">
                                    <button type="submit" id="submitBtn" class="btn btn-success waves-effect waves-light mt-2">
                                        <span id="btnText"><i class="mdi mdi-content-save"></i> Upload</span>
                                        <span id="btnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toastr JS -->
<script type="text/javascript" src="https://cloudflare.com"></script>

<script>
 @if(Session::has('message'))
     var type = "{{ Session::get('alert-type','info') }}"
     switch(type){
        case 'info':
            toastr.info(" {{ Session::get('message') }} ");
            break;
        case 'success':
            toastr.success(" {{ Session::get('message') }} ");
            break;
        case 'warning':
            toastr.warning(" {{ Session::get('message') }} ");
            break;
        case 'error':
            toastr.error(" {{ Session::get('message') }} ");
            break; 
     }
 @endif
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#myForm').on('submit', function (e) {
            $('.invalid-feedback').remove();
            $('#import_file').removeClass('is-invalid');

            var fileInput = document.getElementById('import_file');
            
            // ১. ফাইল সিলেক্ট না করলে ফ্রন্ট-এন্ড থেকেই আটকাবে
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault(); 
                showError('Please select an excel file.');
                return false;
            }

            var file = fileInput.files[0]; // [0] যোগ করা হয়েছে (আগের ফাইলে এটি মিসিং ছিল)
            var fileName = file.name;
            var fileExtension = fileName.split('.').pop().toLowerCase();
            var allowedExtensions = ['xlsx', 'xls', 'csv'];

            // ২. ইমেজ বা অন্য ফরম্যাট হলে ফ্রন্ট-এন্ড থেকেই আটকাবে
            if ($.inArray(fileExtension, allowedExtensions) == -1) {
                e.preventDefault(); 
                showError('Please upload only .xlsx, .xls, or .csv files.');
                return false;
            }

            // ৩. ফাইল সঠিক হলে স্পিনার চালু হবে
            $('#submitBtn').attr('disabled', true);
            $('#btnText').text('Uploading & Processing...');
            $('#btnSpinner').removeClass('d-none');
        });

        function showError(message) {
            $('#import_file').addClass('is-invalid');
            var errorSpan = '<span class="invalid-feedback" style="display:block;"><strong>' + message + '</strong></span>';
            $('#import_file').closest('.form-group').append(errorSpan);
            toastr.error(message);
        }
    });
</script>
@endsection

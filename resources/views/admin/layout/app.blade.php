<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8" />
    <title>Sapphire</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta content="Admin & Dashboard Template" name="description" />
    <meta content="" name="author" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
    <!-- App css -->
    <link href="{{ asset('assets/libs/simple-datatables/style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/mobius1-selectr/selectr.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/huebee/huebee.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/libs/vanillajs-datepicker/css/datepicker.min.css') }}" rel="stylesheet" type="text/css" />

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- Sweet Alert -->
    <link href="{{ asset('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/libs/animate.css/animate.min.css') }}" rel="stylesheet" type="text/css">

</head>

    <body id="body">

        @include('admin.partials.navbar')
        @include('admin.partials.topbar')



        <div class="page-wrapper">
        <!-- Page Content-->
        <div class="page-content-tab">

            @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: "{{ session('success') }}",
                        confirmButtonColor: '#3085d6',
                        confirmButtonText: 'OK'
                    });
                });
            </script>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Whoops!</strong> Please fix the following errors:<br><br>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

                @yield('content')


            @include('admin.partials.footer')

        </div>
            <!-- end page content -->
        </div>
        <!-- end page-wrapper -->


        <!-- bundle -->


        <!-- Javascript  -->
        <!-- vendor js -->

        <script src="{{ asset('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('assets/libs/feather-icons/feather.min.js') }}"></script>
        <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>
        <script src="{{ asset('assets/js/pages/crm-index.init.js') }}"></script>
        <script src="{{ asset('assets/libs/simple-datatables/umd/simple-datatables.js') }}"></script>
        <script src="{{ asset('assets/js/pages/datatable.init.js') }}"></script>
        <script src="{{ asset('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
        <script src="{{ asset('assets/js/pages/sweet-alert.init.js') }}"></script>

        <script src="{{ asset('assets/libs/mobius1-selectr/selectr.min.js') }}"></script>
        <script src="{{ asset('assets/libs/huebee/huebee.pkgd.min.js') }}"></script>
        <script src="{{ asset('assets/libs/vanillajs-datepicker/js/datepicker-full.min.js') }}"></script>
        <script src="{{ asset('assets/js/moment.js') }}"></script>
        <script src="{{ asset('assets/libs/imask/imask.min.js') }}"></script>
        <script src="{{ asset('assets/js/pages/forms-advanced.js') }}"></script>
        <!-- App js -->
        <script src="{{ asset('assets/js/app.js') }}"></script>
        <!-- table -->

        <!-- Javascript  -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>


        <script>
            function initEditors() {
                document.querySelectorAll('textarea').forEach(function(el) {
                    // Skip textareas that shouldn't have rich text editor
                    if (el.closest('.swal2-popup') ||
                        el.classList.contains('map-iframe-input') ||
                        el.classList.contains('no-editor') ||
                        el.classList.contains("editor-applied")) {
                        return;
                    }

                    $(el).summernote({
                        height: 200,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline']],
                            ['para', ['ul', 'ol']],
                            ['insert', ['link', 'picture']],
                            ['view', ['codeview']]
                        ]
                    });
                    el.classList.add("editor-applied"); // prevent double init
                });
            }

            document.addEventListener("DOMContentLoaded", function() {
                initEditors();

                // Re-init only for new sections
                document.addEventListener("click", function(e) {
                    if (e.target && e.target.classList.contains("add-section")) {
                        // Wait until new textarea is added to DOM
                        setTimeout(initEditors, 200);
                    }
                });
            });
            </script>

        @stack('scripts')

    </body>
    <!--end body-->
</html>

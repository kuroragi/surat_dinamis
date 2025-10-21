<!DOCTYPE html>

<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default"
    data-assets-path="assets_admin/assets/" data-template="vertical-menu-template-free">

<head>
    <meta charset="utf-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title>Admin Panel | {{ $title ?? 'Web Kelurahan' }}</title>
    @php
    $env = \App\CPU\Helpers::getEnv();
    @endphp
    @if ($env == 'production')
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif
    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('/assets/image/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('/assets/image/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('/assets/image/favicon.png') }}">
    {{--
    <link rel="manifest" href="{{ asset('/assets/image/favicons/site.html') }}"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{asset('assets_admin/assets/vendor/fonts/boxicons.css')}}" />
    <link rel='stylesheet' href='{{ asset(' assets_admin/assets/css/swal2.css') }}'>
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('assets_admin/assets/vendor/css/core.css')}}"
        class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{asset('assets_admin/assets/vendor/css/theme-default.css')}}"
        class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{asset('assets_admin/assets/css/demo.css')}}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet"
        href="{{asset('assets_admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css')}}" />

    <link rel="stylesheet" href="{{asset('assets_admin/assets/vendor/libs/apex-charts/apex-charts.css')}}" />
    <!-- Page CSS -->

    <link rel="stylesheet" href="{{asset('assets_admin/DataTables/DataTables-1.13.4/css/dataTables.bootstrap5.css')}}">
    <link rel="stylesheet" href="{{ asset('assets_admin/text_editor/summernote-bs4.css') }}">
    {{-- <script src="https://mozilla.github.io/pdf.js/build/pdf.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.5.136/pdf.min.mjs"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/4.5.136/pdf_viewer.min.css"
        integrity="sha512-dbJOtZ3VfH52HMyZ0hz6HcLVK0bESRU396ht5fz4EC6icMeT0MKSYxp6LoydBDaMUHiAGjnI9vA3hZRcCc2Fxw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" /> --}}

    @stack('styles')

    @livewireStyles

    <!-- Helpers -->
    <script src="{{asset('assets_admin/assets/vendor/js/helpers.js')}}"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{asset('assets_admin/assets/js/config.js')}}"></script>
    <style>
        .h-25px {
            height: 25px !important;
        }

        .w-25px {
            width: 25px !important;
        }

        .h-125px {
            height: 125px !important;
        }

        .w-125px {
            width: 125px !important;
        }

        .h-300px {
            height: 300px !important;
        }

        .w-500px {
            width: 500px !important;
        }

        .w-250px {
            width: 250px !important;
        }

        .h-250px {
            height: 250px !important;
        }

        .h-450px {
            height: 450px !important;
        }

        .w-450px {
            width: 450px !important;
        }

        .shadow {
            box-shadow: 0 0.5rem 1.5rem 0.5rem rgba(0, 0, 0, 0.075) !important;
        }

        .image-input:not(.image-input-empty) {
            background-image: none !important;
        }

        .image-input {
            position: relative;
            display: inline-block;
            border-radius: 0.95rem;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .image-input.image-input-outline .image-input-wrapper {
            border: 3px solid #fff;
            box-shadow: 0 0.5rem 1.5rem 0.5rem rgba(0, 0, 0, 0.075);
            ;
        }

        .image-input .image-input-wrapper {
            width: 120px;
            height: 120px;
            border-radius: 0.95rem;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .btn.btn-icon:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush) {
            border: 0;
        }

        .btn.btn-icon.btn-circle {
            border-radius: 50%;
        }

        .image-input [data-kt-image-input-action=change] {
            left: 100%;
            top: 0;
        }

        .image-input [data-kt-image-input-action] {
            cursor: pointer;
            position: absolute;
            transform: translate(-50%, -50%);
        }

        .btn.btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            height: calc(1.5em + 1.55rem + 2px);
            width: calc(1.5em + 1.55rem + 2px);
        }

        label.btn {
            margin-bottom: 0;
        }

        .btn.btn-icon i,
        .btn.btn-icon .svg-icon {
            padding: 0;
            margin: 0;
            line-height: 1;
        }

        i[class] {
            line-height: 1;
            font-size: 1rem;
            color: #a1a5b7;
        }

        .fs-7 {
            font-size: 0.95rem !important;
        }

        .bi::before,
        [class^=bi-]::before,
        [class*=" bi-"]::before {
            display: inline-block;
            font-family: bootstrap-icons !important;
            font-style: normal;
            font-weight: normal !important;
            font-variant: normal;
            text-transform: none;
            line-height: 1;
            vertical-align: -0.125em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .image-input [data-kt-image-input-action=change] input {
            width: 0 !important;
            height: 0 !important;
            overflow: hidden;
            opacity: 0;
        }

    </style>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('admin.layout_admin.component.aside')
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                @include('admin.layout_admin.component.navbar')
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->

                    <div class="container-xxl flex-grow-1 container-p-y">
                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    @include('admin.layout_admin.component.footer')
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    {{-- <div class="buy-now">
        <a href="https://themeselection.com/products/sneat-bootstrap-html-admin-template/" target="_blank"
            class="btn btn-danger btn-buy-now">Upgrade to Pro</a>
    </div> --}}

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{asset('assets_admin/assets/vendor/libs/jquery/jquery.js')}}"></script>
    <script src="{{asset('assets_admin/assets/vendor/libs/popper/popper.js')}}"></script>
    <script src="{{asset('assets_admin/assets/vendor/js/bootstrap.js')}}"></script>
    <script src="{{asset('assets_admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>

    <script src="{{asset('assets_admin/assets/vendor/js/menu.js')}}"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{asset('assets_admin/assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>
    <script src="{{ asset('assets_admin/text_editor/summernote-bs4.js') }}"></script>

    <!-- Main JS -->
    <script src="{{asset('assets_admin/assets/js/main.js')}}"></script>

    <!-- Page JS -->
    <script src="{{asset('assets_admin/assets/js/dashboards-analytics.js')}}"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>


    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.js"></script>

    <script src="{{asset('assets_admin/DataTables/DataTables-1.13.4/js/dataTables.bootstrap5.js')}}"></script>

    <script src="{{ asset('assets_admin/assets/js/custom.js') }}"></script>

    {{-- <script src="{{asset('assets_admin/DataTables/datatables.js')}}"></script> --}}

    <script src="{{ asset('assets_admin/assets/js/sweetalert2.all.min.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/37.1.0/classic/ckeditor.js"></script>


    @livewireScripts
    @stack('scripts')

</body>

</html>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>JKR Hulu Langat</title>
    <!-- Meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Inventory Management System" />
    <meta name="keywords" content="inventory, management, bootstrap, admin template">
    <meta name="author" content="Phoenixcoded" />
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Favicon icon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">
    <!-- fontawesome icon -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome/css/fontawesome-all.min.css') }}">
    <!-- animation css -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/animation/css/animate.min.css') }}">
    <!-- data tables css -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/data-tables/css/datatables.min.css') }}">
    <!-- vendor css -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">


    {{-- new --}}
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <link rel="stylesheet" href="assets/vendors/jvectormap/jquery-jvectormap.css">
    <link rel="stylesheet" href="assets/vendors/flag-icon-css/css/flag-icon.min.css">
    <link rel="stylesheet" href="assets/vendors/owl-carousel-2/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/vendors/owl-carousel-2/owl.theme.default.min.css">
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- End layout styles -->
    <link rel="shortcut icon" href="assets/images/favicon.png" />

    <!-- Include ApexCharts Library -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        .b-title {
            font-size: 10px; /* Font size */
            margin-right: 10px; /* Space between logo and title */
            display: inline-block; /* Keep it inline */
        }

    </style>

</head>

<body>
    <!-- Pre-loader start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- Pre-loader end -->

    <!-- Navigation menu start -->
    <nav class="pcoded-navbar menupos-fixed">
        <div class="navbar-wrapper">
            <div class="navbar-brand header-logo">
                <a href="{{ route('dashboard') }}" class="b-brand">
                    <span class="b-title">JKR Hulu Langat</span>
                    <img src="{{ asset('assets/images/logo-jkr.png') }}" alt="..."
                        class="img-fluid bd-placeholder-img bd-placeholder-img-lg" style="width: 70px; height: auto;">

                </a>
            </div>
            <div class="navbar-content scroll-div">
                <ul class="nav pcoded-inner-navbar">
                    <li class="nav-item pcoded-menu-caption">
                        <!-- <label>Navigation</label> -->
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}" class="nav-link"><span class="pcoded-micon"><i
                                    class="feather icon-map-pin"></i></span><span
                                class="pcoded-mtext">Dashboard</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('suratPermohonan.index') }}" class="nav-link"><span class="pcoded-micon"><i
                                    class="bi bi-envelope-paper"></i></span><span
                                class="pcoded-mtext">Pengurusan Surat Permohonan</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('permohonanProjek.index') }}" class="nav-link"><span class="pcoded-micon"><i
                                    class="bi bi-folder-plus"></i></span><span
                                class="pcoded-mtext">Pengurusan Projek</span></a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('kelulusan.index') }}" class="nav-link"><span class="pcoded-micon"><i
                                    class="bi bi-check-square"></i></span><span
                                class="pcoded-mtext">Kelulusan Pegawai</span></a>
                    </li>
                    <!-- <li class="nav-item pcoded-hasmenu">
                        <a href="#!" class="nav-link"><span class="pcoded-micon"><i
                                    class="feather icon-map-pin"></i></span><span
                                class="pcoded-mtext">Laporan</span></a>
                        <ul class="pcoded-submenu">
                            <li><a href="{{ route('report.index') }}" class="">Laporan Bulanan</a></li>
                        </ul>
                    </li> -->
                    <li>

                    </li>
                    <!-- <li class="nav-item pcoded-hasmenu">
                        <a href="#!" class="nav-link"><span class="pcoded-micon"><i
                                    class="feather icon-map-pin"></i></span><span
                                class="pcoded-mtext">Parameter</span></a>
                        <ul class="pcoded-submenu">
                            <li><a href="{{ route('report.index') }}" class="">Akta</a></li>
                            <li><a href="{{ route('report.index') }}" class="">Kesalahan</a></li>
                        </ul>
                    </li> -->
                    <li class="nav-item pcoded-hasmenu">
                        <a href="#!" class="nav-link"><span class="pcoded-micon"><i
                                    class="feather icon-map-pin"></i></span><span
                                class="pcoded-mtext">Pengguna Sistem</span></a>
                        <ul class="pcoded-submenu">
                            <li><a href="{{ route('user.index') }}" class="">Pengurusan Pengguna</a></li>
                            <li><a href="{{ route('auditLog.index') }}" class="">Log Audit</a></li>
                            <li><a href="{{ route('role.index') }}">Peranan</a></li>
                            <li><a href="{{ route('permission.index') }}">Kebenaran</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Navigation menu end -->

    <!-- Header start -->
    <header class="navbar pcoded-header navbar-expand-lg navbar-light headerpos-fixed">
        <div class="m-header">
            <a class="mobile-menu" id="mobile-collapse1" href="#!"><span></span></a>
            <a href="{{ route('dashboard') }}" class="b-brand">
                <div class="b-bg">
                    I
                </div>
                <span class="b-title">JKR Hulu Langat1311</span>
            </a>
        </div>
        <a class="mobile-menu" id="mobile-header" href="#!">
            <i class="feather icon-more-horizontal"></i>
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav mr-auto">
                <li>
                    <!-- Breadcrumb start -->
                    <!-- Breadcrumb end -->
                </li>
            </ul>
            <!-- <ul class="navbar-nav ml-auto">
                <li>
                    <div class="dropdown drp-user">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                            <i class="icon feather icon-settings"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right profile-notification">
                            <div class="pro-head">
                                <img src="{{ asset('assets/images/user/avatar-1.jpg') }}" class="img-radius"
                                    alt="User-Profile-Image">
                                <span>{{ Auth::user()->name }}</span>
                            </div>
                            <ul class="pro-body">
                                <li><a href="{{ route('logout') }}" class="dropdown-item"><i
                                            class="feather icon-log-out"></i> Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </li>
            </ul> -->
            <ul class="navbar-nav ml-auto">
                <li>
                    <div class="dropdown drp-user">
                        <a href="#" class="d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="{{ asset('assets/images/user/avatar-1.jpg') }}" class="img-radius" alt="User-Profile-Image" width="30" height="30">
                            <span class="ml-2">{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                            <a href="#" class="dropdown-item"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="feather icon-log-out"></i> Logout
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </header>
    <!-- Header end -->

    <main class="py-4">
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Vendor JS -->
    <script src="{{ asset('assets/js/vendor-all.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/pcoded.min.js') }}"></script>
    <!-- DataTables JS -->
    <script src="{{ asset('assets/plugins/data-tables/js/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/data-basic-custom.js') }}"></script>
    <!-- App JS -->
    <script src="{{ asset('js/app.js') }}" defer></script>
    <!-- SweetAlert JS -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // Initialize dropdown functionality
            $('.dropdown').on('click', function(e) {
                e.stopPropagation(); // Prevent event bubbling
                $(this).find('.dropdown-menu').toggleClass('show');
            });

            // Close dropdown when clicking outside
            $(document).on('click', function() {
                $('.dropdown-menu').removeClass('show');
            });
        });
    </script>

    <!-- Script to hide loader -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var loaderBg = document.querySelector('.loader-bg');
            if (loaderBg) {
                loaderBg.style.display = 'none';
            }
        });

        $(document).ready(function() {
            // Ensure dropdown works
            $('.dropdown-toggle').dropdown();
        });
    </script>
</body>

</html>

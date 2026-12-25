<!DOCTYPE html>
<html lang="ms">

<head>
    <title>e-Kehadiran JPICT KDN (e-JPICT)</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Sistem Pengurusan Kehadiran Mesyuarat JPICT Kementerian Dalam Negeri">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{ asset('assets/images/favicon.ico') }}" type="image/x-icon">

    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/animation/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/data-tables/css/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0b2447;
            --navy-2: #123763;
            --navy-3: #1c4a8c;
            --gold: #c8a44d;
            --gold-dark: #a8862f;
            --gold-soft: #f7f0dd;
            --primary: #0b2447;
            --primary-light: #eaf0f9;
            --primary-dark: #071733;
            --secondary: #5f6b7d;
            --success: #1f8a5a;
            --warning: #d99a06;
            --danger: #c0392b;
            --info: #2a7de1;
            --dark: #1d2733;
            --light: #f7f9fc;
            --border: #e3e9f2;
            --radius: 0.75rem;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / .05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / .1), 0 1px 2px -1px rgb(0 0 0 / .1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / .1), 0 2px 4px -2px rgb(0 0 0 / .1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / .1), 0 4px 6px -4px rgb(0 0 0 / .1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, 'Segoe UI', sans-serif;
            background-color: #f2f5fa;
            color: var(--dark);
            font-size: 0.875rem;
            line-height: 1.5;
        }

        /* Loader */
        .loader-bg { position: fixed; inset: 0; background: #fff; z-index: 9999; display: flex; align-items: center; justify-content: center; transition: opacity .3s ease; }
        .loader-track { width: 200px; height: 3px; background: var(--border); border-radius: 3px; overflow: hidden; }
        .loader-fill { width: 40%; height: 100%; background: linear-gradient(90deg, var(--navy), var(--gold)); border-radius: 3px; animation: loader 1.5s ease-in-out infinite; }
        @keyframes loader { 0% { transform: translateX(-100%); } 100% { transform: translateX(350%); } }

        /* Sidebar - navy korporat */
        .pcoded-navbar {
            background: linear-gradient(180deg, var(--navy) 0%, var(--navy-2) 100%) !important;
            width: 270px;
            box-shadow: var(--shadow-lg);
        }
        .pcoded-navbar .navbar-brand { display: flex !important; align-items: center; padding: 16px 18px; min-height: 70px; border-bottom: 1px solid rgba(200,164,77,.35); }
        .branding-text { display: flex; flex-direction: column; justify-content: center; margin-left: 10px; }
        .branding-text .main-title { font-size: 11px; font-weight: 700; color: #fff; line-height: 1.3; letter-spacing: .5px; white-space: nowrap; }
        .branding-text .sub-title { font-size: 10px; font-weight: 500; color: var(--gold); line-height: 1.3; white-space: nowrap; }

        .pcoded-navbar .pcoded-inner-navbar > li > a {
            padding: 10px 20px; border-radius: .5rem; margin: 2px 12px; transition: all .2s ease;
            color: #cfd8e6; font-weight: 500; font-size: .8125rem; display: flex; align-items: center;
        }
        .pcoded-navbar .pcoded-inner-navbar > li > a:hover { background: rgba(255,255,255,.08); color: #fff; }
        .pcoded-navbar .pcoded-inner-navbar > li.active > a,
        .pcoded-navbar .pcoded-inner-navbar > li.active-page > a {
            background: var(--gold); color: var(--navy); font-weight: 600; box-shadow: 0 4px 12px rgba(200,164,77,.35);
        }
        .pcoded-navbar .pcoded-micon { font-size: 1rem; margin-right: 10px; width: 20px; display: inline-flex; align-items: center; justify-content: center; }
        .pcoded-navbar .pcoded-mtext { font-size: .8125rem; }

        .menu-caption { padding: 14px 24px 6px; font-size: .65rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: var(--gold); }

        .pcoded-navbar .pcoded-submenu { background: rgba(0,0,0,.22); border-radius: .5rem; margin: 4px 12px; padding: 6px 0; list-style: none; }
        .pcoded-navbar .pcoded-submenu a { padding: 8px 20px 8px 44px; font-size: .78rem; color: #b9c4d6; transition: all .2s ease; display: block; text-decoration: none; }
        .pcoded-navbar .pcoded-submenu a:hover { color: var(--gold); }

        /* Header - putih dengan garis emas */
        .pcoded-header {
            background: #fff !important; box-shadow: var(--shadow-sm); border-bottom: 3px solid var(--gold);
            height: 70px !important; display: flex !important; align-items: center; padding: 0;
            position: fixed; top: 0; z-index: 1026;
        }
        .pcoded-header .navbar-collapse,
        .pcoded-header .collapse.navbar-collapse { display: flex !important; align-items: center; flex: 1; height: 70px; }
        .pcoded-header .m-header { height: 70px; display: flex; align-items: center; padding: 0 16px; }
        .pcoded-header .page-title { font-size: .9375rem; font-weight: 700; color: var(--navy); line-height: 1.3; }
        .pcoded-header .page-sub { font-size: .68rem; color: var(--secondary); line-height: 1.3; }

        .pcoded-header .dropdown .dropdown-menu {
            border: 1px solid var(--border); border-radius: var(--radius); box-shadow: var(--shadow-lg); padding: .5rem; margin-top: 8px;
        }
        .pcoded-header .dropdown-item { border-radius: .5rem; padding: .5rem 1rem; font-size: .8125rem; color: var(--dark); }
        .pcoded-header .dropdown-item:hover { background: var(--primary-light); color: var(--navy); }

        .badge-role {
            background: var(--gold-soft); color: var(--gold-dark); border: 1px solid var(--gold);
            font-weight: 600; font-size: .7rem; padding: .35em .75em; border-radius: 10rem; letter-spacing: .02em;
        }

        /* Kandungan */
        .pcoded-main-container { padding: 24px; }

        /* Kad */
        .card { background: #fff; border: none !important; border-radius: var(--radius) !important; box-shadow: var(--shadow) !important; overflow: hidden; }
        .card:hover { box-shadow: var(--shadow-md) !important; }
        .card-header { background: #fff !important; border-bottom: 1px solid var(--border) !important; padding: 1rem 1.25rem !important; font-weight: 600; display: flex; align-items: center; justify-content: space-between; gap: .5rem; }
        .card-body { padding: 1.25rem; }
        .card-title { font-size: .9375rem; font-weight: 600; color: var(--navy); margin: 0; }

        .card-accent-top { border-top: 3px solid var(--gold) !important; }
        .card-accent-navy { border-top: 3px solid var(--navy) !important; }

        /* Butang */
        .btn { border-radius: .5rem; font-weight: 500; font-size: .8125rem; padding: .5rem 1rem; transition: all .2s ease; border: none; }
        .btn-primary { background: var(--navy); color: #fff; box-shadow: 0 2px 4px rgba(11,36,71,.25); }
        .btn-primary:hover { background: var(--navy-3); transform: translateY(-1px); }
        .btn-gold { background: var(--gold); color: var(--navy); font-weight: 600; }
        .btn-gold:hover { background: var(--gold-dark); color: #fff; }
        .btn-outline-navy { background: #fff; color: var(--navy); border: 1px solid var(--navy); }
        .btn-outline-navy:hover { background: var(--navy); color: #fff; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-warning { background: var(--warning); color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-secondary { background: #e6ebf3; color: var(--dark); }
        .btn-secondary:hover { background: #d5dde9; }
        .btn-sm { padding: .375rem .75rem; font-size: .75rem; }

        /* Jadual */
        .table { border-collapse: collapse; width: 100%; font-size: .8125rem; }
        .table thead th { background: var(--navy); color: #fff; padding: .7rem 1rem; font-weight: 600; font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; white-space: nowrap; }
        .table tbody td { padding: .7rem 1rem; vertical-align: middle; border-bottom: 1px solid #eef2f8; color: var(--dark); }
        .table-hover tbody tr:hover { background: var(--gold-soft); }

        /* Badge status kehadiran */
        .badge { font-weight: 600; font-size: .7rem; padding: .35em .75em; border-radius: 10rem; }
        .badge-hadir { background: #e6f5ec; color: #14532d; border: 1px solid #b7e0c6; }
        .badge-online { background: #e7f0fd; color: #1e3a8a; border: 1px solid #bfd6fa; }
        .badge-wakil { background: #fdf3e2; color: #7c5a10; border: 1px solid #f3ddb0; }
        .badge-tidak { background: #fdeaea; color: #7f1d1d; border: 1px solid #f5c6c6; }
        .badge-belum { background: #eef0f4; color: #475569; border: 1px solid #d7dde7; }

        /* Borang */
        .form-control, .form-select { border: 1px solid var(--border); border-radius: .5rem; padding: .5rem .875rem; font-size: .8125rem; color: var(--dark); width: 100%; background: #fff; }
        .form-control:focus { border-color: var(--navy-3); box-shadow: 0 0 0 3px rgba(28,74,140,.12); outline: none; }
        .form-control[readonly] { background: #f6f8fc; color: #3c4a5f; }
        .form-label { font-weight: 500; font-size: .78rem; color: var(--secondary); margin-bottom: .375rem; display: block; }
        .info-grid dt { font-size: .72rem; text-transform: uppercase; letter-spacing: .05em; color: var(--secondary); font-weight: 600; }
        .info-grid dd { font-size: .875rem; color: var(--dark); font-weight: 500; margin-bottom: .6rem; }

        /* Notis & alert */
        .alert { border: none; border-radius: var(--radius); font-size: .8125rem; padding: .875rem 1.25rem; }
        .alert-success { background: #e9f7ef; color: #14532d; border-left: 4px solid var(--success); }
        .alert-info { background: var(--gold-soft); color: #7c5a10; border-left: 4px solid var(--gold); }
        .alert-danger { background: #fdecec; color: #7f1d1d; border-left: 4px solid var(--danger); }

        .text-primary { color: var(--navy) !important; }
        .text-gold { color: var(--gold-dark) !important; }
        .text-success { color: var(--success) !important; }
        .text-danger { color: var(--danger) !important; }
        .text-muted-sm { color: var(--secondary); font-size: .75rem; }

        /* Select2 supaya serasi tema */
        .select2-container .select2-selection--single { height: 38px; border: 1px solid var(--border) !important; border-radius: .5rem; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 36px; font-size: .8125rem; color: var(--dark); padding-left: 10px; }
        .select2-container--default .select2-results__option--highlighted[aria-selected] { background: var(--navy); }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c3cddd; border-radius: 3px; }

        /* Header page title positioning */
        .navbar-nav .page-title-block { display: flex; flex-direction: column; justify-content: center; padding: 0 16px; }
        .navbar-nav .page-title-block .page-title { font-size: 1rem; font-weight: 700; color: var(--navy); line-height: 1.3; }
        .navbar-nav .page-title-block .page-sub { font-size: .68rem; color: var(--secondary); line-height: 1.3; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 420px; }

        /* Override template main-container padding untuk headerpos-fixed */
        .pcoded-header.headerpos-fixed ~ .pcoded-main-container { padding-top: 80px !important; }
        @media (max-width: 991px) {
            .pcoded-header.headerpos-fixed ~ .pcoded-main-container { padding-top: 150px !important; }
        }

        /* Responsive sidebar */
        @media (max-width: 991px) { .pcoded-main-container { padding: 16px; } }
    </style>
</head>

<body>
    <div class="loader-bg">
        <div class="loader-track"><div class="loader-fill"></div></div>
    </div>

    @php
        $peranan = session('peranan', 'urussetia');
        $namaPengguna = session('nama', 'Pengguna e-JPICT');
        $akses = \App\Helpers\AccessHelper::aksesPeranan($peranan);
        $routeSekarang = request()->route()->getName() ?? '';
    @endphp

    <!-- Sidebar -->
    <nav class="pcoded-navbar menupos-fixed">
        <div class="navbar-wrapper">
            <div class="navbar-brand header-logo">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center text-decoration-none">
                    <img src="{{ asset('assets/images/jata-negara.svg') }}" alt="Jata Negara" style="max-height: 40px; width: auto;">
                    <img src="{{ asset('assets/images/kdn-logo.svg') }}" alt="Logo KDN" class="ml-1" style="max-height: 40px; width: auto;">
                    <div class="branding-text">
                        <span class="main-title">e-KEHADIRAN JPICT</span>
                        <span class="sub-title">Kementerian Dalam Negeri</span>
                    </div>
                </a>
            </div>

            <div class="navbar-content scroll-div">
                <ul class="nav pcoded-inner-navbar">
                    <li class="nav-item pcoded-menu-caption"></li>

                    @if (in_array('dashboard', $akses))
                    <li class="{{ str_starts_with($routeSekarang, 'dashboard') ? 'active' : '' }}">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <span class="pcoded-micon"><i class="bi bi-grid-1x2"></i></span>
                            <span class="pcoded-mtext">Dashboard</span>
                        </a>
                    </li>
                    @endif

                    @if (in_array('kehadiran', $akses))
                    <div class="menu-caption">Kehadiran</div>
                    <li class="{{ str_starts_with($routeSekarang, 'kehadiran') ? 'active' : '' }}">
                        <a href="{{ route('kehadiran.daftar') }}" class="nav-link">
                            <span class="pcoded-micon"><i class="bi bi-pencil-square"></i></span>
                            <span class="pcoded-mtext">Pendaftaran Kehadiran</span>
                        </a>
                    </li>
                    @endif

                    @if (in_array('sejarah', $akses))
                    <li class="{{ str_starts_with($routeSekarang, 'sejarah') ? 'active' : '' }}">
                        <a href="{{ route('sejarah') }}" class="nav-link">
                            <span class="pcoded-micon"><i class="bi bi-clock-history"></i></span>
                            <span class="pcoded-mtext">Sejarah Kehadiran</span>
                        </a>
                    </li>
                    @endif

                    @if (in_array('mesyuarat', $akses))
                    <div class="menu-caption">Pengurusan</div>
                    <li class="{{ str_starts_with($routeSekarang, 'mesyuarat') ? 'active' : '' }}">
                        <a href="{{ route('mesyuarat.index') }}" class="nav-link">
                            <span class="pcoded-micon"><i class="bi bi-calendar2-week"></i></span>
                            <span class="pcoded-mtext">Mesyuarat JPICT</span>
                        </a>
                    </li>
                    @endif

                    @if (in_array('ahli', $akses))
                    <li class="{{ str_starts_with($routeSekarang, 'ahli') ? 'active' : '' }}">
                        <a href="{{ route('ahli.index') }}" class="nav-link">
                            <span class="pcoded-micon"><i class="bi bi-people"></i></span>
                            <span class="pcoded-mtext">Ahli JPICT</span>
                        </a>
                    </li>
                    @endif

                    @if (in_array('laporan', $akses))
                    <div class="menu-caption">Pelaporan</div>
                    <li class="{{ str_starts_with($routeSekarang, 'laporan') ? 'active' : '' }}">
                        <a href="{{ route('laporan.index') }}" class="nav-link">
                            <span class="pcoded-micon"><i class="bi bi-file-earmark-bar-graph"></i></span>
                            <span class="pcoded-mtext">Laporan</span>
                        </a>
                    </li>
                    @endif

                    @if (in_array('pentadbiran', $akses))
                    <div class="menu-caption">Pentadbiran</div>
                    <li class="nav-item pcoded-hasmenu {{ str_starts_with($routeSekarang, 'pentadbiran') ? 'active' : '' }}">
                        <a href="#!" class="nav-link">
                            <span class="pcoded-micon"><i class="bi bi-gear"></i></span>
                            <span class="pcoded-mtext">Sistem</span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li><a href="{{ route('pentadbiran.pengguna') }}">Pengurusan Pengguna</a></li>
                            <li><a href="{{ route('pentadbiran.konfigurasi') }}">Konfigurasi Sistem</a></li>
                            <li><a href="{{ route('pentadbiran.audit') }}">Log Audit</a></li>
                        </ul>
                    </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <header class="navbar pcoded-header navbar-expand-lg navbar-light headerpos-fixed" style="padding: 0 20px;">
        <div class="m-header" style="display:flex; align-items:center; height:70px;">
            <a class="mobile-menu" id="mobile-collapse1" href="#!" style="margin-right:10px;"><span></span></a>
            <a href="{{ route('dashboard') }}" class="b-brand d-flex align-items-center text-decoration-none">
                <div class="b-bg" style="background: var(--navy); border-radius: .5rem; width:32px; height:32px; display:flex; align-items:center; justify-content:center;">
                    <i class="bi bi-shield-check" style="color: var(--gold);"></i>
                </div>
                <span class="b-title ml-2" style="font-weight: 600; color: var(--navy); font-size:.85rem;">e-JPICT KDN</span>
            </a>
        </div>
        <a class="mobile-menu" id="mobile-header" href="#!">
            <i class="feather icon-more-horizontal"></i>
        </a>
        <div class="collapse navbar-collapse" style="height:70px; display:flex!important; align-items:center;">
            <ul class="navbar-nav mr-auto" style="flex-direction:row; align-items:center;">
                <li class="page-title-block d-none d-md-block">
                    <div class="page-title">@yield('header-title', 'e-Kehadiran JPICT KDN')</div>
                    <div class="page-sub">@yield('header-sub', 'Sistem Pengurusan Kehadiran Mesyuarat Jawatankuasa Pemandu ICT')</div>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto" style="flex-direction:row; align-items:center; gap:8px;">
                <li>
                    <div class="dropdown drp-user">
                        <a href="#" class="d-flex align-items-center px-2" aria-haspopup="true" aria-expanded="false">
                            <div style="width: 32px; height: 32px; border-radius: 50%; background: var(--primary-light); display: flex; align-items: center; justify-content: center; border: 2px solid var(--gold); flex:none;">
                                <i class="bi bi-person-fill" style="color: var(--navy); font-size: .9rem;"></i>
                            </div>
                            <div class="ml-2 d-none d-lg-block" style="line-height:1.2;">
                                <div style="font-weight: 600; color: var(--navy); font-size: .78rem; white-space:nowrap; max-width:160px; overflow:hidden; text-overflow:ellipsis;">{{ $namaPengguna }}</div>
                                <span class="badge-role">{{ \App\Support\DemoData::peranan()[$peranan] ?? 'Pengguna' }}</span>
                            </div>
                            <i class="bi bi-chevron-down ml-1 d-none d-lg-block" style="font-size: .6rem; color: var(--secondary);"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right" style="min-width:200px; top:100%; margin-top:4px;">
                            @if (in_array('sejarah', $akses))
                            <a href="{{ route('sejarah') }}" class="dropdown-item"><i class="bi bi-clock-history mr-2"></i> Sejarah Kehadiran Saya</a>
                            @endif
                            <a href="{{ route('logout') }}" class="dropdown-item"><i class="bi bi-box-arrow-right mr-2"></i> Log Keluar</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </header>

    <!-- Kandungan -->
    <div class="pcoded-main-container">
        <div class="pcoded-wrapper">
            <div class="pcoded-content">
                <div class="pcoded-inner-content">
                    <div class="main-body">
                        <div class="page-wrapper">
                            @yield('content')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.6.2/js/bootstrap.min.js"></script>

    <script src="{{ asset('assets/js/vendor-all.min.js') }}"></script>
    <script src="{{ asset('assets/js/pcoded.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/data-tables/js/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/data-basic-custom.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var loaderBg = document.querySelector('.loader-bg');
            if (loaderBg) {
                setTimeout(function () {
                    loaderBg.style.opacity = '0';
                    setTimeout(function () { loaderBg.style.display = 'none'; }, 300);
                }, 400);
            }
        });

        $(document).ready(function () {
            $('.drp-user > a').on('click', function (e) {
                e.stopPropagation();
                $(this).siblings('.dropdown-menu').toggleClass('show');
            });
            $(document).on('click', function () {
                $('.dropdown-menu').removeClass('show');
            });

            if ($.fn.select2) {
                $('.jpict-select').select2({ width: '100%', placeholder: '-- Pilih / cari nama --', language: 'ms' });
            }
        });

        // Eksport jadual semasa sedia dalam pelayar (butang Excel)
        window.muatTurunJadual = function (namaFail) {
            var baris = [];
            document.querySelectorAll('.table-export thead th').forEach(function (th) { baris.push(th.innerText.trim()); });
            var csv = [baris.join(',')];
            document.querySelectorAll('.table-export tbody tr').forEach(function (tr) {
                var sel = [];
                tr.querySelectorAll('td').forEach(function (td) {
                    sel.push('"' + td.innerText.trim().replace(/"/g, '""') + '"');
                });
                csv.push(sel.join(','));
            });
            var blob = new Blob(['\ufeff' + csv.join('\n')], { type: 'text/csv;charset=utf-8;' });
            var a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = namaFail + '.csv';
            a.click();
        };
    </script>

    @stack('scripts')
</body>

</html>

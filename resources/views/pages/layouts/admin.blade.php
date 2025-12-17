<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - @yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="/images/logo.png" type="image/png">
    <link rel="stylesheet" href="/assets/compiled/css/app.css">
    {{-- <link rel="stylesheet" href="/assets/compiled/css/app-dark.css"> --}}
    <link rel="stylesheet" href="/assets/compiled/css/iconly.css">
    <link rel="stylesheet" href="/assets/static/css/custom.css">
    <link rel="stylesheet" href="/assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="/assets/compiled/css/table-datatable-jquery.css">
    <!-- <link rel="stylesheet" href="/assets/extensions/choices.js/public/assets/styles/choices.css"> -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    @stack('styles')
    @stack('scripts')
    @routes
</head>

<body>
    <script src="/assets/static/js/initTheme.js"></script>
    <div id="app">
        <div id="sidebar">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header position-relative">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="logo">
                            <img src="/images/logo.png" alt="Logo" srcset="" style="height: 80px;">
                        </div>
                        <span class="fs-5">Sistem Persuratan Desa</span>
                        <div class="sidebar-toggler  x">
                            <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <li class="sidebar-title">Home</li>
                        <li
                            class="sidebar-item {{ request()->is('admin/dashboard*') ? 'active' : '' }}">
                            <a href="{{ route('admin.dashboard') }}" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li
                            class="sidebar-item has-sub {{ request()->is('admin/letter-type*') || request()->is('admin/classification*') ? 'active' : '' }}">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-database-fill"></i>
                                <span>Data Master</span>
                            </a>
                            <ul class="submenu">
                                <li class="submenu-item">
                                    <a href="{{ route('admin.letter-type.index') }}" class="submenu-link">Jenis Surat</a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ route('admin.classification.index') }}" class="submenu-link">Klasifikasi Surat</a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="sidebar-item has-sub {{ request()->is('admin/incoming-letter*') ? 'active' : '' }}">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-inbox-fill"></i>
                                <span>Surat Masuk</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item">
                                    <a href="{{ route('admin.incoming-letter.index') }}" class="submenu-link">Data Surat Masuk</a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ route('admin.incoming-letter.create') }}" class="submenu-link">Tambah Surat Masuk</a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="sidebar-item has-sub {{ request()->is('admin/outgoing-letter*') ? 'active' : '' }}">
                            <a href="#" class='sidebar-link'>
                                <i class="bi bi-send-fill"></i>
                                <span>Surat Keluar</span>
                            </a>
                            <ul class="submenu ">
                                <li class="submenu-item">
                                    <a href="{{ route('admin.outgoing-letter.index') }}" class="submenu-link">Data Surat Keluar</a>
                                </li>
                                <li class="submenu-item">
                                    <a href="{{ route('admin.outgoing-letter.create') }}" class="submenu-link">Tambah Surat Keluar</a>
                                </li>
                            </ul>
                        </li>
                        <li
                            class="sidebar-item {{ request()->is('admin/letters*') ? 'active' : '' }}">
                            <a href="{{ route('admin.letters.index') }}" class='sidebar-link'>
                                <i class="bi bi-archive-fill"></i>
                                <span>Arsip Surat</span>
                            </a>
                        </li>
                        <li class="sidebar-title">
                            <hr>
                        </li>
                        <li
                            class="sidebar-item {{ request()->is('admin/user*') ? 'active' : '' }}">
                            <a href="{{ route('admin.user.index') }}" class='sidebar-link'>
                                <i class="bi bi-gear-fill"></i>
                                <span>Ganti Password</span>
                            </a>
                        </li>
                        <li
                            class="sidebar-item">
                            <button type="button" id="logout" class="sidebar-link">
                                <i class="bi bi-power"></i>
                                <span>Keluar</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>
            <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>@yield('title')</h3>
                            <p class="text-subtitle text-muted">@yield('description')</p>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                {{ Breadcrumbs::render() }}
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
            <div class="page-content">
                @yield('content')
            </div>
        </div>
    </div>
    <script src="/assets/static/js/components/dark.js"></script>
    <script src="/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="/assets/compiled/js/app.js"></script>
    <!-- Need: Apexcharts -->
    <!-- <script src="/assets/extensions/apexcharts/apexcharts.min.js"></script> -->
    <script src="/assets/static/js/pages/dashboard.js"></script>
    <script src="/assets/static/js/custom.js"></script>
    <!-- <script src="https://code.jquery.com/jquery-3.5.1.js"></script> -->
    <script src="/assets/extensions/jquery/jquery.min.js"></script>
    <script src="/assets/extensions/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="/assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js"></script>
    <script src="/assets/static/js/pages/datatables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.30.1/moment-with-locales.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- <script src="/assets/extensions/choices.js/public/assets/scripts/choices.js"></script>
    <script src="/assets/static/js/pages/form-element-select.js"></script> -->
    <script>
        $(document).ready(function() {
            $('#logout').click(function() {
                logoutUser();
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
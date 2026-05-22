<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Klinik Gigi' }}</title>

    <link rel="shortcut icon" type="image/png" href="/modern/src/assets/images/logos/favicon.png" />
    <link rel="stylesheet" href="/modern/src/assets/css/styles.min.css" />
</head>

<body>

<div class="page-wrapper"
     id="main-wrapper"
     data-layout="vertical"
     data-navbarbg="skin6"
     data-sidebartype="full"
     data-sidebar-position="fixed"
     data-header-position="fixed">

    <!-- Sidebar -->
    <aside class="left-sidebar">

        <div>

            <!-- Logo -->
            <div class="brand-logo d-flex align-items-center justify-content-between">

                <a href="/home" class="text-nowrap logo-img">
                    <img src="/modern/src/assets/images/logos/webpro.png"
                         width="180"
                         alt="">
                </a>

                <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer"
                     id="sidebarCollapse">
                    <i class="ti ti-x fs-8"></i>
                </div>

            </div>

            <!-- Sidebar Menu -->
            <nav class="sidebar-nav scroll-sidebar" data-simplebar="">

                <ul id="sidebarnav">

                    <li class="nav-small-cap">
                        <span class="hide-menu">MENU</span>
                    </li>

                    <!-- Dashboard -->
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('home') ? 'active' : '' }}"
                           href="/home">

                            <span>
                                <i class="ti ti-layout-dashboard"></i>
                            </span>

                            <span class="hide-menu">
                                Dashboard
                            </span>

                        </a>
                    </li>

                    <!-- Pendaftaran -->
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('daftar*') ? 'active' : '' }}"
                           href="/daftar">

                            <span>
                                <i class="ti ti-clipboard"></i>
                            </span>

                            <span class="hide-menu">
                                Pendaftaran
                            </span>

                        </a>
                    </li>

                    <!-- Pasien -->
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('pasien*') ? 'active' : '' }}"
                           href="/pasien">

                            <span>
                                <i class="ti ti-user"></i>
                            </span>

                            <span class="hide-menu">
                                Pasien
                            </span>

                        </a>
                    </li>

                    <!-- Poli -->
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('poli*') ? 'active' : '' }}"
                           href="/poli">

                            <span>
                                <i class="ti ti-building-hospital"></i>
                            </span>

                            <span class="hide-menu">
                                Poli
                            </span>

                        </a>
                    </li>

                    <!-- Obat -->
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('obat*') ? 'active' : '' }}"
                           href="/obat">

                            <span>
                                <i class="ti ti-pill"></i>
                            </span>

                            <span class="hide-menu">
                                Master Obat
                            </span>

                        </a>
                    </li>

                    <!-- Scan Stock -->
                    <li class="sidebar-item">
                        <a class="sidebar-link {{ request()->is('scan-stock*') ? 'active' : '' }}"
                           href="/scan-stock">

                            <span>
                                <i class="ti ti-barcode"></i>
                            </span>

                            <span class="hide-menu">
                                Scan Stock
                            </span>

                        </a>
                    </li>

                </ul>

            </nav>

        </div>

    </aside>

    <!-- Main Content -->
    <div class="body-wrapper">

        <!-- Header -->
        <header class="app-header">

            <nav class="navbar navbar-expand-lg navbar-light">

                <ul class="navbar-nav">

                    <li class="nav-item d-block d-xl-none">

                        <a class="nav-link sidebartoggler nav-icon-hover"
                           id="headerCollapse"
                           href="javascript:void(0)">

                            <i class="ti ti-menu-2"></i>

                        </a>

                    </li>

                </ul>

                <!-- User -->
                <div class="navbar-collapse justify-content-end px-0">

                    <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">

                        <li class="nav-item dropdown">

                            <a class="nav-link nav-icon-hover"
                               href="javascript:void(0)"
                               data-bs-toggle="dropdown">

                                <img src="/modern/src/assets/images/profile/user-1.jpg"
                                     width="35"
                                     height="35"
                                     class="rounded-circle">

                            </a>

                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up">

                                <div class="message-body px-3 py-2">

                                    <p class="mb-2">
                                        {{ Auth::user()->name }}
                                    </p>

                                    <a href="{{ route('logout') }}"
                                       class="btn btn-outline-primary w-100"
                                       onclick="event.preventDefault();
                                       document.getElementById('logout-form').submit();">

                                        Logout

                                    </a>

                                    <form id="logout-form"
                                          action="{{ route('logout') }}"
                                          method="POST"
                                          style="display:none;">

                                        @csrf

                                    </form>

                                </div>

                            </div>

                        </li>

                    </ul>

                </div>

            </nav>

        </header>

        <!-- Content -->
        <div class="container-fluid">

            @if(session('pesan'))
                <div class="alert alert-success">
                    {{ session('pesan') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>

    </div>

</div>

<script src="/modern/src/assets/libs/jquery/dist/jquery.min.js"></script>
<script src="/modern/src/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
<script src="/modern/src/assets/js/sidebarmenu.js"></script>
<script src="/modern/src/assets/js/app.min.js"></script>
<script src="/modern/src/assets/libs/simplebar/dist/simplebar.js"></script>

</body>
</html>
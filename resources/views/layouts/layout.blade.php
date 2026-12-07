<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ProjectSIA Kelompok 1')</title>

    <link rel="stylesheet"
          href="{{ asset('asset/vendor/fontawesome-free/css/all.min.css') }}">

    <link rel="stylesheet"
          href="{{ asset('asset/css/sb-admin-2.min.css') }}">

    <style>
        :root {
            --pink: #b83270;
            --pink-dark: #902553;
            --pink-soft: #fff0f6;
            --pink-line: #efcede;
        }

        body {
            color: #664a58;
        }

        #content-wrapper {
            background: #fff7fb !important;
        }

        .bg-gradient-primary {
            background-color: var(--pink) !important;
            background-image:
                linear-gradient(160deg, #c53b7d, #902553) !important;
        }

        .auth-background {
            min-height: 100vh;
            background:
                radial-gradient(circle at 10% 15%, #ffd2e4, transparent 38%),
                radial-gradient(circle at 90% 80%, #f3c9eb, transparent 38%),
                #fff7fb;
        }

        a,
        .text-primary {
            color: var(--pink) !important;
        }

        a:hover {
            color: var(--pink-dark) !important;
        }

        .sidebar a,
        .sidebar a:hover,
        .sidebar .nav-link i {
            color: white !important;
        }

        .sidebar .collapse-inner a {
            color: #75425c !important;
        }

        .sidebar .collapse-item:hover {
            background: var(--pink-soft);
        }

        .sidebar-brand-text {
            font-size: .72rem;
        }

        .card {
            border: 1px solid var(--pink-line);
            border-radius: 20px;
        }

        .card-header {
            background: var(--pink-soft);
            border-bottom: 1px solid var(--pink-line);
            border-radius: 20px 20px 0 0 !important;
        }

        .auth-card {
            border-top: 5px solid #d85995;
        }

        .cute-icon {
            width: 90px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            border-radius: 28px;
            background: #ffe2ef;
            color: var(--pink);
            font-size: 42px;
            transform: rotate(-6deg);
        }

        .avatar {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #ffe4ef;
            color: var(--pink);
        }

        .btn-primary {
            background: var(--pink) !important;
            border-color: var(--pink) !important;
            color: white !important;
            border-radius: 12px;
            font-weight: 700;
        }

        .btn-primary:hover {
            background: var(--pink-dark) !important;
            border-color: var(--pink-dark) !important;
        }

        .form-control {
            border: 1px solid var(--pink-line);
            border-radius: 12px;
            color: #664a58;
        }

        input.form-control {
            height: 48px;
        }

        .form-control:focus {
            border-color: #c53b7d;
            box-shadow: 0 0 0 .2rem rgba(184, 50, 112, .12);
        }

        label {
            font-weight: 600;
            color: #75425c;
        }

        .table-bordered,
        .table-bordered td,
        .table-bordered th {
            border-color: var(--pink-line);
        }

        .table th {
            background: var(--pink-soft);
            color: #853459;
            width: 28%;
        }

        .table td {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .app-title {
            font-size: .95rem;
        }

        @media (max-width: 575px) {
            .app-title {
                font-size: .75rem;
            }
        }
    </style>
</head>

<body id="page-top" class="@guest auth-background @endguest">

@auth
<div id="wrapper">

    <ul class="navbar-nav sidebar sidebar-dark accordion bg-gradient-primary"
        id="accordionSidebar">

        <a class="sidebar-brand d-flex align-items-center justify-content-center"
           href="{{ route('home') }}">
            <span class="sidebar-brand-icon">
                <i class="fas fa-cat"></i>
            </span>

            <span class="sidebar-brand-text mx-2">
                Pemrograman<br>Akuntansi I
            </span>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('home') }}">
                <i class="fas fa-home"></i>
                <span>Home Admin</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">
            Menu contoh template
        </div>

        @for ($i = 1; $i <= 4; $i++)
            <li class="nav-item">
                <a class="nav-link collapsed"
                   href="#"
                   data-toggle="collapse"
                   data-target="#menu{{ $i }}"
                   aria-expanded="false"
                   aria-controls="menu{{ $i }}">

                    <i class="fas {{ ['fa-folder', 'fa-star', 'fa-heart', 'fa-leaf'][$i - 1] }}"></i>

                    <span>Menu Level 1 - {{ $i }}</span>
                </a>

                <div id="menu{{ $i }}"
                     class="collapse"
                     data-parent="#accordionSidebar">

                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item"
                           href="{{ route('contoh', $i) }}">
                            Contoh halaman {{ $i }}
                        </a>
                    </div>
                </div>
            </li>
        @endfor

        <hr class="sidebar-divider">

        <li class="nav-item">
            <a class="nav-link" href="{{ route('profil.edit') }}">
                <i class="fas fa-user-circle"></i>
                <span>Profil Saya</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0"
                    id="sidebarToggle"
                    type="button"
                    aria-label="Kecilkan menu">
            </button>
        </div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow-sm">

                <button class="btn btn-link d-md-none rounded-circle mr-2"
                        id="sidebarToggleTop"
                        type="button"
                        aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>

                <span class="font-weight-bold text-primary app-title">
                    Sistem Informasi Akuntansi
                </span>

                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown no-arrow">

                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="userDropdown"
                           role="button"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false">

                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                {{ auth()->user()->name }}
                            </span>

                            <span class="avatar">
                                <i class="fas fa-user"></i>
                            </span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right shadow"
                             aria-labelledby="userDropdown">

                            <a class="dropdown-item"
                               href="{{ route('profil.edit') }}">
                                <i class="fas fa-user mr-2"></i>
                                Profil Saya
                            </a>

                            <div class="dropdown-divider"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </nav>

            <main class="container-fluid pb-4">
                @yield('content')
            </main>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="text-center small">
                ProjectSIA Kelompok 1 · Praktikum Pemrograman Akuntansi
            </div>
        </footer>
    </div>
</div>
@else
    <main class="container py-4">
        @yield('content')
    </main>
@endauth

<script src="{{ asset('asset/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('asset/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('asset/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('asset/js/sb-admin-2.min.js') }}"></script>

</body>
</html>
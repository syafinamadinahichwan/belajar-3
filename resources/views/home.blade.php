<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SB Admin 2 - Dashboard</title>

    <link href="{{ asset('asset/vendor/fontawesome-free/css/all.min.css') }}"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900"
          rel="stylesheet">

    <link href="{{ asset('asset/css/sb-admin-2.min.css') }}"
          rel="stylesheet">
</head>

<body id="page-top">

<div id="wrapper">

    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion"
        id="accordionSidebar">

        <a class="sidebar-brand d-flex align-items-center justify-content-center"
           href="{{ route('home') }}">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-laugh-wink"></i>
            </div>
            <div class="sidebar-brand-text mx-3">
                SB Admin <sup>2</sup>
            </div>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item active">
            <a class="nav-link" href="{{ route('home') }}">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">Interface</div>

        <li class="nav-item">
            <a class="nav-link collapsed"
               href="#"
               data-toggle="collapse"
               data-target="#collapseComponents"
               aria-expanded="false"
               aria-controls="collapseComponents">
                <i class="fas fa-fw fa-cog"></i>
                <span>Components</span>
            </a>

            <div id="collapseComponents"
                 class="collapse"
                 data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Custom Components:</h6>
                    <a class="collapse-item" href="buttons.html">Buttons</a>
                    <a class="collapse-item" href="cards.html">Cards</a>
                </div>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link collapsed"
               href="#"
               data-toggle="collapse"
               data-target="#collapseUtilities"
               aria-expanded="false"
               aria-controls="collapseUtilities">
                <i class="fas fa-fw fa-wrench"></i>
                <span>Utilities</span>
            </a>

            <div id="collapseUtilities"
                 class="collapse"
                 data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Custom Utilities:</h6>
                    <a class="collapse-item" href="utilities-color.html">Colors</a>
                    <a class="collapse-item" href="utilities-border.html">Borders</a>
                    <a class="collapse-item" href="utilities-animation.html">Animations</a>
                    <a class="collapse-item" href="utilities-other.html">Other</a>
                </div>
            </div>
        </li>

        <hr class="sidebar-divider">

        <div class="sidebar-heading">Addons</div>

        <li class="nav-item">
            <a class="nav-link collapsed"
               href="#"
               data-toggle="collapse"
               data-target="#collapsePages"
               aria-expanded="false"
               aria-controls="collapsePages">
                <i class="fas fa-fw fa-folder"></i>
                <span>Pages</span>
            </a>

            <div id="collapsePages"
                 class="collapse"
                 data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <h6 class="collapse-header">Login Screens:</h6>
                    <a class="collapse-item" href="{{ route('login') }}">Login</a>
                    <a class="collapse-item" href="{{ route('register') }}">Register</a>
                    <a class="collapse-item" href="forgot-password.html">Forgot Password</a>

                    <div class="collapse-divider"></div>

                    <h6 class="collapse-header">Other Pages:</h6>
                    <a class="collapse-item" href="404.html">404 Page</a>
                    <a class="collapse-item" href="blank.html">Blank Page</a>
                </div>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="charts.html">
                <i class="fas fa-fw fa-chart-area"></i>
                <span>Charts</span>
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="tables.html">
                <i class="fas fa-fw fa-table"></i>
                <span>Tables</span>
            </a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0"
                    id="sidebarToggle"
                    type="button"
                    aria-label="Toggle sidebar"></button>
        </div>

        <div class="sidebar-card d-none d-lg-flex">
            <img class="sidebar-card-illustration mb-2"
                 src="{{ asset('asset/img/undraw_rocket.svg') }}"
                 alt="Rocket">

            <p class="text-center mb-2">
                <strong>SB Admin Pro</strong> is packed with premium
                features, components, and more!
            </p>

            <a class="btn btn-success btn-sm"
               href="https://startbootstrap.com/theme/sb-admin-pro">
                Upgrade to Pro!
            </a>
        </div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                <button id="sidebarToggleTop"
                        class="btn btn-link d-md-none rounded-circle mr-3"
                        type="button"
                        aria-label="Toggle sidebar">
                    <i class="fa fa-bars"></i>
                </button>

                <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
                      onsubmit="return false;">
                    <div class="input-group">
                        <input type="text"
                               class="form-control bg-light border-0 small"
                               placeholder="Search for..."
                               aria-label="Search">

                        <div class="input-group-append">
                            <button class="btn btn-primary" type="button">
                                <i class="fas fa-search fa-sm"></i>
                            </button>
                        </div>
                    </div>
                </form>

                <ul class="navbar-nav ml-auto">

                    <li class="nav-item dropdown no-arrow d-sm-none">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="searchDropdown"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false">
                            <i class="fas fa-search fa-fw"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                             aria-labelledby="searchDropdown">
                            <form class="form-inline navbar-search"
                                  onsubmit="return false;">
                                <div class="input-group">
                                    <input class="form-control bg-light border-0 small"
                                           placeholder="Search for..."
                                           aria-label="Search">

                                    <div class="input-group-append">
                                        <button class="btn btn-primary" type="button">
                                            <i class="fas fa-search fa-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </li>

                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="alertsDropdown"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false">
                            <i class="fas fa-bell fa-fw"></i>
                            <span class="badge badge-danger badge-counter">3+</span>
                        </a>

                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="alertsDropdown">
                            <h6 class="dropdown-header">Alerts Center</h6>

                            @foreach ([
                                ['primary', 'fa-file-alt', 'December 12, 2019', 'A new monthly report is ready to download!'],
                                ['success', 'fa-donate', 'December 7, 2019', '$290.29 has been deposited into your account!'],
                                ['warning', 'fa-exclamation-triangle', 'December 2, 2019', "Spending Alert: We've noticed unusually high spending for your account."]
                            ] as $alert)
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-{{ $alert[0] }}">
                                            <i class="fas {{ $alert[1] }} text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">{{ $alert[2] }}</div>
                                        <span>{{ $alert[3] }}</span>
                                    </div>
                                </a>
                            @endforeach

                            <a class="dropdown-item text-center small text-gray-500"
                               href="#">
                                Show All Alerts
                            </a>
                        </div>
                    </li>

                    <li class="nav-item dropdown no-arrow mx-1">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="messagesDropdown"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false">
                            <i class="fas fa-envelope fa-fw"></i>
                            <span class="badge badge-danger badge-counter">7</span>
                        </a>

                        <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="messagesDropdown">
                            <h6 class="dropdown-header">Message Center</h6>

                            @foreach ([
                                ['undraw_profile_1.svg', 'Emily Fowler · 58m', "Hi there! I am wondering if you can help me with a problem I've been having."],
                                ['undraw_profile_2.svg', 'Jae Chun · 1d', 'I have the photos that you ordered last month, how would you like them sent to you?'],
                                ['undraw_profile_3.svg', 'Morgan Alvarez · 2d', "Last month's report looks great, I am very happy with the progress so far, keep up the good work!"],
                                ['undraw_profile.svg', 'Chicken the Dog · 2w', "Am I a good boy? The reason I ask is because someone told me that people say this to all dogs..."]
                            ] as $message)
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle"
                                             src="{{ asset('asset/img/' . $message[0]) }}"
                                             alt="Demo profile">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">{{ $message[2] }}</div>
                                        <div class="small text-gray-500">{{ $message[1] }}</div>
                                    </div>
                                </a>
                            @endforeach

                            <a class="dropdown-item text-center small text-gray-500"
                               href="#">
                                Read More Messages
                            </a>
                        </div>
                    </li>

                    <div class="topbar-divider d-none d-sm-block"></div>

                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle"
                           href="#"
                           id="userDropdown"
                           data-toggle="dropdown"
                           aria-haspopup="true"
                           aria-expanded="false">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                {{ auth()->user()->name }}
                            </span>
                            <img class="img-profile rounded-circle"
                                 src="{{ asset('asset/img/undraw_profile.svg') }}"
                                 alt="User profile">
                        </a>

                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="{{ route('profil.edit') }}">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>

                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                Settings
                            </a>

                            <a class="dropdown-item" href="#">
                                <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                Activity Log
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item"
                               href="#"
                               data-toggle="modal"
                               data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>

                </ul>
            </nav>

            <div class="container-fluid">

                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>

                    <a href="#"
                       class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                        <i class="fas fa-download fa-sm text-white-50"></i>
                        Generate Report
                    </a>
                </div>

                <div class="row">

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-primary shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                            Earnings (Monthly)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            $40,000
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-calendar fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-success shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                            Earnings (Annual)
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            $215,000
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-info shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                            Tasks
                                        </div>

                                        <div class="row no-gutters align-items-center">
                                            <div class="col-auto">
                                                <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                                    50%
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="progress progress-sm mr-2">
                                                    <div class="progress-bar bg-info"
                                                         role="progressbar"
                                                         style="width: 50%"
                                                         aria-valuenow="50"
                                                         aria-valuemin="0"
                                                         aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-auto">
                                        <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card border-left-warning shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                            Pending Requests
                                        </div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                                            18
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-xl-8 col-lg-7">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    Earnings Overview
                                </h6>

                                <div class="dropdown no-arrow">
                                    <a class="dropdown-toggle"
                                       href="#"
                                       id="areaMenu"
                                       data-toggle="dropdown"
                                       aria-expanded="false">
                                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                         aria-labelledby="areaMenu">
                                        <div class="dropdown-header">Dropdown Header:</div>
                                        <a class="dropdown-item" href="#">Action</a>
                                        <a class="dropdown-item" href="#">Another action</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">Something else here</a>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="chart-area">
                                    <canvas id="myAreaChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-5">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    Revenue Sources
                                </h6>

                                <div class="dropdown no-arrow">
                                    <a class="dropdown-toggle"
                                       href="#"
                                       id="pieMenu"
                                       data-toggle="dropdown"
                                       aria-expanded="false">
                                        <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                    </a>

                                    <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                         aria-labelledby="pieMenu">
                                        <div class="dropdown-header">Dropdown Header:</div>
                                        <a class="dropdown-item" href="#">Action</a>
                                        <a class="dropdown-item" href="#">Another action</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="#">Something else here</a>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="chart-pie pt-4 pb-2">
                                    <canvas id="myPieChart"></canvas>
                                </div>

                                <div class="mt-4 text-center small">
                                    <span class="mr-2">
                                        <i class="fas fa-circle text-primary"></i> Direct
                                    </span>
                                    <span class="mr-2">
                                        <i class="fas fa-circle text-success"></i> Social
                                    </span>
                                    <span class="mr-2">
                                        <i class="fas fa-circle text-info"></i> Referral
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">

                    <div class="col-lg-6 mb-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    Projects
                                </h6>
                            </div>

                            <div class="card-body">
                                @foreach ([
                                    ['Server Migration', 20, 'danger'],
                                    ['Sales Tracking', 40, 'warning'],
                                    ['Customer Database', 60, 'primary'],
                                    ['Payout Details', 80, 'info'],
                                    ['Account Setup', 100, 'success']
                                ] as $project)
                                    <h4 class="small font-weight-bold">
                                        {{ $project[0] }}
                                        <span class="float-right">
                                            {{ $project[1] === 100 ? 'Complete!' : $project[1] . '%' }}
                                        </span>
                                    </h4>

                                    <div class="progress {{ !$loop->last ? 'mb-4' : '' }}">
                                        <div class="progress-bar bg-{{ $project[2] }}"
                                             role="progressbar"
                                             style="width: 50%"
                                             aria-valuenow="{{ $project[1] }}"
                                             aria-valuemin="0"
                                             aria-valuemax="100"></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="row">
                            @foreach ([
                                ['primary', 'Primary', '#4e73df'],
                                ['success', 'Success', '#1cc88a'],
                                ['info', 'Info', '#36b9cc'],
                                ['warning', 'Warning', '#f6c23e'],
                                ['danger', 'Danger', '#e74a3b'],
                                ['secondary', 'Secondary', '#858796'],
                                ['light', 'Light', '#f8f9fc'],
                                ['dark', 'Dark', '#5a5c69']
                            ] as $color)
                                <div class="col-lg-6 mb-4">
                                    <div class="card bg-{{ $color[0] }} {{ $color[0] === 'light' ? 'text-dark' : 'text-white' }} shadow">
                                        <div class="card-body">
                                            {{ $color[1] }}
                                            <div class="{{ $color[0] === 'light' ? 'text-black-50' : 'text-white-50' }} small">
                                                {{ $color[2] }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-6 mb-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    Illustrations
                                </h6>
                            </div>

                            <div class="card-body">
                                <div class="text-center">
                                    <img class="img-fluid px-3 px-sm-4 mt-3 mb-4"
                                         style="width: 25rem;"
                                         src="{{ asset('asset/img/undraw_posting_photo.svg') }}"
                                         alt="Illustration">
                                </div>

                                <p>
                                    Add some quality, svg illustrations to your
                                    project courtesy of
                                    <a href="https://undraw.co/"
                                       target="_blank"
                                       rel="noopener">unDraw</a>,
                                    a constantly updated collection of beautiful
                                    svg images that you can use completely free
                                    and without attribution!
                                </p>

                                <a href="https://undraw.co/"
                                   target="_blank"
                                   rel="noopener">
                                    Browse Illustrations on unDraw &rarr;
                                </a>
                            </div>
                        </div>

                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">
                                    Development Approach
                                </h6>
                            </div>

                            <div class="card-body">
                                <p>
                                    SB Admin 2 makes extensive use of Bootstrap 4
                                    utility classes in order to reduce CSS bloat
                                    and poor page performance. Custom CSS classes
                                    are used to create custom components and
                                    custom utility classes.
                                </p>

                                <p class="mb-0">
                                    Before working with this theme, you should
                                    become familiar with the Bootstrap framework,
                                    especially the utility classes.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; Your Website 2021</span>
                </div>
            </div>
        </footer>

    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<div class="modal fade"
     id="logoutModal"
     tabindex="-1"
     role="dialog"
     aria-labelledby="logoutModalLabel"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">
                    Ready to Leave?
                </h5>

                <button class="close"
                        type="button"
                        data-dismiss="modal"
                        aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                Select "Logout" below if you are ready to end your current session.
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary"
                        type="button"
                        data-dismiss="modal">
                    Cancel
                </button>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-primary" type="submit">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

<script src="{{ asset('asset/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('asset/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('asset/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('asset/js/sb-admin-2.min.js') }}"></script>
<script src="{{ asset('asset/vendor/chart.js/Chart.min.js') }}"></script>
<script src="{{ asset('asset/js/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('asset/js/demo/chart-pie-demo.js') }}"></script>

</body>
</html>
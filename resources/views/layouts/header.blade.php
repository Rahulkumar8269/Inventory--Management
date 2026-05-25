<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>@yield('title')</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link rel="icon" type="image/x-icon" href="{{ asset($globalLogo) }}">
    <link rel="apple-touch-icon" href="{{ asset($globalLogo) }}">

    <link rel="icon" type="image/x-icon" href="{{ $globalLogo }}">
<link rel="apple-touch-icon" href="{{ $globalLogo }}">


    <!-- Google Fonts -->
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- jQuery JS -->
    <script src="{{ asset('assets/js/jquery-3.7.1.js') }}"></script>


    <!-- for datatable CSS File -->
    <link href="https://cdn.datatables.net/2.1.2/css/dataTables.dataTables.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/searchpanes/2.3.1/css/searchPanes.dataTables.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/select/2.0.3/css/select.dataTables.css" rel="stylesheet" />
    <link href=" https://cdn.datatables.net/fixedcolumns/5.0.1/css/fixedColumns.dataTables.css" rel="stylesheet" />
    <link href=" https://cdn.datatables.net/buttons/3.1.0/css/buttons.dataTables.css" rel="stylesheet" />


    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    {{-- <link href="{{ asset('assets/vendor/simple-datatables/style.css') }}" rel="stylesheet"> --}}


    <!-- Template Main CSS File -->
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

    {{-- link custome css --}}
    <link href="{{ asset('assets/css/custome.css') }}" rel="stylesheet">

    {{-- font-awesome --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="..."> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Select2 CSS File -->
    <link href="{{ asset('select2/select2.min.css') }}" rel="stylesheet" />


    <!-- Additional Scripts -->
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('sweet_alert/sweetalert.js') }}"></script>
    <script src="{{ asset('assets/js/ajax.js') }}"></script>

    {{-- for chart.js --}}
    <script src="{{ asset('assets/js/chart.min.js') }}"></script>




</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="header fixed-top d-flex align-items-center">

        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="logo d-flex align-items-center">
                <img src="{{ $globalLogo }}" alt="Logo"
                    style="height: 80px; width: 90px;margin-right:20px;">
                <span class="d-none d-lg-block">STEELNOVA PVT. LTD.</span>

            </a>
            <i class="bi bi-list toggle-sidebar-btn"></i>
        </div><!-- End Logo -->


        <nav class="header-nav ms-auto main-header navbar navbar-expand navbar-dark ">
            <ul class="d-flex align-items-center">


                <li class="nav-item dropdown pe-3">

                    <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#"
                        data-bs-toggle="dropdown">
                        @if (Auth::user()->profile)
                            <img src="{{ asset('uploads/user_profile/' . Auth::user()->id . '/' . Auth::user()->profile) }}"
                                alt="Profile">
                        @else
                            <img src="{{ asset('assets/img/profile-img.png') }}" alt="Profile">
                        @endif
                        <span class="d-none d-md-block dropdown-toggle ps-2">{{ Auth::user()->name }}
                            {{ Auth::user()->last_name }}</span>
                    </a>


                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">


                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('profile_edit') }}">
                                <i class="bi bi-person"></i>
                                <span>Profile</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="{{ route('logout') }}">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Sign Out</span>
                            </a>
                        </li>

                        <li>
                            <a class="dropdown-item d-flex align-items-center justify-content-between"
                                href="javascript:void(0);">

                                <span><i class="bi bi-moon-stars me-2"></i> Theme</span>

                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" id="themeSwitch">
                                </div>
                            </a>
                        </li>

                    </ul><!-- End Profile Dropdown Items -->
                </li><!-- End Profile Nav -->

            </ul>
        </nav><!-- End Icons Navigation -->

    </header><!-- End Header -->



    <!-- ======= Sidebar ======= -->
    <aside id="sidebar" class="sidebar main-sidebar sidebar-dark-primary elevation-4">
        <ul class="sidebar-nav" id="sidebar-nav">
            @can('Dashboard')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? '' : 'collapsed' }}"
                        href="{{ route('dashboard') }}">
                        <i class="bi bi-grid"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
            @endcan

            @can('Customer-Index')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('customers.index') ? '' : 'collapsed' }}"
                        href="{{ route('customers.index') }}">
                        <i class="fas fa-users"></i>
                        <span>Customers</span>
                    </a>
                </li>
            @endcan

            {{-- @can('Customer-Index')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('party.index', 'party.create', 'party.edit', 'party.show') ? '' : 'collapsed' }}"
                        href="{{ route('party.index') }}">
                        <i class="fas fa-users"></i>
                        <span>Parties</span>
                    </a>
                </li>
            @endcan --}}


            @php
                $SaudaActive =
                    request()->routeIs('sales-order.index') ||
                    request()->routeIs('sales-order.create') ||
                    request()->routeIs('sales-order.edit') ||
                    request()->routeIs('create.approve.individual.so') ||
                    request()->routeIs('sales-order.show');
            @endphp

            @can('Sales-Order-Index')
                <li class="nav-item">
                    <a class="nav-link {{ $SaudaActive ? '' : 'collapsed' }}" href="{{ route('sales-order.index') }}">
                        <i class="fa-solid fa-handshake"></i>
                        <span>Sales Order</span>
                    </a>
                </li>
            @endcan

            @php
                $dispatchActive =
                    request()->routeIs('dispatch.index') ||
                    request()->routeIs('dispatch.create') ||
                    request()->routeIs('dispatch.edit') ||
                    request()->routeIs('create.approve.individual.dispatch') ||
                    request()->routeIs('dispatch.show');
            @endphp

            @can('Dispatch-Index')
                <li class="nav-item">
                    <a class="nav-link {{ $dispatchActive ? '' : 'collapsed' }}" href="{{ route('dispatch.index') }}">
                        <i class="fa-solid fa-truck"></i>
                        <span>Dispatch</span>
                    </a>
                </li>
            @endcan



            @php
                $InventoryActive =
                    request()->routeIs('stocks.index') ||
                    request()->routeIs('stocks.create') ||
                    request()->routeIs('stocks.edit') ||
                    request()->routeIs('stocks.show') ||
                    request()->routeIs('stocks-adjustment.index') ||
                    request()->routeIs('stocks-adjustment.create') ||
                    request()->routeIs('stocks-adjustment.edit') ||
                    request()->routeIs('create.approve.stock_adj') ||
                    request()->routeIs('stocks-adjustment.show');
            @endphp

            @if ((auth()->check() && auth()->user()->can('Stock-Index')) || auth()->user()->can('StockAdjustment-Index'))
                <li class="nav-item">
                    <a class="nav-link  {{ $InventoryActive ? '' : 'collapsed' }}" data-bs-target="#stocks-nav"
                        data-bs-toggle="collapse" href="#">
                        <i class="fa-solid fa-warehouse"></i><span>Inventory</span><i
                            class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <ul id="stocks-nav" class="nav-content collapse {{ $InventoryActive ? 'show' : '' }}"
                        data-bs-parent="#sidebar-nav">
                        @can('Stock-Index')
                            <li>
                                <a class="{{ request()->routeIs('stocks.index', 'stocks.create', 'stocks.edit', 'stocks.show') ? 'active' : '' }}"
                                    href="{{ route('stocks.index') }}">
                                    <i class="bi bi-circle"></i>
                                    <span>Stocks</span>
                                </a>
                            </li>
                        @endcan
                        @can('StockAdjustment-Index')
                            <li>
                                <a class="{{ request()->routeIs('stocks-adjustment.index', 'stocks-adjustment.create', 'stocks-adjustment.edit', 'stocks-adjustment.show', 'create.approve.stock_adj') ? 'active' : '' }}"
                                    href="{{ route('stocks-adjustment.index') }}">
                                    <i class="bi bi-circle"></i>
                                    <span>Stocks Adjustment</span>
                                </a>
                            </li>
                        @endcan

                    </ul>
                </li>
            @endif





            @php
                $ItemActive =
                    request()->routeIs('item-name.index') ||
                    request()->routeIs('item-name.create') ||
                    request()->routeIs('item-name.edit') ||
                    request()->routeIs('item-name.show') ||
                    request()->routeIs('item-size.index') ||
                    request()->routeIs('item-size.create') ||
                    request()->routeIs('item-size.edit') ||
                    request()->routeIs('item-size.show') ||
                    request()->routeIs('item-group.index') ||
                    request()->routeIs('item-group.create') ||
                    request()->routeIs('item-group.edit') ||
                    request()->routeIs('item-group.show');
            @endphp

            @if (auth()->check() && auth()->user()->can('ItemName-Index'))
                <li class="nav-item">
                    <a class="nav-link  {{ $ItemActive ? '' : 'collapsed' }}" data-bs-target="#item-nav"
                        data-bs-toggle="collapse" href="#">
                        <i class="fa-solid fa-box-archive"></i><span>Item Master</span><i
                            class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <ul id="item-nav" class="nav-content collapse {{ $ItemActive ? 'show' : '' }}"
                        data-bs-parent="#sidebar-nav">
                        @can('ItemName-Index')
                            <li>
                                <a class="{{ request()->routeIs('item-name.index', 'item-name.create', 'item-name.edit', 'item-name.show') ? 'active' : '' }}"
                                    href="{{ route('item-name.index') }}">
                                    <i class="bi bi-circle"></i><span>Item Name</span>
                                </a>
                            </li>
                        @endcan
                        @can('ItemSize-Index')
                            <li>
                                <a class="{{ request()->routeIs('item-size.index', 'item-size.create', 'item-size.edit', 'item-size.show') ? 'active' : '' }}"
                                    href="{{ route('item-size.index') }}">
                                    <i class="bi bi-circle"></i><span>Item Size</span>
                                </a>
                            </li>
                        @endcan
                        @can('ItemCategory-Index')
                            <li>
                                <a class="{{ request()->routeIs('item-group.index', 'item-group.create', 'item-group.edit', 'item-group.show') ? 'active' : '' }}"
                                    href="{{ route('item-group.index') }}">
                                    <i class="bi bi-circle"></i><span>Item Category</span>
                                </a>
                            </li>
                        @endcan
                        {{-- <li>
                            <a class="{{ request()->routeIs('length.index') ? 'active' : '' }}"
                                href="{{ route('length.index') }}">
                                <i class="bi bi-circle"></i><span>Length</span>
                            </a>
                        </li> --}}

                    </ul>
                </li>
            @endif

            {{-- ------------------User Controll----------------- --}}

            @php
                $ReportControlActive =
                    request()->routeIs('customer.report') ||
                    request()->routeIs('overview.report') ||
                    request()->routeIs('sauda.report') ||
                    request()->routeIs('sauda_filter.report') ||
                    request()->routeIs('sauda_item.report') ||
                    request()->routeIs('sauda_item__filter.report') ||
                    request()->routeIs('sales_order_pending.report') ||
                    request()->routeIs('stk_transaction.report') ||
                    request()->routeIs('dispatch.report') ||
                    request()->routeIs('dispatch_filter.report') ||
                    request()->routeIs('dispatch_item.report') ||
                    request()->routeIs('dispatch_item__filter.report') ||
                    request()->routeIs('invoice.report') ||
                    request()->routeIs('invoice_filter.report') ||
                    request()->routeIs('payment.report') ||
                    request()->routeIs('payment_filter.report') ||
                    request()->routeIs('basic_price.report') ||
                    request()->routeIs('basic_price_filter.report');
            @endphp


            {{-- ------------------User Controll----------------- --}}

            @php
                $userControlActive =
                    request()->routeIs('users.index') ||
                    request()->routeIs('users.create') ||
                    request()->routeIs('users.edit') ||
                    request()->routeIs('users.show') ||
                    request()->routeIs('roles.index') ||
                    request()->routeIs('roles.create') ||
                    request()->routeIs('roles.edit') ||
                    request()->routeIs('roles.show');
            @endphp
            @if ((auth()->check() && auth()->user()->can('UserManagement-Index')) || auth()->user()->can('AccessManagement-Index'))
                <li class="nav-item">
                    <a class="nav-link  {{ $userControlActive ? '' : 'collapsed' }}" data-bs-target="#icons-nav"
                        data-bs-toggle="collapse" href="#">
                        <i class="fa-solid fa-user-lock"></i><span>Users Control</span><i
                            class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <ul id="icons-nav" class="nav-content collapse {{ $userControlActive ? 'show' : '' }}"
                        data-bs-parent="#sidebar-nav">
                        @can('UserManagement-Index')
                            <li>
                                <a class="{{ request()->routeIs('users.index', 'users.create', 'users.edit', 'users.show') ? 'active' : '' }}"
                                    href="{{ route('users.index') }}">
                                    <i class="bi bi-circle"></i><span>User Management</span>
                                </a>
                            </li>
                        @endcan

                    </ul>
                </li>
            @endif


            {{-- ------------------Setting----------------- --}}
            @php
                $settingControlActive =
                    request()->routeIs('email_setting.index') ||
                    request()->routeIs('gst-setting.index') ||
                    request()->routeIs('company');
            @endphp

            @if (
                (auth()->check() && auth()->user()->can('Company-Index')) ||
                    auth()->user()->can('Email-Index') ||
                    auth()->user()->can('GST-Index'))
                <li class="nav-item">
                    <a class="nav-link  {{ $settingControlActive ? '' : 'collapsed' }}"
                        data-bs-target="#settings-nav" data-bs-toggle="collapse" href="#">
                        <i class="fa-solid fa-gear"></i><span>Settings</span><i
                            class="bi bi-chevron-down ms-auto"></i>
                    </a>
                    <ul id="settings-nav" class="nav-content collapse {{ $settingControlActive ? 'show' : '' }}"
                        data-bs-parent="#sidebar-nav">
                        @can('Company-Index')
                            <li>
                                <a class="{{ request()->routeIs('company') ? 'active' : '' }}"
                                    href="{{ route('company') }}">
                                    <i class="bi bi-circle"></i><span>Company Setting</span>
                                </a>
                            </li>
                        @endcan
                        {{-- @can('Email-Index')
                            <li>
                                <a class="{{ request()->routeIs('email_setting.index') ? 'active' : '' }}"
                                    href="{{ route('email_setting.index') }}">
                                    <i class="bi bi-circle"></i><span>Email</span>
                                </a>
                            </li>
                        @endcan --}}
                        @can('GST-Index')
                            <li>
                                <a class="{{ request()->routeIs('gst-setting.index') ? 'active' : '' }}"
                                    href="{{ route('gst-setting.index') }}">
                                    <i class="bi bi-circle"></i><span>GST Settings</span>
                                </a>
                            </li>
                        @endcan
                    </ul>
                </li>
            @endif

        </ul>
    </aside><!-- End Sidebar-->

@extends('layouts.main')
@section('title', 'Dashboard - Inventory Management')
@section('content')
    <main id="main" class="main">

        @if ($message = Session::get('success'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Success</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        <div class="dashboard-header pagetitle">
            <h1>Dashboard</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->



        <section class="section dashboard">

            <div class="row">
                <!-- Left side columns -->
                <div class="col-lg-12">
                    <div class="row">

                        <!-- Total Students -->

                        <div class="col-xxl-3 col-md-3">
                            <a href="{{ route('sales-order.index') }}">
                                <div class="card info-card sales-card">
                                    <div class="card-body">
                                        <h5 class="card-title">Sales Order</h5>
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                <img src="{{ asset('assets/img/card_1.png') }}" alt="Total Students Icon"
                                                    class="img-fluid" style="max-width: 65%; height: auto;">
                                            </div>
                                            <div class="ps-3">
                                                <h6>{{ $sales ?? 0 }}</h6>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- Total Students -->

                        <div class="col-xxl-3 col-md-3">
                            <a href="{{ route('customers.index') }}">
                                <div class="card info-card sales-card">
                                    <div class="card-body">
                                        <h5 class="card-title">Customers</h5>
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                <img src="{{ asset('assets/img/card_2.png') }}" alt="Total Students Icon"
                                                    class="img-fluid" style="max-width: 65%; height: auto;">
                                            </div>
                                            <div class="ps-3">
                                                <h6>{{ $enquiry ?? 0 }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <!-- Total Students -->


                        <!-- Total Students -->

                        <div class="col-xxl-3 col-md-3">
                            <a href="{{ route('dispatch.index') }}">
                                <div class="card info-card sales-card">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Dispatch</h5>
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                <img src="{{ asset('assets/img/card_4.png') }}" alt="Total Students Icon"
                                                    class="img-fluid" style="max-width: 65%; height: auto;">
                                            </div>
                                            <div class="ps-3">
                                                <h6>{{ $dispatch ?? 0 }}</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>




        </section>

    </main><!-- End #main -->


@endsection

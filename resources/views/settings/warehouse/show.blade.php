@extends('layouts.main')
@section('title', 'Show WareHouse - Inventory Management')
@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle">
            <h1>WareHouse Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('warehouse.index') }}">WareHouse</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mt-4">
                                    <h3 class="mb-4">WareHouse Details</h3>

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th>WareHouse Prefix</th>
                                                <td>{{ $warehouse->prefix }}</td>
                                            </tr>
                                            <tr>
                                                <th>WareHouse Name</th>
                                                <td>{{ $warehouse->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>GST</th>
                                                <td>{{ $warehouse->gst ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>PAN</th>
                                                <td>{{ $warehouse->pan ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>TAN</th>
                                                <td>{{ $warehouse->tan ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Address</th>
                                                <td>{{ $warehouse->address ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Pincode</th>
                                                <td>{{ $warehouse->pincode ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>State</th>
                                                <td>{{ $warehouse->state ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>City</th>
                                                <td>{{ $warehouse->city ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Date</th>
                                                <td>{{ date('d-M-Y', strtotime($warehouse->created_at)) ?? 'N/A' }}</td>
                                            </tr>


                                        </tbody>
                                    </table>

                                    <a href="{{ route('warehouse.index') }}" class="btn btn-secondary mt-3">Back</a>

                                </div>

                                </label>
                            </div>
                        </div>
                    </div>


                </div>
            </div>


        </section>

    </main><!-- End #main -->
@endsection

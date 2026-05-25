@extends('layouts.main')
@section('title', 'Customers - Inventory Management')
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

        @if ($message = Session::get('update'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-check check"></i>
                    <div class="message">
                        <span class="text text-1">Update</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif

        @if ($message = Session::get('delete'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Delete</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif




        <div class="dashboard-header pagetitle">
            <h1>Customers </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Customers </li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">

                <div class="col-lg-12">

                    <div class="card">
                        <div class="card-body">
                            <div class="row mt-5 ">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">Customers </h4>

                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">
                                        @can('Customer-Create')
                                            <a class="btn btn-primary mb-4 mr-3 " href="{{ route('customers.create') }}">Add New
                                                Customer</a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="customers_table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        {{-- <th>Code</th> --}}
                                        <th>Customer Name</th>
                                        {{-- <th>Company Name</th> --}}
                                        <th>Email</th>
                                        <th>Type</th>
                                        <th class="text__left">Phone</th>
                                        <th>Address</th>
                                        <th class="text__left">GST No.</th>
                                        {{-- <th>Status</th> --}}
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($customers as $customer)
                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
                                            {{-- <td>{{ $customer->code }}</td> --}}
                                            <td>{{ $customer->name }}</td>
                                            {{-- <td>{{ $customer->company_name ?? 'N/A' }}</td> --}}
                                            <td>{{ $customer->email ?? 'N/A' }}</td>
                                            <td>
                                                @foreach ($customer->type as $index => $type)
                                                    <span>{{ $type }}@if ($index !== count($customer->type) - 1)
                                                            ,
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </td>

                                            <td class="text__left">{{ $customer->phone }}</td>
                                            <td>{{ $customer->invoice_address ?? '' }}
                                                {{ $customer->invoice_state ?? '' }}
                                                {{ $customer->invoice_pincode ?? '' }}
                                            </td>
                                            <td class="text__left">{{ $customer->gst_no ?: '-' }}</td>
                                            {{-- <td>{{ $customer->status }}</td> --}}
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @can('Customer-View')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('customers.show', $customer->id) }}">
                                                                    <i class="bi bi-eye me-2"></i> View
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @can('Customer-Edit')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('customers.edit', $customer->id) }}">
                                                                    <i class="bi bi-pencil-square me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @can('Customer-Delete')
                                                            <li>

                                                                <form action="{{ route('customers.destroy', $customer->id) }}"
                                                                    method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger delete-button">
                                                                        <i class="bi bi-trash me-2"></i> Delete
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endcan
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <!-- End Table with stripped rows -->

                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main><!-- End #main -->

@endsection

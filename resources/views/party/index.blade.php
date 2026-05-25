@extends('layouts.main')
@section('title', 'Parties - Inventory Management')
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
            <h1>Parties </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Parties </li>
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
                                        <h4 class="text-blue h4">Parties </h4>

                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">
                                        @can('Customer-Create')
                                            <a class="btn btn-primary mb-4 mr-3 " href="{{ route('party.create') }}">Add New
                                                Party</a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="parties_table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        <th>Parties Name</th>
                                        <th class="text__left">Email</th>
                                        <th class="text__left">Phone</th>
                                        <th>Address</th>
                                        <th class="text__left">GST No.</th>
                                        <th class="text__left">PAN No.</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($parties as $party)
                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
                                            <td>{{ $party->name }}</td>
                                            <td>{{ $party->email ?? 'N/A' }}</td>
                                            <td class="text__left">{{ $party->phone }}</td>
                                            <td>{{ $party->invoice_address ?? 'N/A' }}
                                                {{ $party->invoice_state ?? '' }}
                                                {{ $party->invoice_pincode ?? '' }}
                                            </td>
                                            <td class="text__left">{{ $party->gst_no ?: 'N/A' }}</td>
                                            <td class="text__left">{{ $party->pan_no ?: 'N/A' }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @can('Party-View')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('party.show', $party->id) }}">
                                                                    <i class="bi bi-eye me-2"></i> View
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @can('Party-Edit')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('party.edit', $party->id) }}">
                                                                    <i class="bi bi-pencil-square me-2"></i> Edit
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @can('Party-Delete')
                                                            <li>

                                                                <form action="{{ route('party.destroy', $party->id) }}"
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

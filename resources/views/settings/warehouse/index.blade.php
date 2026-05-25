@extends('layouts.main')
@section('title', 'Index WareHouse - Inventory Management')
@section('content')
    <main id="main" class="main">

        @if (session('import_errors'))
            <div class="alert alert-warning mt-3" id="import_errors">
                <strong>Skipped Rows:</strong>
                <ul>
                    @foreach (session('import_errors') as $error)
                        <li>
                            Row {{ $error['row'] }} (Name: {{ $error['name'] }}): {{ $error['error'] }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <script>
                setTimeout(function() {
                    $('#import_errors').fadeOut('slow');
                }, 6000);
            </script>
        @endif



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
        @if ($message = Session::get('error'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Error</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif



        <div class="dashboard-header pagetitle">
            <h1>WareHouse</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">WareHouse</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">



                <div class="col-lg-12 mt-3">

                    <div class="card">
                        <div class="card-body mt-5">
                            <!-- All Items Tab -->
                            <div class="row ">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">WareHouse</h4>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">
                                        {{-- @can('User-create') --}}
                                        <a class="btn btn-primary mb-4 mr-3 " href="{{ route('warehouse.create') }}">Add
                                            New WareHouse</a>
                                        {{-- @endcan --}}
                                    </div>
                                </div>
                            </div>
                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="warehouse_table" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        <th>Prefix</th>
                                        <th>WareHouse Name</th>
                                        <th>GST</th>
                                        <th>PAN</th>
                                        <th>Address</th>
                                        <th class="text__left">Pincode</th>
                                        <th>Sate</th>
                                        <th>City</th>
                                        <th>Create Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($warehouses as $warehouse)
                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
                                            <td>{{ $warehouse->prefix }}</td>
                                            <td>{{ $warehouse->name }}</td>
                                            <td>{{ $warehouse->gst }}</td>
                                            <td>{{ $warehouse->pan }}</td>
                                            <td>{{ $warehouse->address }}</td>
                                            <td class="text__left">{{ $warehouse->pincode }}</td>
                                            <td>{{ $warehouse->state }}</td>
                                            <td>{{ $warehouse->city }}</td>
                                            <td>{{ date('d-M-Y', strtotime($warehouse->updated_at)) ?? 'N/A' }}
                                            </td>
                                            <td>
                                                <!-- 3 dots action menu -->
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('warehouse.show', $warehouse->id) }}">
                                                                <i class="bi bi-eye me-2"></i> View
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('warehouse.edit', $warehouse->id) }}">
                                                                <i class="bi bi-pencil-square me-2"></i> Edit
                                                            </a>
                                                        </li>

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
            </div>
        </section>

    </main><!-- End #main -->
    <script>
        $(document).ready(function() {

            $('#addItemGroupModal').on('shown.bs.modal', function() {
                $('#item_name_id').select2({
                    dropdownParent: $('#addItemGroupModal')
                });
            });

            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });

        });

        // for datatale column resize after toggle button clicked
        $(document).ready(function() {
            $("#all-items-tab").on("click", function() {
                setTimeout(function() {
                    $.fn.dataTable.tables({
                        api: true
                    }).columns.adjust();
                }, 200);
            });
            $("#item-price-tab").on("click", function() {
                setTimeout(function() {
                    $.fn.dataTable.tables({
                        api: true
                    }).columns.adjust();
                }, 200);
            });
        });
    </script>

@endsection

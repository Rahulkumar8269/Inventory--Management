@extends('layouts.main')
@section('title', 'Index Dispatch - Inventory Management')
@section('content')
    <main id="main" class="main">

        @include('partials.alert.index')

        <div class="dashboard-header pagetitle">
            <h1>Dispatch Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item">Create Dispatch</li>

                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">


            <div class="row">
                <div class="col-lg-12">

                    <div class="card pt-4">
                        <div class="card-body">
                            <div class="row pt-4">
                                <div class="col-md-6 col-sm-12">
                                    <div class="pd-20">
                                        <h4 class="text-blue h4">Dispatch Details</h4>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">

                                    <div class="btn-group">


                                        {{-- 
                                        <a href="{{ route('create.approve.individual.dispatch') }}">
                                            <button type="button" class="me-3 btn btn-success ">
                                                Approve Dispatches
                                            </button>
                                        </a> --}}


                                        @can('Dispatch-Create')
                                            <div class="dropdown">

                                                <button type="button" class="btn btn-primary mb-4 mr-3" data-bs-toggle="modal"
                                                    data-bs-target="#CustomerModal">
                                                    Add Dispatch
                                                </button>


                                            </div>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <!-- Table with stripped rows -->
                            <table id="Dispatch_table" class="display stripe row-border order-column" style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        <th>Dispatch No</th>
                                        <th class="text__left">Dispatch Date</th>
                                        <th>Customer Name</th>
                                        <th>Party Name</th>
                                        <th>Customer Type</th>
                                        <th class="text__left">Quantity</th>
                                        <th class="text__left">Price</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($dispatches as $dispatch)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <a
                                                    href="{{ route('dispatch_filter.report', $dispatch->id) }}">{{ $dispatch->dispatch_number ?? 'N/A' }}</a>

                                            </td>

                                            <td class="text__left">{{ date('Y-m-d', strtotime($dispatch->date)) }}</td>

                                            <td class="text__left">{{ $dispatch->customer->name ?? 'N/A' }}</td>
                                            <td class="text__left">{{ $dispatch->party->name ?? 'Direct' }}</td>
                                            <td>
                                                @foreach ($dispatch->customer->type as $index => $type)
                                                    <span>{{ $type }}@if ($index !== count($dispatch->customer->type) - 1)
                                                            ,
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </td>

                                            <td class="text__left">{{ $dispatch->total__dis_quantity }}</td>
                                            <td class="text__left">{{ $dispatch->grand_total_amount }}</td>

                                            <td>{{ ucfirst($dispatch->status ?? 'N/A') }}</td>
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        @can('Dispatch-View')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('dispatch.show', $dispatch->id) }}">
                                                                    <i class="bi bi-eye me-2"></i> View
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        {{-- @if ($dispatch->status === 'Approved')
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('invoice.create', $dispatch->id , $dispatch->customer_id) }}">
                                                                <i class="bi bi-eye me-2"></i> Invoice
                                                            </a>
                                                        </li>
                                                    @endif --}}

                                                        {{-- ✅ Create Invoice Link --}}
                                                        @if ($dispatch->status === 'Approved')
                                                        @endif

                                                        @if ($dispatch->status === 'Pending')
                                                            @if ($dispatch->dispatch_type === 'Direct')
                                                                @can('Dispatch-Direct-Edit')
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('direct-dispatch.edit', $dispatch->id) }}">
                                                                            <i class="bi bi-pencil-square me-2"></i> Edit
                                                                        </a>
                                                                    </li>
                                                                @endcan
                                                            @else
                                                                @can('Dispatch-Edit')
                                                                    <li>
                                                                        <a class="dropdown-item"
                                                                            href="{{ route('dispatch.edit', $dispatch->id) }}">
                                                                            <i class="bi bi-pencil-square me-2"></i> Edit
                                                                        </a>
                                                                    </li>
                                                                @endcan
                                                            @endif
                                                            @can('Dispatch-Delete')
                                                                <li>
                                                                    <form
                                                                        action="{{ route('dispatch.destroy', $dispatch->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                            class="dropdown-item delete-button">
                                                                            <i class="bi bi-trash me-2"></i> Delete
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            @endcan
                                                            @can('Dispatch-Approve')
                                                                <li>
                                                                    <form
                                                                        action="{{ route('dispatch.approve', $dispatch->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('POST')
                                                                        <button type="button"
                                                                            class="dropdown-item Approve-button">
                                                                            <i class="fa-solid fa-check"></i> Approve
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            @endcan
                                                        @endif
                                                        @can('Dispatch-PDF')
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

        <!-- Add Dispatch Modal -->
        <div class="modal fade" id="CustomerModal" tabindex="-1" aria-labelledby="CustomerModal" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('dispatch.create') }}" method="get">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Dispatch</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            <!-- Customer -->
                            <div class="mb-3">
                                <label for="customer_id" class="form-label">Customer Name <span
                                        class="text-danger">*</span></label>
                                <select class="form-select" id="customerSelect" name="customer_id" required>
                                    <option value="" selected disabled>Select Customer</option>
                                    @foreach ($customers->sortBy(function ($item) {
            return strtolower($item->name);
        }) as $customer)
                                        <option value="{{ $customer->id }}" data-sauda='@json($customer->sauda)'>
                                            {{ $customer->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sauda List -->
                            <div class="mb-3">
                                <label for="saudaSelect" class="form-label">Sales Order List <span
                                        class="text-danger">*</span></label>
                                <select name="sauda_id[]" id="saudaSelect" class="form-control" multiple="multiple"
                                    required>
                                    <!-- Options will be populated dynamically -->
                                </select>
                            </div>

                            <!-- Warehouse -->
                            <div class="mb-3">
                                <label>Warehouse <span class="text-danger">*</span></label>
                                <select name="warehouse_id" id="warehouse_input" class="form-select" required>
                                    <option value="" selected disabled>Select Warehouse</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">
                                            {{ $warehouse->prefix }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Next</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </main><!-- End #main -->



    <script>
        $(document).ready(function() {
            // Initialize Select2 when modal is shown
            $('#CustomerModal').on('shown.bs.modal', function() {
                // Customer select
                $('#customerSelect').select2({
                    dropdownParent: $('#CustomerModal'),
                    placeholder: "Select Customer"
                });

                // Warehouse select
                $('#warehouse_input').select2({
                    dropdownParent: $('#CustomerModal'),
                    placeholder: "Select Warehouse"
                });

                // Sauda select (multiple)
                $('#saudaSelect').select2({
                    dropdownParent: $('#CustomerModal'),
                    placeholder: "Select Sales Order",
                    multiple: true,
                    closeOnSelect: false
                });

                // Customer change event
                $('#customerSelect').on('change', function() {
                    const selectedOption = $(this).find('option:selected');
                    let saudas = [];

                    try {
                        // Safely parse the JSON data
                        const saudaData = selectedOption.data('sauda');
                        saudas = typeof saudaData === 'string' ? JSON.parse(saudaData) :
                            saudaData || [];
                    } catch (e) {
                        console.error("Error parsing sauda data:", e);
                        saudas = [];
                    }

                    // Clear and repopulate sauda options
                    $('#saudaSelect').empty();

                    saudas.forEach(function(sauda) {
                        if (sauda && sauda.id && sauda.sauda_number) {
                            $('#saudaSelect').append(
                                new Option(`${sauda.sauda_number}`, sauda.id, false,
                                    false)
                            );
                        }
                    });

                    // Refresh Select2
                    $('#saudaSelect').trigger('change');
                });
            });

            // Focus search field when any Select2 dropdown is opened
            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });
        });
    </script>
@endsection

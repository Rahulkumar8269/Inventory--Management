@extends('layouts.main')
@section('title', 'Sales Order - Inventory Management')
@section('content')
    <main id="main" class="main">
        <style>
            /* Disable hover effect */
            .no-hover:hover,
            .no-hover:focus,
            .no-hover:active {
                background-color: transparent !important;
                border-color: #0d6efd !important;
                color: #0d6efd !important;
                box-shadow: none !important;
            }
        </style>

        @include('partials.alert.index')


        <div class="dashboard-header pagetitle">
            <h1>Sales Order</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Sales Order</li>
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
                                        <h4 class="text-blue h4">Sales Order</h4>

                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">

                                        @can('Sales-Order-Approve-All')
                                            {{-- <a href="{{ route('create.approve.individual.so') }}">
                                                <button type="button" class="me-3 btn btn-success ">
                                                    Approve Sales Orders
                                                </button>
                                            </a> --}}
                                            {{-- <form action="{{ route('approve.all.so') }}" method="POST">
                                                @csrf
                                                @method('POST')
                                                <button type="button" class="btn btn-success me-3 Approve-button">
                                                    Approve All
                                                </button>
                                            </form> --}}
                                        @endcan

                                        {{-- @can('Sales-Order-Change-Status') --}}
                                        {{-- <a href="{{ route('change.status.individual.so') }}">
                                            <button type="button" class="me-3 btn btn-success ">
                                                Ready To Close
                                            </button>
                                        </a> --}}
                                        {{-- @endcan --}}


                                        @can('Sales-Order-Create')
                                            <button type="button" class="btn btn-primary mb-4 mr-3" data-bs-toggle="modal"
                                                data-bs-target="#addNewInquerryGroupModal">
                                                Add New Sales Order
                                            </button>
                                        @endcan

                                    </div>
                                </div>
                            </div>

                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="sauda_table" style="width:100%">

                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
                                        <th>Sales Order No</th>
                                        <th>Date</th>
                                        <th>Customer Name</th>
                                        <th>Customer Type</th>
                                        <th>Status</th>
                                        <th class="text__left">Sales Order <br> Qty(MT)</th>
                                        <th class="text__left">Dispatch <br> Qty(MT)</th>
                                        <th class="text__left">Pending <br>Dispatch Qty(MT)</th>
                                        <th class="text__left">Payment Term</th>
                                        <th class="text__left">FSR <br>Basic Price</th>
                                        <th class="text__left">Light Channel <br> Basic Price</th>
                                        <th class="text__left">Heavy Channel <br> Basic Price</th>
                                        {{-- <th>Total Amount</th> --}}
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($saudas as $sauda)
                                        <!-- Modal for each sauda entry -->
                                        {{-- <div class="modal fade" id="editSaudaModal-{{ $sauda->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('sauda.edit_reason', $sauda->id) }}"
                                                        method="get">
                                                        @csrf
                                                        @method('POST')

                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Reason For Update
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <!-- Remark Textarea -->
                                                            <div class="mb-3">
                                                                <label for="remark" class="form-label">Remark <span
                                                                        class="text-danger">*</span></label>
                                                                <textarea class="form-control" id="remark" name="reason_remark" rows="3" required> </textarea>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Next</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div> --}}

                                        <!-- Sauda Status Modal -->
                                        {{-- <div class="modal fade" id="saudaStatusModal_{{ $sauda->id }}" tabindex="-1"
                                            aria-labelledby="InvoiceStatusModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('sauda.status.update', $sauda->id) }}"
                                                    method="get">
                                                    @csrf

                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="InvoiceStatusModalLabel">Select
                                                                Status Type</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <!-- Status Dropdown -->
                                                            <div class="mb-3">
                                                                <label for="status" class="form-label">Select Type
                                                                    <span class="text-danger">*</span></label>
                                                                <select name="status" id="status" class="form-select"
                                                                    required>
                                                                    <option value="" selected disabled>Select Type
                                                                    </option>
                                                                    <option value="Completed">Completed
                                                                    </option>
                                                                    <option value="Closed With Condition">Close With
                                                                        Condition
                                                                    </option>
                                                                </select>
                                                            </div>

                                                            <!-- Date -->
                                                            <div class="mb-3">
                                                                <label for="status_date" class="form-label">Date</label>
                                                                <input type="date" class="form-control"
                                                                    id="status_date" name="status_date"
                                                                    value="{{ now()->format('Y-m-d') }}">
                                                            </div>

                                                            <!-- Remarks -->
                                                            <div class="mb-3">
                                                                <label for="remarks" class="form-label">Remarks</label>
                                                                <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter remarks..."></textarea>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Submit</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div> --}}

                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
                                            <td>
                                                <a
                                                    href="{{ route('sauda_filter.report', $sauda->id) }}">{{ $sauda->sauda_number ?? 'N/A' }}</a>
                                            </td>
                                            <td>{{ date('Y-m-d', strtotime($sauda->date)) }}
                                            <td>{{ $sauda->customer->name ?? '-' }}</td>
                                            <td>
                                                @foreach ($sauda->customer->type as $index => $type)
                                                    <span>{{ $type }}@if ($index !== count($sauda->customer->type) - 1)
                                                            ,
                                                        @endif
                                                    </span>
                                                @endforeach
                                            </td>
                                            <td class="text__left">

                                                <span class="text-dark">{{ $sauda->status }}</span>

                                            </td>

                                            <td class="text__left ">
                                                {{ number_format($sauda->sauda_quantity, 3) }}
                                            </td>
                                            <td class="text__left ">
                                                {{ number_format($sauda->total_dispatched_qty, 3) }}
                                            </td>
                                            <td class="text__left ">
                                                {{ number_format($sauda->sauda_quantity - $sauda->total_dispatched_qty, 3) }}
                                            </td>


                                            <td class="text__left export-sauda-qty">
                                                {{ $sauda->payment_type ?? 'N/A' }}
                                                <br>
                                                @if ($sauda->payment_type == 'Other')
                                                    {{ $sauda->other_payment_type ?? 'N/A' }}
                                                @endif
                                            </td>


                                            @php
                                                $groupQty = $sauda->sauda_quantity;
                                                $itemQty = $sauda->items->pluck('quantity')->sum();
                                                $diffQty = $groupQty - $itemQty;
                                            @endphp

                                            {{-- <td class="text__left">
                                                {{ number_format($diffQty, 3) }}
                                            </td> --}}
                                            @php
                                                $groupPrices = $sauda->groups->pluck(
                                                    'agreed_basic_price',
                                                    'sauda_group',
                                                );
                                            @endphp

                                            <td class="text__left">
                                                {{ $groupPrices['FSR'] ?? '0.000' }}
                                            </td>
                                            <td class="text__left">
                                                {{ $groupPrices['Light Channel'] ?? '0.000' }}
                                            </td>
                                            <td class="text__left">
                                                {{ $groupPrices['Heavy Channel'] ?? '0.000' }}
                                            </td>



                                            {{-- <td>₹{{ number_format($Sauda->total_amount, 2) }}</td> --}}
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        {{-- 🔍 View Sauda --}}
                                                        @can('Sales-Order-View')
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('sales-order.show', $sauda->id) }}">
                                                                    <i class="bi bi-eye me-2"></i> View
                                                                </a>
                                                            </li>
                                                        @endcan
                                                        @if ($sauda->status == 'Pending')
                                                            @can('Sales-Order-Edit')
                                                                {{-- ✏️ Edit Sauda --}}
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('sales-order.edit', $sauda->id) }}">
                                                                        <i class="bi bi-pencil-square me-2"></i> Edit
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                            {{-- 🗑️ Delete Sauda --}}
                                                            @can('Sales-Order-Delete')
                                                                <li>
                                                                    <form
                                                                        action="{{ route('sales-order.destroy', $sauda->id) }}"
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
                                                            @can('Sales-Order-Approve')
                                                                <li>
                                                                    <form action="{{ route('sauda.approve', $sauda->id) }}"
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
                                                        {{-- @can('Sauda-Approve') --}}
                                                        {{-- @endcan --}}
                                                        {{-- @if (in_array($sauda->status, ['Approved', 'Partial Dispatched']))
                                                            <li>
                                                                <a class="dropdown-item" href="#"
                                                                    data-bs-toggle="modal" data-bs-target="#statusModal"
                                                                    onclick="setStatusItemId({{ $sauda->id }}, '{{ $sauda->status }}')">
                                                                    <i class="fa-solid fa-check"></i> Status
                                                                </a>
                                                            </li>
                                                        @endif --}}

                                                        @if ($sauda->status == 'Approved' && Auth::user()->roles->pluck('name')[0] === 'Admin')
                                                            {{-- ✏️ Edit Sauda --}}
                                                            @can('Sales-Order-AfterApprove-Edit')
                                                                <li>
                                                                    {{-- <a class="dropdown-item" href="#"
                                                                        data-bs-toggle="modal"
                                                                        data-bs-target="#editSaudaModal-{{ $sauda->id }}"
                                                                        data-id="{{ $sauda->id }}">
                                                                        <i class="bi bi-pencil-square me-2"></i> Edit
                                                                    </a> --}}
                                                                    <a class="dropdown-item open-edit-modal"
                                                                        href="javascript:void(0);"
                                                                        data-id="{{ $sauda->id }}">
                                                                        <i class="bi bi-pencil-square me-2"></i> Edit
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                        @endif

                                                        @can('Sales-Order-PDF')
                                                            {{-- <li></li>
                                                            <a href="{{ route('sauda.pdf.download', $sauda->id) }}"
                                                                class="dropdown-item">
                                                                <i class="fa-solid fa-file-pdf"></i> Download
                                                            </a>
                                                            </li> --}}
                                                        @endcan
                                                        @if (in_array($sauda->status, ['Pending', 'Approved', 'Partial Dispatched']))
                                                            @can('Sales-Order-Change-Status')
                                                                <li>
                                                                    {{-- <a href="javascript:void(0);" class="dropdown-item"
                                                                        data-bs-toggle="modal" data-id="{{ $sauda->id }}"
                                                                        data-bs-target="#saudaStatusModal_{{ $sauda->id }}">
                                                                        <i class="fa-solid fa-pen-to-square"></i> Change Status
                                                                    </a> --}}
                                                                    <a class="dropdown-item open-status-modal"
                                                                        href="javascript:void(0);"
                                                                        data-id="{{ $sauda->id }}">
                                                                        <i class="fa-solid fa-pen-to-square"></i> Change Status
                                                                    </a>

                                                                </li>
                                                            @endif
                                                        @endcan

                                                    </ul>

                                            </td>
                                        </tr>
                                    @endforeach


                                    <div class="modal fade" id="genericEditModal" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form id="editSaudaForm" method="GET">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Reason For Update
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <!-- Remark Textarea -->
                                                        <div class="mb-3">
                                                            <label for="remark" class="form-label">Remark <span
                                                                    class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="remark" name="reason_remark" rows="3" required> </textarea>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Next</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="modal fade" id="genericStatusModal" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form id="statusForm" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="InvoiceStatusModalLabel">Select
                                                            Status Type</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <!-- Status Dropdown -->
                                                        <div class="mb-3">
                                                            <label for="status" class="form-label">Select Type
                                                                <span class="text-danger">*</span></label>
                                                            <select name="status" id="status" class="form-select"
                                                                required>
                                                                <option value="" selected disabled>Select Type
                                                                </option>
                                                                <option value="Completed">Completed
                                                                </option>
                                                                <option value="Closed With Condition">Close With
                                                                    Condition
                                                                </option>
                                                            </select>
                                                        </div>

                                                        <!-- Date -->
                                                        <div class="mb-3">
                                                            <label for="status_date" class="form-label">Date</label>
                                                            <input type="date" class="form-control" id="status_date"
                                                                name="status_date" value="{{ now()->format('Y-m-d') }}">
                                                        </div>

                                                        <!-- Remarks -->
                                                        <div class="mb-3">
                                                            <label for="remarks" class="form-label">Remarks</label>
                                                            <textarea class="form-control" id="remarks" name="remarks" rows="3" placeholder="Enter remarks..."></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Submit</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </tbody>
                            </table>
                            <!-- End Table with stripped rows -->

                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Add sauda status Modal -->
        @include('partials.sauda_status.modal', [
            'submitRoute' => route('sauda.status'),
            'column_name' => 'sauda_id',
            'remark_name' => 'remark',
        ])

        <!-- Add Item Group Modal -->
        <div class="modal fade" id="addNewInquerryGroupModal" tabindex="-1" aria-labelledby="addNewInquerryGroupLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('sales-order.create') }}" method="get">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addNewInquerryGroupLabel">Add
                                Customer</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="customer_id" class="form-label">Customer
                                    Name <span class="text-danger">*</span></label>
                                {{-- Customer Dropdown --}}
                                <select class="form-select" id="customer_id" name="customer_id" required>
                                    <option value="" selected disabled>Select Customer
                                        Name</option>
                                    @foreach ($customers->sortBy(function ($item) {
            return strtolower($item->name);
        }) as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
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
            // Edit Modal Logic
            $(document).on('click', '.open-edit-modal', function() {
                let saudaId = $(this).data('id');
                // Laravel route ko update karein
                let actionUrl = "{{ route('sauda.edit_reason', ':id') }}".replace(':id', saudaId);

                $('#editSaudaForm').attr('action', actionUrl);
                $('#genericEditModal').modal('show');
            });

            // Status Modal Logic
            $(document).on('click', '.open-status-modal', function() {
                let saudaId = $(this).data('id');
                let actionUrl = "{{ route('sauda.status.update', ':id') }}".replace(':id', saudaId);

                $('#statusForm').attr('action', actionUrl);
                $('#genericStatusModal').modal('show');
            });
        });



        $(document).ready(function() {

            $('#addNewInquerryGroupModal').on('shown.bs.modal', function() {
                $('#customer_id').select2({
                    dropdownParent: $('#addNewInquerryGroupModal')
                });
                $('#enquiry_id').select2({
                    dropdownParent: $('#addNewInquerryGroupModal')
                });
            });

            $(document).on('select2:open', () => {
                document.querySelector('.select2-search__field').focus();
            });

        });
    </script>

@endsection

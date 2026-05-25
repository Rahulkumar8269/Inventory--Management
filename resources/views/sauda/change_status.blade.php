@extends('layouts.main')
@section('title', 'Create Approve Individual - Inventory Management')
@section('content')

    <main id="main" class="main">

        @include('partials.alert.index')

        <style>
            .sticky-header thead th {
                position: sticky;
                top: 0;
                background: white;
                /* header white dikhna chahiye */
                z-index: 10;
                /* row upar aaye */
            }

            .big-check {
                transform: scale(1.6);
                margin: 6px;
                cursor: pointer;
            }

            /* First column (checkbox column) ke sorting icon ko hide kare */
            table.dataTable thead th:nth-child(1) .dt-column-order {
                display: none !important;
            }
        </style>

        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Approve Sales Order</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('sales-order.index') }}">Sales Order</a></li>
                        <li class="breadcrumb-item active">Approve Sales Order</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('sales-order.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <form action="{{ route('store.sales.order.status') }}" method="POST" enctype="multipart/form-data"
                id="saudaForm">
                @csrf

                <div class="row">

                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <div class="row mt-5 align-items-center">

                                    <!-- Left Side Title -->
                                    <div class="col-md-6 col-sm-12">
                                        <h4 class="text-blue h4 mb-0">Sales Order Details</h4>
                                    </div>

                                    <!-- Right Side Buttons (Same Line) -->
                                    <div class="col-md-6 col-sm-12 text-end">
                                        <a href="{{ route('sales-order.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                        <button type="button" class="btn btn-success" id="Approve-button">Change</button>
                                    </div>

                                    <hr class="mt-2 mb-2">
                                </div>

                                {{-- <div style="max-height: 1500px; overflow-y: auto;"> --}}
                                <!-- Table with stripped rows -->
                                <table id="saudaTable" class="table display stripe row-border order-column sticky-header"
                                    style="width:100%">
                                    <thead>
                                        <tr>
                                            <th class="no-sort text__left"><input class="big-check" type="checkbox"
                                                    id="selectAll">
                                            </th>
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($saudas as $sauda)
                                            <tr>
                                                <td class="text__left">
                                                    <input type="checkbox" name="selected_ids[]" class="row-check big-check"
                                                        value="{{ $sauda->id }}">
                                                </td>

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

                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <!-- End Table with stripped rows -->

                                {{-- </div>      --}}

                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </section>

    </main>



    <script>
        let table; // 👈 GLOBAL table  
        let selectedIds = new Set(); // 👈 GLOBAL selected IDs

        $(document).ready(function() {

            // Initialize DataTable
            table = new DataTable("#saudaTable", {
                responsive: true,
                fixedHeader: true,
                paging: true,
                scrollCollapse: false,
                scrollX: true,
                scrollY: 520,
                lengthMenu: [
                    [10, 25, 50, -1],
                    [10, 25, 50, "All"],
                ],
                columnDefs: [{
                    targets: 0,
                    orderable: false
                }]
            });

            // Restore checked rows on pagination redraw
            $('#saudaTable').on('draw.dt', function() {

                table.$('.row-check').each(function() {
                    let id = $(this).val();
                    $(this).prop("checked", selectedIds.has(id));
                });

                updateSelectAll();
            });

            // Individual checkbox click
            $('#saudaTable').on('change', '.row-check', function() {
                let id = $(this).val();

                if (this.checked) selectedIds.add(id);
                else selectedIds.delete(id);

                updateSelectAll();
            });

            // SELECT ALL click
            $('#selectAll').on('change', function() {
                let checked = this.checked;

                table.$('.row-check').each(function() {
                    let id = $(this).val();
                    $(this).prop("checked", checked);

                    if (checked) selectedIds.add(id);
                    else selectedIds.delete(id);
                });
            });

            // Update SelectAll checkbox correctly
            function updateSelectAll() {
                let total = table.$('.row-check').length;
                let checked = table.$('.row-check:checked').length;

                $('#selectAll').prop("checked", total > 0 && total === checked);
            }


            // APPROVE BUTTON
            $('#Approve-button').on('click', function(e) {
                e.preventDefault();

                let form = $('#saudaForm');

                Swal.fire({
                    title: "Are you sure?",
                    text: "Do you want to change the status of the selected Sales Orders as Completed?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, Approve",
                    cancelButtonText: "Cancel",
                }).then((result) => {

                    if (result.isConfirmed) {

                        form.find('input[name="selected_ids[]"]').remove();

                        selectedIds.forEach(id => {
                            form.append(
                                `<input type="hidden" name="selected_ids[]" value="${id}">`
                            );
                        });

                        form.submit();
                    }
                });
            });

        });
    </script>



@endsection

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
            <form action="{{ route('store.individual.so.approve') }}" method="POST" enctype="multipart/form-data"
                id="saudaForm">
                @csrf

                <div class="row">

                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <div class="row mt-5 ">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="pd-20">
                                            <h4 class="text-blue h4">Sales Order Details</h4>
                                        </div>
                                    </div>
                                    <hr class="mt-0 mb-2">
                                </div>
                                <div style="max-height: 1500px; overflow-y: auto;">
                                    <!-- Table with stripped rows -->
                                    <table class="table display stripe row-border order-column sticky-header"
                                        style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="text__left"><input class="big-check" type="checkbox"
                                                        id="selectAll"></th>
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
                                                        <input type="checkbox" name="selected_ids[]"
                                                            class="row-check big-check" value="{{ $sauda->id }}">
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

                                </div>
                                <div class="text-end p-4">
                                    <a href="{{ route('sales-order.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                    <button type="button" class="btn btn-success  Approve-button">Approve</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </section>

    </main>

    <script>
        // Select All
        document.getElementById('selectAll').addEventListener('change', function() {
            let checkboxes = document.querySelectorAll('.row-check');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });

        // Uncheck "Select All" if any row unchecked
        document.querySelectorAll('.row-check').forEach(cb => {
            cb.addEventListener('change', function() {
                let all = document.querySelectorAll('.row-check').length;
                let checked = document.querySelectorAll('.row-check:checked').length;

                document.getElementById('selectAll').checked = (all === checked);
            });
        });
    </script>

@endsection

@extends('layouts.main')
@section('title', 'Create Approve Stock Adjustment - Inventory Management')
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
                <h1>Approve Stock Adjustment</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('stocks-adjustment.index') }}">Stock Adjustment</a></li>
                        <li class="breadcrumb-item active">Approve Stock Adjustment</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('stocks-adjustment.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <form action="{{ route('store.approve.stock_adj') }}" method="POST" enctype="multipart/form-data"
                id="saudaForm">
                @csrf

                <div class="row">

                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <div class="row mt-5 ">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="pd-20">
                                            <h4 class="text-blue h4">Stock Adjustment Details</h4>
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
                                                <th>WareHouse</th>
                                                <th>Item Group</th>
                                                <th>Item Name</th>
                                                <th class="text__left">Item Size (mm)</th>
                                                <th class="text__left">Length</th>
                                                {{-- <th class="text__left">Weight</th> --}}
                                                <th class="text__left">Quantity(MT)</th>
                                                <th>Type</th>
                                                <th>Remark</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($stocks as $stock)
                                                <tr>
                                                    <td class="text__left">
                                                        <input type="checkbox" name="selected_ids[]"
                                                            class="row-check big-check" value="{{ $stock->id }}">
                                                    </td>

                                                    <td>{{ $stock->warehouse->prefix ?? 'N/A' }}</td>
                                                    <td>{{ $stock->itemName->item_group ?? 'N/A' }}</td>
                                                    <td>{{ $stock->itemName->name ?? 'N/A' }}</td>
                                                    <td class="text__left">{{ $stock->size->size ?? 'N/A' }}</td>
                                                    {{-- <td class="text__left">{{ $stock->weight ?? 'N/A' }}</td> --}}
                                                    <td class="text__left">{{ $stock->length ?? 'N/A' }}</td>
                                                    <td class="text__left">{{ $stock->quantity }}</td>
                                                    <td>{{ ucfirst($stock->type ?? 'N/A') }}</td>
                                                    <td>{{ $stock->remark ?? 'N/A' }}</td>
                                                    <td>{{ ucfirst($stock->status ?? 'N/A') }}</td>

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <!-- End Table with stripped rows -->

                                </div>
                                <div class="text-end p-4">
                                    <a href="{{ route('stocks-adjustment.index') }}"
                                        class="btn btn-secondary me-2">Cancel</a>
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

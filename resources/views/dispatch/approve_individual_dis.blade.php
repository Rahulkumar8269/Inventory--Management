@extends('layouts.main')
@section('title', 'Create Approve Dispatch - Inventory Management')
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
                <h1>Approve Dispatch </h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dispatch.index') }}">Dispatch</a></li>
                        <li class="breadcrumb-item active">Approve Dispatch </li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('dispatch.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <form action="{{ route('store.approve.dispatch') }}" method="POST" enctype="multipart/form-data"
                id="saudaForm">
                @csrf

                <div class="row">

                    <div class="col-lg-12">

                        <div class="card">
                            <div class="card-body">
                                <div class="row mt-5 ">
                                    <div class="col-md-6 col-sm-12">
                                        <div class="pd-20">
                                            <h4 class="text-blue h4">Dispatch Details</h4>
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
                                                <th>Dispatch No</th>
                                                <th class="text__left">Dispatch Date</th>
                                                <th>Customer Name</th>
                                                <th>Party Name</th>
                                                <th>Customer Type</th>
                                                <th class="text__left">Quantity</th>
                                                <th class="text__left">Price</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($dispatches as $dispatch)
                                                <tr>
                                                    <td class="text__left">
                                                        <input type="checkbox" name="selected_ids[]"
                                                            class="row-check big-check" value="{{ $dispatch->id }}">
                                                    </td>

                                                    <td>
                                                        <a
                                                            href="{{ route('dispatch_filter.report', $dispatch->id) }}">{{ $dispatch->dispatch_number ?? 'N/A' }}</a>

                                                    </td>

                                                    <td class="text__left">{{ date('Y-m-d', strtotime($dispatch->date)) }}
                                                    </td>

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

                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <!-- End Table with stripped rows -->

                                </div>
                                <div class="text-end p-4">
                                    <a href="{{ route('dispatch.index') }}" class="btn btn-secondary me-2">Cancel</a>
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

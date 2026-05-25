@extends('layouts.main')
@section('title', 'Stock Adjustment - Inventory Management')
@section('content')
    <main id="main" class="main">

        @include('partials.alert.index')



        @if ($message = Session::get('error'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: @json($message),
                        confirmButtonColor: '#d33'
                    });
                });
            </script>
        @endif


        <div class="dashboard-header pagetitle">
            <h1>Stock Adjustment </h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Stocks Adjustment</li>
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
                                        <h4 class="text-blue h4">Stocks Adjustment</h4>

                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-12 d-flex justify-content-end ">
                                    <div class="btn-group">
                                        @can('StockAdjustment-Approve-All')
                                            {{-- <a href="{{ route('create.approve.stock_adj') }}">
                                                <button type="button" class="me-3 btn btn-success ">
                                                    Approve Stocks Adjustments
                                                </button>
                                            </a> --}}
                                            <form action="{{ route('approve.all.stocks-adjustment') }}" method="POST">
                                                @csrf
                                                @method('POST')
                                                <button type="button" class="btn btn-success me-3 Approve-button">
                                                    Approve All
                                                </button>
                                            </form>
                                        @endcan


                                        @can('StockAdjustment-Create')
                                            <a class="btn btn-primary mb-4 mr-3 "
                                                href="{{ route('stocks-adjustment.create') }}">Create
                                                Stocks Adjustment</a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            <!-- Table with stripped rows -->
                            <table class="display stripe row-border order-column" id="stocks__adjustment_table"
                                style="width:100%">
                                <thead>
                                    <tr>
                                        <th class="text__left">S. No</th>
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
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($stocks as $index => $stock)
                                        <tr>
                                            <td class="text__left">{{ $loop->iteration }}</td>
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
                                            <td>
                                                <div class="dropdown">
                                                    <button class="btn btn-light border-0" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-three-dots-vertical"></i>
                                                    </button>
                                                    @if ($stock->status !== 'approved')
                                                        <ul class="dropdown-menu dropdown-menu-end">
                                                            @can('StockAdjustment-Edit')
                                                                <li>
                                                                    <a class="dropdown-item"
                                                                        href="{{ route('stocks-adjustment.edit', $stock->id) }}">
                                                                        <i class="bi bi-pencil-square me-2"></i> Edit
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                            @can('StockAdjustment-Delete')
                                                                <li>
                                                                    <form
                                                                        action="{{ route('stocks-adjustment.destroy', $stock->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="button"
                                                                            class="dropdown-item  delete-button">
                                                                            <i class="bi bi-trash me-2"></i> Delete
                                                                        </button>
                                                                    </form>
                                                                </li>
                                                            @endcan
                                                            @can('StockAdjustment-Approve')
                                                                <li>
                                                                    <form
                                                                        action="{{ route('stocks-adjustment.approve', $stock->id) }}"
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


                                                        </ul>
                                                    @endif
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

@extends('layouts.main')
@section('title', 'Show Item Basic Price - Inventory Management')
@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Item Basic Price Details</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('item-name.index', ['active_tab' => 'item-price']) }}">Item
                                Basic Price</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                <a href="{{ route('item-name.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mt-4 overflow-auto" style="max-height: 600px;">
                                    <h3 class="mb-4">Item Name Details</h3>

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th>Item Name</th>
                                                <td>{{ $item->itemName->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Basic Price</th>
                                                <td>{{ $item->new_price ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Date</th>
                                                <td>{{ date('d-M-Y h:i A', strtotime($item->updated_at)) ?? 'N/A' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Remark</th>
                                                <td>{{ $item->remark ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td>{{ $item->status ?? 'N/A' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-5">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-12 mt-4 overflow-auto" style="max-height: 600px;">
                                    <h3 class="mb-4">Item Basic Price Update Details</h3>

                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>S No.</th>
                                                <th>User</th>
                                                <th>Item Name</th>
                                                <th>Old Price</th>
                                                <th>New Price</th>
                                                <th>Date</th>
                                                <th>Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($prices as $price)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $price->user->name }} {{ $price->user->last_name ?? '' }}
                                                    </td>
                                                    <td>{{ $price->itemName->name }}</td>
                                                    <td>{{ $price->old_price }}</td>
                                                    <td>{{ $price->new_price }}</td>
                                                    <td>{{ date('d-M-Y h:i A', strtotime($price->updated_at)) ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $price->remark ?? 'N/A' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center text-muted">No price update
                                                        details found.</td>

                                                </tr>
                                            @endforelse


                                        </tbody>
                                    </table>


                                    <a href="{{ route('item-name.index', ['active_tab' => 'item-price']) }}"
                                        class="btn btn-secondary mt-3">Back</a>
                                </div>

                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </section>

    </main><!-- End #main -->
@endsection

@extends('layouts.main')
@section('title', 'Show Item Name - Inventory Management')
@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle">
            <h1>Item Name Details</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('item-name.index') }}">Item Name</a></li>
                    <li class="breadcrumb-item active">Details</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->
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
                                                <td>{{ $item->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Basic Price</th>
                                                <td>{{ $item->price ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Date</th>
                                                <td>{{ date('d-M-Y', strtotime($item->date)) ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Remark</th>
                                                <td>{{ $item->remark ?? 'N/A' }}</td>
                                            </tr>
                                            {{-- <tr>
                                                <th>Status</th>
                                                <td>
                                                    @if ($item->deleted_at)
                                                        InActive
                                                    @else
                                                        Active
                                                    @endif
                                                </td>
                                            </tr> --}}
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
                                                <th>Previous Price</th>
                                                <th>New Price</th>
                                                <th>Date</th>
                                                <th>Remark</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($prices as $price)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $price->user->name }} {{ $price->user->last_name ?? '' }}</td>
                                                    <td>{{ $price->itemName->name }}</td>
                                                    <td>{{ $price->old_price }}</td>
                                                    <td>{{ $price->new_price }}</td>
                                                    <td>{{ date('d-M-Y h:i A', strtotime($price->created_at)) ?? 'N/A' }}
                                                    </td>
                                                    <td>{{ $price->remark ?? 'N/A' }}</td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>


                                    <a href="{{ route('item-name.index') }}" class="btn btn-secondary mt-3">Back</a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </section>

    </main><!-- End #main -->
@endsection

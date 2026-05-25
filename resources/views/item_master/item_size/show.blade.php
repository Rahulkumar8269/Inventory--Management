@extends('layouts.main')
@section('title', 'Show Item Size - Inventory Management')
@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Item Size Details</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('item-size.index') }}">Item Size</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                <a href="{{ route('item-size.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mt-5 overflow-auto" style="max-height: 600px;">
                                    <h3 class="mb-4">Item Size Details</h3>

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th>Item Name</th>
                                                <td>{{ $item->item_name->name }} ({{ $item->item_name->item_group }})
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Size</th>
                                                <td>{{ $item->size }}</td>
                                            </tr>

                                            <tr>
                                                <th>Rate (₹)</th>
                                                <td>{{ $item->price }}</td>
                                            </tr>
                                            <tr>
                                                <th>Remark</th>
                                                <td>{{ $item->remark ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Status</th>
                                                <td>
                                                    @if ($item->deleted_at)
                                                        InActive
                                                    @else
                                                        Active
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>

                                    <a href="{{ route('item-size.index') }}" class="btn btn-secondary mt-3">Back</a>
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

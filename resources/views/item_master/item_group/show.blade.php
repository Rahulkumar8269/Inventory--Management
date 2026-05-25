@extends('layouts.main')
@section('title', 'Show Item Category - Inventory Management')
@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Item Master Details</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('item-group.index') }}">Item Master</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                <a href="{{ route('item-group.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mt-5 overflow-auto" style="max-height: 600px;">
                                    <h3 class="mb-4">Item Master Details</h3>

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th>Item Name</th>
                                                <td>{{ $item->item_name->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Item Size</th>
                                                <td>
                                                    <ul class="mb-0 list-unstyled">
                                                        @php
                                                            $total = 0;
                                                        @endphp
                                                        @foreach ($sizes as $size)
                                                            <li class="border rounded p-2 mb-2 bg-light d-inline-block">
                                                                {{ $size->size }}
                                                            </li>
                                                            @php
                                                                $total++;
                                                            @endphp
                                                            @if ($total % 6 == 0)
                                                                <br>
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Price</th>
                                                <td>{{ $item->price ?? 0 }}</td>
                                            </tr>
                                            <tr>
                                                <th>Rate</th>
                                                <td>{{ $item->rate ?? 0 }}</td>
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
                                            <tr>
                                                <th>Remark</th>
                                                <td>{{ $item->remark ?? 'N/A' }}</td>
                                            </tr>

                                        </tbody>
                                    </table>

                                    <a href="{{ route('item-group.index') }}" class="btn btn-secondary mt-3">Back</a>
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

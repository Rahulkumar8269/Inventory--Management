@extends('layouts.main')
@section('title', 'Create Item Basic Price - Inventory Management')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Add New Item Basic Price</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('item-name.index', ['active_tab' => 'item-price']) }}">Item
                                Basic
                                Price</a></li>
                        <li class="breadcrumb-item active">Add</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                <a href="{{ route('item-name.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add New Item Basic Price</h4>

                            <!-- Multi Columns Form -->
                            <form action="{{ route('item-price.store') }}" method="POST">
                                @csrf

                                <!-- Row 1 -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Item Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Enter Gruop Name"
                                            value="{{ $item_name->name }}" readonly>
                                        <input type="hidden" name="item_name_id" value="{{ $item_name->id }}">
                                        @error('name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="price" class="form-label">Basic Price<span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="price" value="{{ $item_name->price }}"
                                            class="form-control" placeholder="Enter Basic Price" value="{{ old('price') }}"
                                            required oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''">
                                        @error('price')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @php
                                        $date = date('Y-m-d');
                                    @endphp
                                    <div class="col-md-6 mt-4">
                                        <label for="date" class="form-label">Date</label>

                                        <input type="date" name="date" class="form-control"
                                            value="{{ $date }}" readonly>

                                        @error('date')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea name="remark" rows="3" class="form-control" rows="1" placeholder="Enter remarks...">{{ old('remark', $item_name->remark) }}</textarea>
                                        @error('remark')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-end mt-5 mb-5">
                                    <a href="{{ route('item-name.index', ['active_tab' => 'item-price']) }}"
                                        class="btn btn-secondary me-3 px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5">Save</button>
                                </div>
                            </form><!-- End Multi Columns Form -->

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->
@endsection

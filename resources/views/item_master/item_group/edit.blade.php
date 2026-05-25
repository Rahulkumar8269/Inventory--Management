@extends('layouts.main')
@section('title', 'Edit Item Category - Inventory Management')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        @if ($message = Session::get('error'))
            <div class="tt active">
                <div class="tt-content">
                    <i class="fas fa-solid fa-exclamation exclamation update"></i>
                    <div class="message">
                        <span class="text text-1">Error</span>
                        <span class="text text-2"> {{ $message }}</span>
                    </div>
                </div>
                <i class="fa-solid fa-xmark close"></i>
                <div class="pg active"></div>
            </div>
        @endif
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Edit Item Category</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('item-group.index') }}">Item Category</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                <a href="{{ route('item-group.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Edit Item Category</h4>

                            <!-- Form Start -->
                            <form action="{{ route('item-group.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Category Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $item->name) }}" required>
                                        @error('name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="item_name_id" class="form-label">Item Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" value="{{ $item->item_name->name }}"
                                            readonly>
                                        <input type="hidden" name="item_name_id" value="{{ $item->item_name_id }}">
                                        @error('item_name_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    @include('partials.item_name')

                                    <div class="col-md-6 mt-4">
                                        <label for="price" class="form-label">Basic Price </label>
                                        <input type="number" class="form-control" placeholder="Enter Basic Price"
                                            value="{{ old('price', $item->item_name->price) }}"
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''" readonly>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="rate" class="form-label">Rate (₹)<span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="rate" class="form-control" placeholder="Enter Rate"
                                            value="{{ old('rate', $item->rate) }}" required
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''">
                                        @error('rate')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-md-6 mt-4">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea name="remark" class="form-control" rows="3">{{ old('remark', $item->remark) }}</textarea>
                                        @error('remark')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-end mt-4">
                                    <a href="{{ route('item-group.index') }}"
                                        class="btn btn-secondary me-3 px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5">Update</button>
                                </div>
                            </form><!-- End Form -->
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection

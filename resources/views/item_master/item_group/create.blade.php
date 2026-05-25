@extends('layouts.main')
@section('title', 'Create Item Category - Inventory Management')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Add New Item Category</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('item-group.index') }}">Item Category</a></li>
                        <li class="breadcrumb-item active">Add</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                <a href="{{ route('item-group.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div><!-- End Page Title -->
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add New Item</h4>

                            <!-- Multi Columns Form -->
                            <form action="{{ route('item-group.store') }}" method="POST">
                                @csrf
                                <!-- Row 1 -->
                                <div class="row mb-3">

                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Category Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name') }}" placeholder="Enter Category Name" required>
                                        @error('name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Item Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Enter Category Name"
                                            value="{{ $item_name->name }}" readonly>
                                        <input type="hidden" name="item_name_id" value="{{ $item_name->id }}">

                                    </div>


                                    @include('partials.item_name')


                                    <div class="col-md-6 mt-4">
                                        <label for="price" class="form-label">Basic Price </label>
                                        <input type="number" class="form-control" placeholder="Enter Basic Price"
                                            value="{{ old('price', $item_name->price) }}"
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''" readonly>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="rate" class="form-label">Rate (₹)<span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="rate" class="form-control" placeholder="Enter Rate"
                                            value="{{ old('rate') }}" required
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''">
                                        @error('rate')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea name="remark" rows="3" class="form-control" rows="1" placeholder="Enter remarks...">{{ old('remark') }}</textarea>
                                        @error('remark')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-end mt-4">
                                    <a href="{{ route('item-group.index') }}"
                                        class="btn btn-secondary  me-3 px-4">Cancel</a>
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

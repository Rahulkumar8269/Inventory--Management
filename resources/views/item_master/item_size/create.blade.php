@extends('layouts.main')
@section('title', 'Create Item Size - Inventory Management')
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
                <h1>Add New Item Size</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('item-size.index') }}">Item Size</a></li>
                        <li class="breadcrumb-item active">Add</li>
                    </ol>
                </nav>
            </div><!-- End Page Title -->
            <div>
                <a href="{{ route('item-size.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add New Item</h4>

                            <!-- Multi Columns Form -->
                            <form action="{{ route('item-size.store') }}" method="POST">
                                @csrf
                                <!-- Row 1 -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label for="item_name_id" class="form-label">Item Name<span
                                                class="text-danger">*</span></label>

                                        <select class="form-control" name="item_name_id" id="item_name_input" required>
                                            <option value="" selected disabled>Select Item Name</option>
                                            @foreach ($itemNames as $itemName)
                                                <option value="{{ $itemName->id }}"
                                                    {{ old('item_name_id') == $itemName->id ? 'selected' : '' }}>
                                                    {{ $itemName->name }} ({{ $itemName->item_group }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('item_name_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="size" class="form-label">Size <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="size" class="form-control" placeholder="Enter Size"
                                            value="{{ old('size') }}" required>
                                        @error('size')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- <div class="col-md-6 mt-4">
                                        <label for="weight" class="form-label">Weight  </label>
                                        <input type="text" name="weight" class="form-control" placeholder="Enter Weight"
                                            value="{{ old('weight') }}"  
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,3}/)?.[0] ?? ''">
                                        @error('weight')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div> --}}

                                    {{-- <div class="col-md-6 mt-4">
                                        <label for="price" class="form-label">Rate (₹)<span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="price" step="0.01" class="form-control"
                                            placeholder="Enter Price" value="{{ old('price') }}" required
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''">
                                        @error('price')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div> --}}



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
                                    <a href="{{ route('item-size.index') }}"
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

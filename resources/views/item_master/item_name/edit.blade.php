@extends('layouts.main')
@section('title', 'Edit Item Name - Inventory Management')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        <div class="dashboard-header pagetitle">
            <h1>Edit Item Name</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('item-name.index') }}">Item Name</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Update Item Name</h4>

                            <form action="{{ route('item-name.update', $item->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Row 1 -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label>Item Name Group <span class="text-danger">*</span></label>
                                        <select class="form-select" disabled>
                                            <option value="" selected disabled>Select Item Name Group</option>
                                            <option value="FSR" {{ $item->item_group == 'FSR' ? 'Selected' : '' }}>
                                                FSR</option>
                                            <option value="Light Channel"
                                                {{ $item->item_group == 'Light Channel' ? 'Selected' : '' }}>
                                                Light Channel</option>
                                            <option value="Heavy Channel"
                                                {{ $item->item_group == 'Heavy Channel' ? 'Selected' : '' }}>
                                                Heavy Channel</option>


                                        </select>
                                        <input type="text" name="item_group" class="form-control" hidden>
                                    </div>


                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Item Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Enter Item Name" value="{{ old('name', $item->name) }}" readonly>
                                        @error('name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6  mt-4">
                                        <label for="price" class="form-label">Basic Price <span
                                                class="text-danger">*</span>
                                            <span class="text-muted">The basic price is common for all
                                                <b>{{ $item->item_group }}</b> groups and will be updated from here.</span>
                                        </label>
                                        <input type="text" name="price" class="form-control"
                                            placeholder="Enter Basic Price" value="{{ old('price', $item->price) }}"
                                            required oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''">
                                        @error('price')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="date" class="form-label">Date</label>

                                        <input type="date" name="date" class="form-control"
                                            value="{{ $item->date }}" readonly>

                                        @error('date')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>



                                    <div class="col-md-6 mt-4">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea name="remark" rows="3" class="form-control" rows="1" placeholder="Enter remarks...">{{ old('remark', $item->remark) }}</textarea>
                                        @error('remark')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-end mt-5 mb-5">
                                    <a href="{{ route('item-name.index') }}" class="btn btn-secondary me-3 px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5">Update</button>
                                </div>
                            </form><!-- End Form -->

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->
@endsection

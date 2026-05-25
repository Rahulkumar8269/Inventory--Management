@extends('layouts.main')
@section('title', 'Edit Stock - Inventory Management')

@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        <div class="dashboard-header pagetitle">
            <h1>Edit Stock</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('stocks.index') }}">Stock Management</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="card ">
                        <div class="card-body">
                            <h4 class="card-title">Edit Stock Entry</h4>

                            <form action="{{ route('stocks.update', $stock->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <!-- Row 1 -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label>WareHouse<span class="text-danger">*</span></label>
                                        <select name="warehouse_id" id="warehouse_input" class="form-select" required>
                                            <option value="{{ $stock->warehouse->id }}" selected>
                                                {{ $stock->warehouse->prefix }}
                                            </option>
                                            {{-- @foreach ($warehouses as $warehouse)
                                                @if ($warehouse->id != $stock->warehouse->id)
                                                    <option value="{{ $warehouse->id }}">
                                                        {{ $warehouse->prefix }}</option>
                                                @endif
                                            @endforeach --}}
                                        </select>
                                        @error('warehouse_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Item Name <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" name="item_name_id" id="item_name_input"
                                            onchange="getItem(this.value)" required>
                                            <option value="{{ $stock->itemName->id }}" selected>
                                                {{ $stock->itemName->name }}
                                            </option>
                                            {{-- @foreach ($itemNames as $itemName)
                                                @if ($itemName->id != $stock->itemName->id)
                                                    <option value="{{ $itemName->id }}">{{ $itemName->name }}</option>
                                                @endif
                                            @endforeach --}}
                                        </select>

                                        @error('item_name_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="item_size_input" class="form-label">Item Size <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" name="size_id" id="item_size_input"
                                            onchange="getWeight(this.value)" required>
                                            <option value="{{ $stock->size->id }}" selected>
                                                {{ $stock->size->size }} ( {{ $stock->size->weight }} )
                                            </option>
                                            {{-- @foreach ($itemSizes as $itemSize)
                                                @if ($itemSize->id != $stock->size->id)
                                                    <option value="{{ $itemSize->id }}">{{ $itemSize->size }} (
                                                        {{ $itemSize->weight }} )</option>
                                                @endif
                                            @endforeach --}}
                                        </select>
                                        @error('size_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-md-6 mt-4">
                                        <label for="weight" class="form-label">Weight </label>
                                        <input type="number" name="weight" id="weight_input" value="{{ $stock->weight }}"
                                            class="form-control" readonly>


                                        @error('weight')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="date" class="form-label">Quantity (MT)<span
                                                class="text-danger">*</span></label>

                                        <input type="text" name="actual_quantity" value="{{ $stock->quantity }}"
                                            class="form-control" placeholder="Enter Quantity" required
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,3}/)?.[0] ?? ''">

                                        @error('date')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea name="remark" rows="3" class="form-control" rows="1" placeholder="Enter remarks..."> {{ $stock->remark }}</textarea>
                                        @error('remark')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-end mt-5 mb-5">
                                    <a href="{{ route('stocks.index') }}" class="btn btn-secondary me-3 px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5">Save</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>



@endsection

@extends('layouts.main')
@section('title', 'Add New Stock - Inventory Management')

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
                <h1>Add New Stock</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('stocks.index') }}">Stock Management</a></li>
                        <li class="breadcrumb-item active">Add </li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('stocks.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <form action="{{ route('stocks.store') }}" method="POST">
                        @csrf
                        <div class="card ">
                            <div class="card-body">
                                <h4 class="card-title">Create New Stock</h4>
                                <!-- Row 1 -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label>Created By<span class="text-danger">*</span></label>
                                        <select name="user_id" id="stk_user_id" class="form-select" required>
                                            <option value="" selected disabled>Select
                                                Created By</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ Auth::id() == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }} {{ $user->last_name ?? ' ' }}</option>
                                            @endforeach
                                        </select>
                                        @error('user_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label>WareHouse<span class="text-danger">*</span></label>
                                        <select name="warehouse_id" id="warehouse_input" class="form-select" required>
                                            <option value="" selected disabled>Select
                                                Warehouse</option>
                                            @foreach ($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}">
                                                    {{ $warehouse->prefix }}</option>
                                            @endforeach
                                        </select>
                                        @error('warehouse_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-3">
                                        <label>Stock Date <span class="text-danger">*</span></label>
                                        <input type="date" name="date" class="form-control"
                                            value="{{ date('Y-m-d') }}" required>
                                    </div>

                                </div>
                            </div>
                        </div>
                        @include('partials.stock_item.create')
                    </form>
                </div>
            </div>
        </section>
    </main>


    <script>
        // 🔹 Fetch sizes based on selected item
        // Fetch sizes when item is selected

        function getItem(itemId) {
            $('#item_size_input').html('<option value="">Loading sizes...</option>');

            $.ajax({
                url: '/get-sizes-for-stock/' + itemId,
                method: 'GET',
                success: function(response) {
                    let options = '<option value="">Select Item Size</option>';
                    if (response.sizes && response.sizes.length > 0) {
                        response.sizes.forEach(function(size) {
                            options +=
                                `<option value="${size.id}">${size.size}</option>`;
                        });
                    } else {
                        options = '<option value="">No sizes found</option>';
                    }
                    $('#item_size_input').html(options);
                },
                error: function() {
                    $('#item_size_input').html('<option value="">Error Loading Sizes</option>');
                }
            });
        }


        function getWeight(sizeId) {
            $('#weight_input').val(''); // optional: show Loading...

            $.ajax({
                url: '/get-weight-by-size/' + sizeId,
                method: 'GET',
                success: function(response) {
                    $('#weight_input').val(response.weight ?? '');
                },
                error: function() {
                    $('#weight_input').val('');
                }
            });
        }
    </script>

@endsection

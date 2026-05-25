@extends('layouts.main')
@section('title', 'Add Stock Adjustment - Inventory Management')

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
                <h1>Add Stock Adjustment</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('stocks-adjustment.index') }}">Stock Adjustment</a>
                        </li>
                        <li class="breadcrumb-item active">Add</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('stocks-adjustment.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>



        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="card ">
                        <div class="card-body">
                            <h4 class="card-title">Create Stock Adjustment</h4>

                            <form action="{{ route('stocks-adjustment.store') }}" method="POST">
                                @csrf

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
                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Item Name <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" name="item_name_id" id="item_name_input"
                                            onchange="getItem(this.value)" required>
                                            <option value="" selected disabled>Select Item Name</option>
                                            @foreach ($itemNames as $itemName)
                                                <option value="{{ $itemName->id }}">{{ $itemName->name }}</option>
                                            @endforeach
                                        </select>

                                        @error('item_name_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="item_size_input" class="form-label">Item Size <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select" name="size_id" id="item_size_input"
                                            onchange="change_type()" required>
                                            {{-- onchange="getWeight(this.value)" required> --}}
                                            <option value="" selected disabled>Select Size Name</option>
                                        </select>
                                        @error('size_id')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    <div class="col-md-6 mt-4">
                                        <label for="item_length_input" class="form-label">Length <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="length" class="form-control" id="item_length_input"
                                            placeholder="Enter Length" required oninput="change_type()">

                                        @error('length')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>


                                    {{-- <div class="col-md-6 mt-4">
                                        <label for="weight" class="form-label">Weight </label>
                                        <input type="number" name="weight" id="weight_input" class="form-control"
                                            readonly>


                                        @error('weight')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div> --}}

                                    <div class="col-md-6 mt-4">
                                        <label for="quantity" class="form-label">Quantity (MT)<span
                                                class="text-danger">*</span></label>

                                        <input type="text" name="quantity" class="form-control" id="quantity"
                                            placeholder="Enter Quantity" required
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,3}/)?.[0] ?? '';check_stock_qty()">

                                        @error('quantity')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label>Type <span class="text-danger">*</span></label>
                                        <select name="type" class="form-select" id="stk_type" required
                                            onchange="check_stock_qty()">
                                            <option value="" selected disabled>Select
                                                Type </option>
                                            <option value="addition">Addition (+)</option>
                                            <option value="subtraction">Subtraction (−)</option>

                                        </select>
                                        @error('type')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="remark" class="form-label">Remark</label>
                                        <textarea name="remark" rows="3" class="form-control" rows="1" placeholder="Enter remarks..."></textarea>
                                        @error('remark')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-end mt-5 mb-5">
                                    <a href="{{ route('stocks-adjustment.index') }}"
                                        class="btn btn-secondary me-3 px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5"
                                        onclick="check_stock_qty()">Save</button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>


    <script>
        function check_stock_qty() {

            let sty_type = $('#stk_type').val();


            let missingFields = [];

            let war_id = $('#warehouse_input').val();
            let item_id = $('#item_name_input').val();
            let size_id = $('#item_size_input').val();
            let qty = $('#quantity').val();
            let length = $('#item_length_input').val();

            if (!war_id) missingFields.push("Warehouse");
            if (!item_id) missingFields.push("Item Name");
            if (!size_id) missingFields.push("Item Size");
            if (!qty) missingFields.push("Quantity");
            if (!length) missingFields.push("Length");

            // ⛔ If any required field is missing, show alert and STOP here
            if (missingFields.length > 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Please select required fields',
                    html: 'Missing: <b>' + missingFields.join(', ') + '</b>',
                    confirmButtonText: 'OK'
                });
                $('#stk_type').val('');
                $('#quantity').val('');

                return; // ✅ stop execution
            }

            // ✅ Only run AJAX if all inputs are present and type is 'subtraction'
            if (sty_type === 'subtraction') {
                $.ajax({
                    url: "{{ route('check_stk_qty') }}",
                    method: "POST",
                    data: {
                        war_id: war_id,
                        item_id: item_id,
                        size_id: size_id,
                        length: length,
                        "_token": "{{ csrf_token() }}"
                    },
                    success: function(res) {
                        // Validate response structure
                        if (!res || typeof res !== 'object') {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Invalid server response',
                                confirmButtonText: 'Okay'
                            });
                            return;
                        }

                        // Parse quantities
                        let curnt_qty = parseFloat($('#quantity').val());
                        let stk_qty = parseFloat(res.avl_qty);

                        // Validate current quantity input
                        if (isNaN(curnt_qty) || curnt_qty <= 0) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Input',
                                text: 'Please enter a valid positive quantity',
                                confirmButtonText: 'Okay'
                            });
                            $('#quantity').val('');
                            return;
                        }

                        // Check stock availability
                        if (isNaN(stk_qty)) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Stock Not Found',
                                text: res.message || 'The selected item is not available in stock',
                                confirmButtonText: 'Okay'
                            });
                            resetFormFields();
                            return;
                        }

                        // Check sufficient quantity
                        if (curnt_qty > stk_qty) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Insufficient Stock or Stock data not found',
                                html: `Available: <b>${stk_qty.toFixed(3)} MT</b><br>
                           You requested: <b>${curnt_qty.toFixed(3)} MT</b>`,
                                confirmButtonText: 'Okay'
                            });
                            resetFormFields();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON?.message || 'Failed to check stock availability',
                            confirmButtonText: 'Okay'
                        });
                    }
                });
            }
        }

        // Helper function to reset form fields
        function resetFormFields() {
            $('#quantity').val('');
            $('#stk_type').val('');
            $('#quantity').focus();
        }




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
                    $('#weight_input').val('');
                },
                error: function() {
                    $('#item_size_input').html('<option value="">Error Loading Sizes</option>');
                }
            });
        }


        function change_type() {
            $('#stk_type').val(''); // optional: show Loading...
            $('#quantity').val('');
        }
    </script>

@endsection

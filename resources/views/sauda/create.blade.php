@extends('layouts.main')
@section('title', 'Create New Sales Order - Inventory Management')
@section('content')

    <main id="main" class="main">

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
                <h1>Add Sales Order</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('sales-order.index') }}">Sales Order</a></li>
                        <li class="breadcrumb-item active">Add Sales Order</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('sales-order.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <form action="{{ route('sales-order.store') }}" method="POST" enctype="multipart/form-data" id="saudaForm"
                onsubmit="check_over_all_qty(event)">
                @csrf

                <input type="hidden" name="customer_id" value="{{ $customer->id ?? '' }}">
                <input type="hidden" id="company__threshold" value="{{ $company_setting->threshold ?? '' }}">
                <!-- Customer Details -->
                {{-- @include('partials.customer_card.detail') --}}

                <div class="card mb-4">

                    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
                        <span>Customer Details</span>

                    </div>

                </div>


                <div class="mb-2">
                    <div class="row g-3">
                        <!-- Basic & Contact Info Card -->
                        <div class="col-md-4 d-flex">
                            <div class="card w-100 d-flex flex-column"> <!-- Flex column -->
                                <div class="card-header fw-bold">Basic & Contact Info</div>
                                <div class="card-body flex-grow-1"> <!-- Fill available height -->
                                    <p class="mb-1"><strong>Customer Name:</strong> {{ $customer->name ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Company Name:</strong>
                                        {{ $customer->company_name ?? 'N/A' }}
                                    </p>
                                    <p class="mb-1"><strong>GST No:</strong> {{ $customer->gst_no ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>PAN No:</strong> {{ $customer->pan_no ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Mobile No:</strong> {{ $customer->phone ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ $customer->email ?? 'N/A' }}</p>
                                </div>
                            </div>
                        </div>
                        <!-- Delivery Address Details Card -->
                        <div class="col-md-4 d-flex">
                            <div class="card w-100 d-flex flex-column">
                                <div class="card-header fw-bold">Delivery Address Details</div>
                                <div class="card-body flex-grow-1">



                                    <!-- Delivery Address -->
                                    <div class="mb-2 d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0" style="width: 80px;">Address</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="delivery_address"
                                                class="form-control form-control-sm @error('delivery_address') is-invalid @enderror"
                                                value="{{ old('delivery_address', $customer->delivery_address ?? '') }}">
                                            @error('delivery_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Delivery State -->
                                    <div class="mb-2 d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0" style="width: 80px;">State</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="delivery_state"
                                                class="form-control form-control-sm @error('delivery_state') is-invalid @enderror"
                                                value="{{ old('delivery_state', $customer->delivery_state ?? '') }}">
                                            @error('delivery_state')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Delivery City -->
                                    <div class="mb-2 d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0" style="width: 80px;">City</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="delivery_city"
                                                class="form-control form-control-sm @error('delivery_city') is-invalid @enderror"
                                                value="{{ old('delivery_city', $customer->delivery_city ?? '') }}">
                                            @error('delivery_city')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Delivery Pincode -->
                                    <div class="d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0" style="width: 80px;">Pincode</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="delivery_pincode"
                                                class="form-control form-control-sm @error('delivery_pincode') is-invalid @enderror"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                                                value="{{ old('delivery_pincode', $customer->delivery_pincode ?? '') }}">
                                            @error('delivery_pincode')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- Invoice Address Details Card -->
                        <div class="col-md-4 d-flex">
                            <div class="card w-100 d-flex flex-column">
                                <div class="card-header fw-bold">Invoice Address Details</div>
                                <div class="card-body flex-grow-1">


                                    <!-- Invoice Address -->
                                    <div class="mb-2 d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0" style="width: 80px;">Address</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="invoice_address"
                                                class="form-control form-control-sm @error('invoice_address') is-invalid @enderror"
                                                value="{{ old('invoice_address', $customer->invoice_address ?? '') }}">
                                            @error('invoice_address')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Invoice State -->
                                    <div class="mb-2 d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0" style="width: 80px;">State</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="invoice_state"
                                                class="form-control form-control-sm @error('invoice_state') is-invalid @enderror"
                                                value="{{ old('invoice_state', $customer->invoice_state ?? '') }}">
                                            @error('invoice_state')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Invoice City -->
                                    <div class="mb-2 d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0" style="width: 80px;">City</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="invoice_city"
                                                class="form-control form-control-sm @error('invoice_city') is-invalid @enderror"
                                                value="{{ old('invoice_city', $customer->invoice_city ?? '') }}">
                                            @error('invoice_city')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <!-- Invoice Pincode -->
                                    <div class="d-flex align-items-center">
                                        <label class="form-label fw-semibold me-2 mb-0"
                                            style="width: 80px;">Pincode</label>
                                        <div class="flex-grow-1">
                                            <input type="text" name="invoice_pincode"
                                                class="form-control form-control-sm @error('invoice_pincode') is-invalid @enderror"
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);"
                                                value="{{ old('invoice_pincode', $customer->invoice_pincode ?? '') }}">
                                            @error('invoice_pincode')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>



                    </div>
                </div>



                <!-- Sauda Items -->

                <div class="card mb-4">
                    <div class="card-header fw-bold">Sales Order Details</div>
                    <div class="card-body row">


                        <div class="col-md-6 col-sm-12 mt-3">
                            <label>Created By <span class="text-danger">*</span></label>
                            <select name="created_by" class="form-select" id="lead_by" required>
                                <option value="" selected disabled>Select Created By</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ Auth::id() == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} {{ $user->last_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 col-sm-12  mt-3">
                            <label>Sales Order Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}"
                                required>
                        </div>

                        <div class="col-md-6 col-sm-12 mt-4">
                            <label for="quantity" class="form-label">Sales Order Quantity (MT)<span
                                    class="text-danger">*</span></label>

                            <input type="text" name="sauda_quantity" class="form-control" id="sauda__quantity"
                                placeholder="Enter Quantity" required onchange="reset_groupQtyExceededAlreadyShown_val()"
                                oninput="this.value = this.value.match(/^\d*\.?\d{0,3}/)?.[0] ?? '';">

                            @error('quantity')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 col-sm-12 mt-3">
                            <label>Payment Term <span class="text-danger">*</span></label>
                            <select name="payment_type" class="form-select mb-1" id="sauda__payment_type" required
                                onchange="change__payment_type(this.value)">
                                <option value="" selected disabled>Select Payment Term</option>
                                <option value="Next Day">Next Day</option>
                                <option value="Advanced">Advanced</option>
                                <option value="Loading Payment">Loading Payment</option>
                                <option value="Other">Other</option>
                            </select>
                            <div id="other__type_input_" class="d-none">
                                <input type="text" name="other_payment_type" id="other__payment_type"
                                    class="form-control mt-1" placeholder="Other Payment">
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12 mt-3">
                            <label>Contact Person Name</label>
                            <input type="text" name="contact_person" id="contact_person" class="form-control mt-1"
                                placeholder="Contact Person">
                        </div>

                        <div class="col-md-6 col-sm-12 mt-3">
                            <label>Remark</label>
                            <textarea name="remark" class="form-control" rows="2" placeholder="Enter Remark"></textarea>
                        </div>

                    </div>

                </div>

                {{-- For group partials --}}
                @include('partials.sauda_items.create_sauda_item')

                {{-- For items partials --}}
                @include('partials.sauda_items.create')

                {{-- For Attachment partials --}}
                @include('partials.attachment.create', ['cancelRoute' => route('sales-order.index')])


            </form>
        </section>

    </main>


    <script>
        // for after save the form  to check quantity
        function check_over_all_qty(e) {
            let sauda_qty = parseFloat($('#sauda__quantity').val()) || 0;
            let total__qty = 0;
            let invalidRows = [];

            $('[id^="quantity_"]').each(function() {
                const rowId = this.id.split("_")[1]; // get dynamic id part
                const itemVal = $(`#enq_item_id_${rowId}`).val();
                const quantity_ = $(`#quantity_${rowId}`).val();
                const length__ = $(`#length__${rowId}`).val();
                const sizeVal = $(`#size_id_${rowId}`).val();

                let totalRows = $("tr[data-row-id]").length; // total rows count

                if (quantity_ || length__) {
                    if (!itemVal) {
                        invalidRows.push(rowId);
                    }
                } else {
                    // Sirf 1 row ho aur wo empty hai → ignore karo
                    if (!(rowId == 1 && totalRows == 1)) {
                        if (!itemVal) {
                            invalidRows.push(rowId);
                        }
                    }
                }

                const quantity_val = parseFloat($(this).val()) || 0;
                total__qty += quantity_val;
            });


            if (invalidRows.length > 0) {
                if (e) e.preventDefault();
                Swal.fire({
                    title: "Empty Rows Found",
                    text: "Please select data or delete empty row.",
                    icon: "warning",
                    confirmButtonText: "OK"
                });

                return; // stop further checks
            }

            if (invalidRows.length > 0) {
                if (e) e.preventDefault();

                Swal.fire({
                    title: 'Missing Item/Size',
                    text: 'Some rows are missing Item or Size. Their data will not be considered.',
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Fix Now',
                    cancelButtonText: 'Ignore and Continue'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // User chose to fix now
                        // focus first invalid row for example:
                        if (invalidRows.length > 0) {
                            $(`#enq_item_id_${invalidRows[0]}`).focus();
                        }
                    } else {
                        // User chose to continue anyway
                        $('form')[0].submit();
                    }
                });

                return; // stop further checks
            }

            if (total__qty > sauda_qty) {
                // Stop default form submit temporarily
                if (e) e.preventDefault();

                Swal.fire({
                    title: 'Quantity Exceeded',
                    text: 'Overall quantity is exceeded. Do you want to change the Sales Order quantity?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Change Quantity',
                    cancelButtonText: 'Continue Anyway'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Delay focus so SweetAlert can fully close
                        setTimeout(() => {
                            $('#sauda__quantity').focus().select();
                        }, 300);
                    } else {
                        // Continue with form submit
                        $('form')[0].submit();
                    }
                });
            }
        }



        function reset_groupQtyExceededAlreadyShown_val() {
            groupQtyExceededAlreadyShown = false; // ✅ Prevent next time

        }

        // MAIN Payment Type Change (top select)
        function change__payment_type(val) {
            const wrapper = document.getElementById(`other__type_input_`);
            const input = wrapper.querySelector('input');

            if (val === 'Other') {
                wrapper.classList.remove('d-none');
                input.required = true;

                // 🔑 Sync top "Other" input value to all row-level Other inputs
                input.addEventListener("input", function() {
                    const val = this.value;
                    // loop through all row other inputs
                    $('[id^="other__type_input_"]').each(function() {
                        // skip the main top one
                        if (this.id !== "other__type_input_") {
                            this.value = val;
                        }
                    });
                });

            } else {
                wrapper.classList.add('d-none');
                input.required = false;
                input.value = '';
            }

            // selected payment type value
            let groupVal = $('#sauda__payment_type').val();

            // loop through all item_id rows
            $('[id^="enq_item_id_"]').each(function() {
                const thisId = $(this).attr('id');
                const rowId = thisId.replace('enq_item_id_', '');

                // set value in each row payment_type field
                $(`#sauda__payment_type${rowId}`).val(groupVal);

                // ALSO call row-level function to open/close Other input
                sauda_item_change__payment_type(groupVal, rowId);
            });
        }
    </script>
@endsection

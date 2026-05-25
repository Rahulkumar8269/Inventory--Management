@extends('layouts.main')
@section('title', 'Edit Dispatch - Inventory Management')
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
                <h1>Dispatch</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dispatch.index') }}">Dispatch</a></li>
                        <li class="breadcrumb-item active">Dispatch</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('dispatch.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <form action="{{ route('dispatch.update', $dispatch->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" value="{{ $dispatch->id ?? '' }}" id="dispatch_id">
                <input type="hidden" name="customer_id" value="{{ $dispatch->customer_id ?? '' }}">
                <input type="hidden" name="warehouse_id" id="war_id" value="{{ $dispatch->warehouse_id ?? '' }}">
                <input type="hidden" id="company__threshold" value="{{ $company_setting->threshold ?? '' }}">

                <!-- Customer Details -->
                {{-- @include('partials.customer_card.detail') --}}



                {{-- Insurance On Sales && Round Total Amount --}}
                <input type="hidden" name="insurance_on_sale" value="{{ $insurance_on_sale ?? 0 }}">
                <input type="hidden" name="round_total_amount__input" value="{{ $round_total_amount__input ?? 0 }}">

                <!-- Dispatch For -->
                <div class="card mb-4">
                    <div class="card-header fw-bold">Dispatch For</div>
                    <div class="card-body row">

                        <div class="col-md-4 mt-3">
                            <label>Dispatch For<span class="text-danger">*</span></label>
                            <select name="dispatch_for" class="form-select" id="dispatch_for"
                                onchange="check_dispatch_for_type(this.value)" required>
                                <option value="" disabled {{ old('dispatch_for') ? '' : 'selected' }}>Select Dispatch
                                    For
                                </option>
                                <option value="Self"
                                    {{ (old('dispatch_for', $dispatch->dispatch_for) ?? 'Self') == 'Self' ? 'selected' : '' }}>
                                    Self
                                </option>
                                <option value="Party"
                                    {{ old('dispatch_for', $dispatch->dispatch_for) == 'Party' ? 'selected' : '' }}>Party
                                </option>
                            </select>

                        </div>
                        <div class="col-md-4 mt-3 d-none" id="party_div">
                            <label class="d-block">Parties List<span class="text-danger">*</span></label>
                            <select name="party_id" id="parties_option" class="form-select"
                                onchange="get_party_details(this.value)" required style="width:250px">
                                <option value="" disabled>Select Parties List</option>
                                @foreach ($parties as $party)
                                    <option value="{{ $party->id }}"
                                        {{ isset($dispatch) && $party->id == $dispatch->party_id ? 'selected' : '' }}>
                                        {{ $party->name }}
                                    </option>
                                @endforeach
                            </select>

                        </div>
                    </div>
                </div>



                <div class="mb-4">
                    <div class="row g-3">
                        <!-- Delivery Address Info Card -->
                        <div class="col-md-6 d-flex">
                            <div class="card w-100 d-flex flex-column">
                                <div class="card-header fw-bold">Delivery Address</div>
                                <div class="card-body flex-grow-1">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>Consignee Name<span
                                                        class="text-danger">*</span>:</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="delivery_name" required
                                                value="{{ $dispatch->delivery_name ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>Address :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <textarea class="form-control" rows="1" name="delivery_address">{{ $dispatch->delivery_address ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>State :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="delivery_state"
                                                value="{{ $dispatch->delivery_state ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>City :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="delivery_city"
                                                value="{{ $dispatch->delivery_city ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>Pincode :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="delivery_pincode"
                                                value="{{ $dispatch->delivery_pincode ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Invoice Address Info Card -->
                        <div class="col-md-6 d-flex">
                            <div class="card w-100 d-flex flex-column">
                                <div class="card-header fw-bold">Invoice Address</div>
                                <div class="card-body flex-grow-1">
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>Bill To<span
                                                        class="text-danger">*</span>:</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <select name="invoice_name" id="invoice_name" class="form-select" required
                                                onchange="add_value_in_bill_too(this.value)">
                                                <option value="" disabled selected>Select Parties List</option>
                                                @foreach ($customers as $customer_d)
                                                    <option value="{{ $customer_d->id }}"
                                                        {{ $customer_d->id == $dispatch->invoice_name ? 'selected' : '' }}
                                                        data-name="{{ $customer_d->name }}">
                                                        {{ $customer_d->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>Address :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <textarea class="form-control" rows="1"name="invoice_address">{{ $dispatch->invoice_address ?? '' }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>State :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="invoice_state"
                                                value="{{ $dispatch->invoice_state ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>City :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="invoice_city"
                                                value="{{ $dispatch->invoice_city ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-4">
                                            <label class="form-label"><strong>Pincode :</strong></label>
                                        </div>
                                        <div class="col-md-8">
                                            <input type="text" class="form-control" name="invoice_pincode"
                                                value="{{ $dispatch->invoice_pincode ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dispatch Details -->
                <div class="card mb-4">
                    <div class="card-header fw-bold">Dispatch Details</div>
                    <div class="card-body row">



                        <div class="col-md-6 mt-3">
                            <label>WareHouse Name<span class="text-danger">*</span></label>
                            <input type="text" name="date" class="form-control"
                                value="{{ $warehouse->prefix ?? 'N/A' }}" readonly>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Created By <span class="text-danger">*</span></label>
                            <br>
                            <select name="created_by" id="customer_input" class="form-select" required>
                                <option value="" selected disabled>Select User</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $dispatch->created_by == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} {{ $user->last_name ?? '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 mt-3" style="display: none;">
                            <label>Bill To.</label>
                            <input type="hidden" id="bill_to" name="bill_to" class="form-control"
                                value="{{ $dispatch->bill_to ?? '' }}" readonly>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Dispatch Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ $dispatch->date }}"
                                required>
                        </div>

                        {{-- <div class="col-md-6 mt-3">
                            <label>Dispatch Time <span class="text-danger">*</span></label>
                            <input type="time" name="time" class="form-control" value="{{ $dispatch->time }}"
                                required>
                        </div> --}}

                        <div class="col-md-6 mt-3">
                            <label>Broker </label>
                            <div class="form-control border-0 p-0">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input big-radio" type="radio" name="broker"
                                        id="brokerYes" value="Yes" {{ $dispatch->broker == 'Yes' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="brokerYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input big-radio" type="radio" name="broker"
                                        id="brokerNo" value="No" {{ $dispatch->broker == 'No' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="brokerNo">No</label>
                                </div>
                            </div>
                        </div>
                        <script>
                            $(document).ready(function() {
                                // Make broker radio buttons read-only
                                $('input[name="broker"]').on('click mousedown', function(e) {
                                    e.preventDefault(); // block click/change
                                    return false;
                                });
                            });
                        </script>

                        <style>
                            .big-radio {
                                width: 20px;
                                height: 20px;
                                cursor: pointer;
                            }

                            .form-check-label {
                                font-size: 16px;
                                margin-left: 5px;
                                cursor: pointer;
                            }
                        </style>


                        <style>
                            .big-radio {
                                width: 20px;
                                height: 20px;
                                cursor: pointer;
                            }

                            .form-check-label {
                                font-size: 16px;
                                margin-left: 5px;
                                cursor: pointer;
                            }
                        </style>

                        <div class="col-md-6 mt-3">
                            <label>Remark</label>
                            <textarea name="remark" class="form-control" rows="1" placeholder="Enter Remark">{{ $dispatch->remark ?? 'N/A' }}</textarea>
                        </div>

                    </div>
                </div>

                <!-- Transport Details -->
                <div class="card mb-4">
                    <div class="card-header fw-bold">Transport Details</div>
                    <div class="card-body row">
                        <div class="col-md-6 mt-3">
                            <label>Transporter Name <span class="text-danger">*</span></label>
                            <input type="text" name="transporter_name"
                                value="{{ $dispatch->transporter_name ?? 'N/A' }}" class="form-control" required>
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Vehicle No. <span class="text-danger">*</span></label>
                            <input type="text" name="vehicle" value="{{ $dispatch->vehicle ?? 'N/A' }}"
                                class="form-control" required>
                        </div>
                        <div class="col-md-6 mt-3">
                            <label>Driver Name </label>
                            <input type="text" name="driver_name" value="{{ $dispatch->driver_name ?? 'N/A' }}"
                                class="form-control">
                        </div>
                        <div class="col-md-6 mt-3">
                            <label>E-Way Bill No. </label>
                            <input type="text" name="eway_bill" value="{{ $dispatch->eway_bill ?? 'N/A' }}"
                                class="form-control">
                        </div>

                        <div class="col-md-6 mt-3">
                            <label>Remark</label>
                            <textarea name="transport_remark" class="form-control" rows="1" placeholder="Enter Remark">{{ $dispatch->transport_remark ?? 'N/A' }}</textarea>
                        </div>
                    </div>
                </div>




                <!-- Dispatch Items -->
                @include('partials.dispatch_items.item_show')

                <!-- SAuda Agreed Price -->
                @include('partials.dispatch_items.sauda_price')

                @include('partials.dispatch_items.edit')

                @include('partials.attachment.edit', ['attachment_name' => 'dispatch_id'])

                {{-- For Attachment partials --}}
                @include('partials.attachment.create', [
                    'cancelRoute' => 'dispatch',
                ])


                <div class="d-flex justify-content-end mb-5">
                    <div class="col-md-4">
                        <div class="card w-100 d-flex flex-column">
                            <div class="card-body flex-grow-1 mt-4">

                                <div class="row mb-3 align-items-center">
                                    <div>
                                        <p style="color: red" class="ps-3 m-0">
                                            <strong>Note:</strong>
                                            Insurance on Sale will be calculated as Total Qty × ₹30.
                                        </p>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <label class="form-label"><strong>Insurance On Sale 30/-<span
                                                    class="text-danger"></span>
                                                :</strong></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" name="insurance_on_sale"
                                            value="{{ $dispatch->insurance_on_sale }}"
                                            class="form-control insurance_on_sale_input" id="insurance_on_sale_input"
                                            placeholder="0.00"
                                            oninput="this.value = this.value
           .replace(/[^0-9.]/g,'')
           .replace(/(\..*)\./g,'$1')
           .replace(/(\.\d{3}).*/g,'$1')
           .replace(/^0+(\d)/,'$1');
           updateFooterTotals();
       ">
                                    </div>
                                </div>

                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-4 text-end"> <label class="form-label"><strong>Net
                                                Amount:</strong></label> </div>
                                    <div class="col-md-8"> <input type="text" class="form-control"
                                            id="round_total_amount__input" name="round_total_amount__input"
                                            value="{{ $dispatch->round_total_amount }}" readonly>
                                    </div>
                                </div>


                                {{-- GST Type --}}
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-4 text-end">
                                        <label class="form-label"><strong>GST Type <span class="text-danger">*</span>
                                                :</strong></label>
                                    </div>
                                    <div class="col-md-8">
                                        <select name="gst_type" id="gst_type_select" class="form-select"
                                            onchange="check_gst_type(this.value)" required>
                                            <option value="" disabled
                                                {{ $dispatch->gst_type == '' ? 'selected' : '' }}>
                                                Select GST Type
                                            </option>
                                            <option value="Central"
                                                {{ $dispatch->gst_type == 'Central' ? 'selected' : '' }}>
                                                Central
                                            </option>
                                            <option value="State" {{ $dispatch->gst_type == 'State' ? 'selected' : '' }}>
                                                State
                                            </option>
                                        </select>
                                    </div>
                                </div>

                                {{-- GST Percentage --}}
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-4 text-end">
                                        <label class="form-label"><strong>GST %<span class="text-danger">*</span>
                                                :</strong></label>
                                    </div>
                                    <div class="col-md-8">
                                        <select name="percent" id="gst_percentage" class="form-select"
                                            onchange="get_gst_calculation(this.value)" required>
                                            <option value="" disabled>
                                                Select GST %
                                            </option>
                                            <option value="{{ $dispatch->percent }}" selected>
                                                {{ $dispatch->percent }}%
                                            </option>
                                            @foreach ($gstsetting as $gst)
                                                @if ($dispatch->percent != $gst->percent)
                                                    <option value="{{ $gst->percent }}">
                                                        {{ $gst->percent }}%
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                {{-- IGST (Central) --}}
                                <div class="row mb-3 align-items-center {{ $dispatch->gst_type == 'Central' ? '' : 'd-none' }}"
                                    id="central_gst">
                                    <div class="col-md-4 text-end">
                                        <label class="form-label"><strong>IGST:</strong></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="i_gst"
                                            value="{{ $dispatch->i_gst }}" readonly>
                                    </div>
                                </div>

                                {{-- SGST (State) --}}
                                <div class="row mb-3 align-items-center {{ $dispatch->gst_type == 'State' ? '' : 'd-none' }}"
                                    id="state_sgst">
                                    <div class="col-md-4 text-end">
                                        <label class="form-label"><strong>SGST:</strong></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="s_gst"
                                            value="{{ $dispatch->s_gst }}" readonly>
                                    </div>
                                </div>

                                {{-- CGST (State) --}}
                                <div class="row mb-3 align-items-center {{ $dispatch->gst_type == 'State' ? '' : 'd-none' }}"
                                    id="state_cgst">
                                    <div class="col-md-4 text-end">
                                        <label class="form-label"><strong>CGST:</strong></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="c_gst"
                                            value="{{ $dispatch->c_gst }}" readonly>
                                    </div>
                                </div>

                                {{-- Grand Total --}}
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-4 text-end">
                                        <label class="form-label"><strong>Grand Total Amount:</strong></label>
                                    </div>
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" id="grand_total_amount__input"
                                            name="grand_total_amount" value="{{ $dispatch->grand_total_amount }}"
                                            readonly>
                                    </div>
                                </div>

                            </div>

                            <div class="text-end p-4">
                                <a href="{{ route('dispatch.index') }}" class="btn btn-secondary me-2">Cancel</a>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Auto-trigger JS on page load for edit --}}
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        let gstType = document.getElementById('gst_type_select').value;
                        if (gstType) {
                            edit__check_gst_type(gstType);
                        }
                        let gstPercent = document.getElementById('gst_percentage').value;
                        if (gstPercent) {
                            get_gst_calculation(gstPercent);
                        }
                    });
                </script>


            </form>
        </section>


    </main>

    <script>
        function add_value_in_bill_too(partyId) {
            const selectedOption = document.querySelector('#invoice_name option:checked');
            if (selectedOption) {
                const customerName = selectedOption.getAttribute('data-name') || '';
                document.getElementById('bill_to').value = customerName;
            } else {
                document.getElementById('bill_to').value = '';
            }

            $.ajax({
                url: "{{ route('party.details', '') }}/" + partyId,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        const data = response.data;

                        // ✅ Invoice Address
                        $('#bill_to').val(data.name ?? 'N/A');
                        $('textarea[name="invoice_address"]').val(data.invoice_address ?? 'N/A');
                        $('input[name="invoice_state"]').val(data.invoice_state ?? 'N/A');
                        $('input[name="invoice_city"]').val(data.invoice_city ?? 'N/A');
                        $('input[name="invoice_pincode"]').val(data.invoice_pincode ?? 'N/A');

                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Not Found',
                            text: response.message || 'Party not found!'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong while fetching party details!'
                    });
                    console.error(xhr.responseText);
                }
            });
        }


        $(document).ready(function() {
            // Get currently selected gst_type
            const val = $('#dispatch_for').val();

            if (val) {
                check_dispatch_for_type(val); // Call function on page load
            }
        });

        // for change the gst type open inputs
        function check_dispatch_for_type(val) {
            if (val === 'Self') {
                // Hide party dropdown
                $('#party_div').addClass('d-none');
                $('#parties_option').val('').trigger('change');
                $('#parties_option').removeAttr('required');
                const customer_id = $('input[name="customer_id"]').val();
                const disp_id = null;

                $('#brokerYes').prop('checked', false);
                $('#brokerNo').prop('checked', true);

                // ✅ Ajax Call for Self Customer
                $.ajax({
                    url: `/dispatch/customer/details/${customer_id}/${disp_id}`, // 👈 route banayenge niche
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        if (data) {
                            // ✅ Select the correct party in dropdown using ID
                            $('#invoice_name').val(data.id).trigger('change');
                            // ✅ Delivery Address
                            $('input[name="delivery_name"]').val(data.name ?? '');
                            $('textarea[name="delivery_address"]').val(data.delivery_address ?? '');
                            $('input[name="delivery_state"]').val(data.delivery_state ?? '');
                            $('input[name="delivery_city"]').val(data.delivery_city ?? '');
                            $('input[name="delivery_pincode"]').val(data.delivery_pincode ?? '');

                            // ✅ Invoice Address
                            $('#bill_to').val(data.name ?? 'N/A');

                            $('textarea[name="invoice_address"]').val(data.invoice_address ?? '');
                            $('input[name="invoice_state"]').val(data.invoice_state ?? '');
                            $('input[name="invoice_city"]').val(data.invoice_city ?? '');
                            $('input[name="invoice_pincode"]').val(data.invoice_pincode ?? '');

                        } else {
                            Swal.fire({
                                icon: 'warning',
                                title: 'No data found for Self',
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Failed to fetch self customer details.',
                        });
                    }
                });
            } else {
                // Show party dropdown
                $('#party_div').removeClass('d-none');
                $('#parties_option').attr('required', true);

                $('#brokerYes').prop('checked', true);
                $('#brokerNo').prop('checked', false);
            }
        }

        // for change the gst type open inputs
        function get_party_details(partyId) {
            if (!partyId) return;

            $.ajax({
                url: "{{ route('party.details', '') }}/" + partyId,
                type: "GET",
                dataType: "json",
                success: function(response) {
                    if (response.success) {
                        const data = response.data;

                        // ✅ Select the correct party in dropdown using ID
                        $('#invoice_name').val(data.id).trigger('change');

                        // ✅ Delivery Address
                        $('input[name="delivery_name"]').val(data.name ?? 'N/A');
                        $('textarea[name="delivery_address"]').val(data.invoice_address ?? 'N/A');
                        $('input[name="delivery_state"]').val(data.invoice_state ?? 'N/A');
                        $('input[name="delivery_city"]').val(data.invoice_city ?? 'N/A');
                        $('input[name="delivery_pincode"]').val(data.invoice_pincode ?? 'N/A');

                        // ✅ Invoice Address
                        $('#bill_to').val(data.name ?? 'N/A');
                        $('textarea[name="invoice_address"]').val(data.invoice_address ?? 'N/A');
                        $('input[name="invoice_state"]').val(data.invoice_state ?? 'N/A');
                        $('input[name="invoice_city"]').val(data.invoice_city ?? 'N/A');
                        $('input[name="invoice_pincode"]').val(data.invoice_pincode ?? 'N/A');

                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Not Found',
                            text: response.message || 'Party not found!'
                        });
                    }
                },
                error: function(xhr) {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Something went wrong while fetching party details!'
                    });
                    console.error(xhr.responseText);
                }
            });
        }




        function edit__check_gst_type(val) {
            if (val === 'Central') {
                // Show IGST
                $('#central_gst').removeClass('d-none');
                $('#state_sgst').addClass('d-none').find('input').val('');
                $('#state_cgst').addClass('d-none').find('input').val('');
            } else if (val === 'State') {
                // Show SGST + CGST
                $('#central_gst').addClass('d-none').find('input').val('');
                $('#state_sgst').removeClass('d-none');
                $('#state_cgst').removeClass('d-none');
            }

        }
        // for change the gst type open inputs
        function check_gst_type(val) {
            if (val === 'Central') {
                // Show IGST
                $('#central_gst').removeClass('d-none');
                $('#state_sgst').addClass('d-none').find('input').val('');
                $('#state_cgst').addClass('d-none').find('input').val('');
            } else if (val === 'State') {
                // Show SGST + CGST
                $('#central_gst').addClass('d-none').find('input').val('');
                $('#state_sgst').removeClass('d-none');
                $('#state_cgst').removeClass('d-none');
            }


            let gst_per = $('#gst_percentage').val('');
            get_gst_calculation(gst_per);
        }


        // GST calculation function
        function get_gst_calculation(val) {

            let total_amt = parseFloat($('#total__basic_amount').val()) || 0;
            let gst_percent = parseFloat(val) || 0;

            let gst_type_selected = $('#gst_type_select').val();
            let grand_total = total_amt;

            // let gst_per = $('#gst_percentage').val('');

            $('[name="i_gst"]').val('');
            $('[name="s_gst"]').val('');
            $('[name="c_gst"]').val('');
            $('#grand_total_amount__input').val('');


            if (gst_type_selected === 'Central') {
                // IGST calculation
                let igst_amt = (total_amt * gst_percent) / 100;
                $('[name="i_gst"]').val(igst_amt.toFixed(2));
                grand_total += igst_amt;

            } else {
                // SGST + CGST (equal split)
                let half_percent = gst_percent / 2;
                let sgst_amt = (total_amt * half_percent) / 100;
                let cgst_amt = (total_amt * half_percent) / 100;

                $('[name="s_gst"]').val(sgst_amt.toFixed(2));
                $('[name="c_gst"]').val(cgst_amt.toFixed(2));

                grand_total += sgst_amt + cgst_amt;
            }

            // Grand total set  
            $('[name="grand_total_amount"]').val(grand_total.toFixed(2));
        }
    </script>

@endsection

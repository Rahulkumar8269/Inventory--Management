@extends('layouts.main')
@section('title', 'Edit Party - Inventory Management')

@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">{{ $message }}</div>
        @endif

        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Edit Party</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('party.index') }}">Party</a></li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('party.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
        <section class="section">
            <div class="row justify-content-center">
                <div class="col-lg-12">

                    <form action="{{ route('party.update', $party->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- ✅ SECTION 1: Customer Information --}}
                        <div class="card mb-4 pagetitle">
                            <div class="card-body">
                                <h5 class="card-title">Party Information</h5>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Party Name <span class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control" required
                                            placeholder="Enter customer name" value="{{ old('name', $party->name) }}">
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label>Phone Number <span class="text-danger">*</span></label>
                                        <input type="text" name="phone" class="form-control"
                                            placeholder="Enter 10-digit phone number" maxlength="10" pattern="\d{10}"
                                            oninput="this.value=this.value.replace(/[^0-9]/g,'')" required
                                            value="{{ old('phone', $party->phone) }}">
                                        @error('phone')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">

                                    <div class="col-md-6">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="Enter email address" value="{{ old('email', $party->email) }}">
                                        @error('email')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label>GST Number</label>
                                        <input type="text" name="gst_no" class="form-control"
                                            placeholder="Enter GST number" value="{{ old('gst_no', $party->gst_no) }}">
                                        @error('gst_no')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>PAN Number</label>
                                        <input type="text" name="pan_no" class="form-control"
                                            placeholder="Enter PAN number" value="{{ old('pan_no', $party->pan_no) }}">
                                        <span id="pan_error" class="required_error" style="color: red;"></span>
                                        @error('pan_no')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                </div>

                            </div>
                        </div>

                        {{-- ✅ SECTION 2 : Address Details --}}
                        @include('partials.contact_person.edit')

                        {{-- ✅ SECTION 3 : Address Details --}}
                        <div class="card mb-4 pagetitle">
                            <div class="card-body">
                                <h5 class="card-title">Invoice Address Details</h5>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label>Address </label>
                                        <input type="text" name="invoice_address" class="form-control"
                                            placeholder="Enter"
                                            value="{{ old('invoice_address', $party->invoice_address) }}">
                                        @error('invoice_address')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label>Pincode </label>
                                        <input type="number" class="form-control" name="invoice_pincode"
                                            id="invoice_pincode"
                                            oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,6);"
                                            value="{{ old('invoice_pincode', $party->invoice_pincode) }}">
                                        @error('invoice_pincode')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label>State </label>
                                            <select name="invoice_state" onchange="get_city_list('invoice')"
                                                class="form-control" id="invoice_state">
                                                <option value=" " {{ empty($invoice_state) ? 'selected' : '' }}
                                                    disabled>Select
                                                    State</option>
                                                @if (!empty($invoice_state))
                                                    <option value="{{ $invoice_state }}" selected>{{ $invoice_state }}
                                                    </option>
                                                @endif
                                                @foreach ($state_list as $state)
                                                    @if ($state->state !== $invoice_state)
                                                        <option value="{{ $state->state }}">{{ $state->state }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('invoice_state')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>City </label>
                                            <select name="invoice_city" class="form-control" id="invoice_city">
                                                <option value=" " {{ empty($invoice_city) ? 'selected' : '' }}
                                                    disabled>Select
                                                    City</option>
                                                @if (!empty($invoice_city))
                                                    <option value="{{ $invoice_city }}" selected>{{ $invoice_city }}
                                                    </option>
                                                @endif
                                                @foreach ($inv_city_list as $inv_city)
                                                    @if ($inv_city->city !== $invoice_city)
                                                        <option value="{{ $inv_city->city }}">{{ $inv_city->city }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('invoice_city')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                {{-- ✅ Submit Buttons --}}
                                <div class="text-end p-5">
                                    <a href="{{ route('party.index') }}" class="btn btn-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>


    <script>
        function get_city_list(type) {
            let state_id = $('#' + type + '_state').val();

            if (!state_id) {
                // Clear city dropdown if no state is selected
                $('#' + type + '_city').html('<option value="">Select City</option>');
                return;
            }

            $.ajax({
                url: "{{ url('get_city_list') }}",
                method: "POST",
                data: {
                    state_id: state_id,
                    "_token": "{{ csrf_token() }}"
                },
                success: function(res) {
                    try {
                        let data = JSON.parse(res);
                        let htmldata = '<option value="">Select City</option>';
                        if (data && Array.isArray(data)) {
                            data.forEach(item => {
                                htmldata += `<option value="${item.city}">${item.city}</option>`;
                            });
                        }
                        $('#' + type + '_city').html(htmldata);
                    } catch (error) {
                        console.error('Error parsing response:', error);
                        $('#' + type + '_city').html('<option value="">Select City</option>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX error:', error);
                    $('#' + type + '_city').html('<option value="">Select City</option>');
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            var tanInput = document.querySelector('input[name="tan_no"]');
            var panInput = document.querySelector('input[name="pan_no"]');
            var tanError = document.getElementById('tan_error');
            var panError = document.getElementById('pan_error');

            tanInput.addEventListener('input', function() {
                if (tanInput.value === panInput.value) {
                    tanError.textContent = "TAN and PAN cannot be the same";
                } else {
                    tanError.textContent = "";
                }
            });

            panInput.addEventListener('input', function() {
                if (tanInput.value === panInput.value) {
                    panError.textContent = "TAN and PAN cannot be the same";
                } else {
                    panError.textContent = "";
                }
            });
        });
    </script>
@endsection

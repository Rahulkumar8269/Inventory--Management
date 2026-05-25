@extends('layouts.main')
@section('title', 'Create WareHouse - Inventory Management')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif
        <div class="dashboard-header pagetitle">
            <h1>Add New WareHouse</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('warehouse.index') }}">WareHouse</a></li>
                    <li class="breadcrumb-item active">Add</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add New WareHouse</h4>

                            <!-- Multi Columns Form -->
                            <form action="{{ route('warehouse.update', $warehouse->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <!-- Row 1 -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label for="prefix" class="form-label">Warehouse Prefix <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="prefix" class="form-control"
                                            placeholder="Enter Warehouse Prefix"
                                            value="{{ old('prefix', $warehouse->prefix) }}" required>
                                        @error('prefix')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">WareHouse Name<span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Enter Warehouse Name" value="{{ old('name', $warehouse->name) }}"
                                            required>
                                        @error('name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label>GST Number <span class="text-danger">*</span></label>
                                        <input type="text" name="gst" class="form-control"
                                            value="{{ old('gst', $warehouse->gst) }}" placeholder="Enter GST number"
                                            required>
                                        @error('gst')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label>PAN Number <span class="text-danger">*</span></label>
                                        <input type="text" name="pan" class="form-control"
                                            placeholder="Enter PAN Number" value="{{ old('pan', $warehouse->pan) }}"
                                            required>

                                        @error('pan')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                        <span id="pan_error" class="required_error" style="color: red;"></span>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label>TAN Number </label>
                                        <input type="text" name="tan" class="form-control"
                                            placeholder="Enter Basic Price" value="{{ old('tan', $warehouse->tan) }}">
                                        @error('tan')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                        <span id="tan_error" class="required_error" style="color: red;"></span>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label>Address <span class="text-danger">*</span></label>
                                        <input type="text" name="address" class="form-control"
                                            value="{{ old('address', $warehouse->address) }}" placeholder="Enter" required>
                                        @error('address')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label>Pincode <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="pincode"
                                            value="{{ old('pincode', $warehouse->pincode) }}" id="invoice_pincode"
                                            oninput="this.value = this.value.replace(/[^0-6]/g, '').slice(0,6);" required>
                                        @error('pincode')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-lg-6 mt-4">
                                        <div class="form-group">
                                            <label>State <span class="required_error">*</span></label>
                                            <select name="state" onchange="get_city_list('invoice')" class="form-control"
                                                id="invoice_state" required>
                                                <option value="{{ $state }}" selected>{{ $state }} </option>
                                                @foreach ($state_list as $state)
                                                    @if ($state->state !== $state)
                                                        <option value="{{ $state->state }}">{{ $state->state }}</option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('state')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <div class="form-group">
                                            <label>City <span class="required_error">*</span></label>
                                            <select name="city" class="form-control" id="invoice_city">
                                                <option value="{{ $city }}" selected>{{ $city }}
                                                </option>
                                                @foreach ($city_lists as $city_list)
                                                    @if ($city_list->city !== $city)
                                                        <option value="{{ $city_list->city }}">{{ $city_list->city }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('city')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <!-- Buttons -->
                                <div class="d-flex justify-content-end mt-5 mb-5">
                                    <a href="{{ route('warehouse.index') }}"
                                        class="btn btn-secondary me-3 px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5">Update</button>
                                </div>
                            </form><!-- End Multi Columns Form -->

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->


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
            var tanInput = document.querySelector('input[name="tan"]');
            var panInput = document.querySelector('input[name="pan"]');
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

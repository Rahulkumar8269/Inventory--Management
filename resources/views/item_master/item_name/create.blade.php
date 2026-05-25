@extends('layouts.main')
@section('title', 'Create Item Name - Inventory Management')
@section('content')
    <main id="main" class="main">
        @if ($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif
        <div class="dashboard-header pagetitle">
            <h1>Add New Item Name</h1>
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('item-name.index') }}">Item Name</a></li>
                    <li class="breadcrumb-item active">Add</li>
                </ol>
            </nav>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Add New Item Name</h4>

                            <!-- Multi Columns Form -->
                            <form action="{{ route('item-name.store') }}" method="POST">
                                @csrf

                                <!-- Row 1 -->
                                <div class="row mb-3">
                                    <div class="col-md-6 mt-4">
                                        <label>Item Name Group <span class="text-danger">*</span></label>
                                        <select name="item_group" class="form-select" onchange="get_group_price(this.value)"
                                            required>
                                            <option value="" selected disabled>Select Item Name Group</option>
                                            <option value="FSR">FSR</option>
                                            <option value="Light Channel">Light Channel</option>
                                            <option value="Heavy Channel">Heavy Channel</option>
                                        </select>
                                    </div>



                                    <div class="col-md-6 mt-4">
                                        <label for="name" class="form-label">Item Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Enter Item Name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mt-4">
                                        <label for="price" class="form-label">Basic Price <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="price" id="price_input" class="form-control"
                                            placeholder="Enter Basic Price" value="{{ old('price') }}" required
                                            oninput="this.value = this.value.match(/^\d*\.?\d{0,2}/)?.[0] ?? ''">
                                        @error('price')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @php
                                        $date = date('Y-m-d');
                                    @endphp
                                    <div class="col-md-6 mt-4">
                                        <label for="date" class="form-label">Date</label>

                                        <input type="date" name="date" class="form-control"
                                            value="{{ $date }}" readonly>

                                        @error('date')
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
                                <div class="d-flex justify-content-end mt-5 mb-5">
                                    <a href="{{ route('item-name.index') }}" class="btn btn-secondary me-3 px-4">Cancel</a>
                                    <button type="submit" class="btn btn-primary px-5">Save</button>
                                </div>
                            </form><!-- End Multi Columns Form -->

                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main><!-- End #main -->

    <script>
        function get_group_price(group_id) {
            // If no group is selected, stop
            if (!group_id) {
                return;
            }

            // Send AJAX request to get price
            $.ajax({
                url: "{{ route('group_price') }}", // Laravel route
                method: 'POST',
                data: {
                    group_id: group_id,
                    "_token": "{{ csrf_token() }}"
                },
                success: function(response) {
                    // If price found, set it in the price input field
                    if (response.price) {
                        $('#price_input').val(response.price);
                    } else {
                        // If no price found, set 0
                        $('#price_input').val(0);
                    }
                },
                error: function() {
                    // Show error if request fails
                    // alert('Error fetching group price.');
                }
            });
        }
    </script>
@endsection

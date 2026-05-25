@extends('layouts.main')
@section('title', 'Customer - Inventory Management')
@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Customer Details</h1>
                <nav>
                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Home</a></li>
                        <li class="breadcrumb-item">Customer Management</li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card p-4 overflow-auto" style="max-height: 600px;">
                        <h4 class="card-title mb-4">Customer Information</h4>

                        <table class="table table-bordered" style="width:50%!important;">
                            <tbody>
                                {{-- Basic Details --}}
                                <tr>
                                    <th style="width:50%!important;">Customer Code</th>
                                    <td>{{ $customer->code ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Name</th>
                                    <td>{{ $customer->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Type</th>
                                    <td>
                                        @foreach ($customer->type as $index => $type)
                                            <span>{{ $type }}@if ($index !== count($customer->type) - 1)
                                                    ,
                                                @endif
                                            </span>
                                        @endforeach
                                    </td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Company</th>
                                    <td>{{ $customer->company_name ?? '-' }}</td>
                                </tr>
                                {{-- <tr>
                                    <th style="width:50%!important;">Phone Number</th>
                                    <td>{{ $customer->phone ?? '-' }}</td>
                                </tr> --}}
                                {{-- <tr>
                                    <th style="width:50%!important;">Phone Number2</th>
                                    <td>{{ $customer->phone__2 ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Phone Number3</th>
                                    <td>{{ $customer->phone__3 ?? '-' }}</td>
                                </tr> --}}


                                {{-- Contact Details --}}
                                <tr>
                                    <th style="width:50%!important;">Phone</th>
                                    <td>{{ $customer->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Email</th>
                                    <td>{{ $customer->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">GST No</th>
                                    <td>{{ $customer->gst_no ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">PAN No</th>
                                    <td>{{ $customer->pan_no ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">TAN No</th>
                                    <td>{{ $customer->tan_no ?? '-' }}</td>
                                </tr>


                            </tbody>
                        </table>

                    </div>

                    <div class="card p-4 overflow-auto" style="max-height: 600px;">
                        <h4 class="card-title mb-4">Contact Person Details</h4>

                        <table class="table table-bordered" style="width:70%!important;">
                            <thead>
                                <tr>
                                    <th style="width:30%">Name</th>
                                    <th style="width:30%">Department</th>
                                    <th style="width:20%">Mobile</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($persons as $person)
                                    <tr>
                                        <td>{{ $person->contact_name }}</td>
                                        <td>{{ $person->contact_department }}</td>
                                        <td>{{ $person->contact_mobile }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">
                                            No contact person details found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>


                    {{-- Delivery --}}
                    <div class="card p-4 overflow-auto" style="max-height: 600px;">
                        <h4 class="card-title mb-4">Delivery Address</h4>

                        <table class="table table-bordered" style="width:50%!important;">
                            <tbody>


                                {{-- Address Details --}}
                                <tr>
                                    <th style="width:50%!important;">Address</th>
                                    <td>{{ $customer->delivery_address ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">City</th>
                                    <td>{{ $customer->delivery_city ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">State</th>
                                    <td>{{ $customer->delivery_state ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Pincode</th>
                                    <td>{{ $customer->delivery_pincode ?? '-' }}</td>
                                </tr>

                            </tbody>
                        </table>

                    </div>

                    {{-- Invoice --}}
                    <div class="card p-4 overflow-auto" style="max-height: 600px;">
                        <h4 class="card-title mb-4">Invoice Address</h4>

                        <table class="table table-bordered" style="width:50%!important;">
                            <tbody>


                                {{-- Address Details --}}
                                <tr>
                                    <th style="width:50%!important;">Address</th>
                                    <td>{{ $customer->invoice_address ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">City</th>
                                    <td>{{ $customer->invoice_city ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">State</th>
                                    <td>{{ $customer->invoice_state ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Pincode</th>
                                    <td>{{ $customer->invoice_pincode ?? '-' }}</td>
                                </tr>

                            </tbody>
                        </table>

                    </div>


                    <div class="card p-4 overflow-auto" style="max-height: 600px;">
                        <h4 class="card-title mb-4">Account Details</h4>

                        <table class="table table-bordered" style="width:50%!important;">
                            <tbody>


                                {{-- Bank Details --}}
                                <tr>
                                    <th style="width:50%!important;">Bank Name</th>
                                    <td>{{ $customer->bank_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Branch Name</th>
                                    <td>{{ $customer->branch_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Account Holder</th>
                                    <td>{{ $customer->account_holder ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Account Number</th>
                                    <td>{{ $customer->account_number ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">IFSC Code</th>
                                    <td>{{ $customer->ifsc_code ?? '-' }}</td>
                                </tr>
                            </tbody>
                        </table>


                        <div class="text-end">
                            {{-- <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-primary">Edit</a> --}}
                            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Back</a>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection

@extends('layouts.main')
@section('title', 'Part Show - Inventory Management')
@section('content')
    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Party Details</h1>
                <nav>
                    <ol class="breadcrumb">

                        <li class="breadcrumb-item"><a href="{{ route('customers.index') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('party.index') }}">Party</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('party.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card p-4 overflow-auto" style="max-height: 600px;">
                        <h4 class="card-title mb-4">Party Information</h4>

                        <table class="table table-bordered" style="width:50%!important;">
                            <tbody>
                                {{-- Basic Details --}}
                                <tr>
                                    <th style="width:50%!important;">Party Name</th>
                                    <td>{{ $party->name ?? 'N/A' }}</td>
                                </tr>
                                {{-- Contact Details --}}
                                <tr>
                                    <th style="width:50%!important;">Phone</th>
                                    <td>{{ $party->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Email</th>
                                    <td>{{ $party->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">GST No</th>
                                    <td>{{ $party->gst_no ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">PAN No</th>
                                    <td>{{ $party->pan_no ?? '-' }}</td>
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



                    {{-- Invoice --}}
                    <div class="card p-4 overflow-auto" style="max-height: 600px;">
                        <h4 class="card-title mb-4">Address</h4>

                        <table class="table table-bordered" style="width:50%!important;">
                            <tbody>


                                {{-- Address Details --}}
                                <tr>
                                    <th style="width:50%!important;">Address</th>
                                    <td>{{ $party->invoice_address ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">City</th>
                                    <td>{{ $party->invoice_city ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">State</th>
                                    <td>{{ $party->invoice_state ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th style="width:50%!important;">Pincode</th>
                                    <td>{{ $party->invoice_pincode ?? '-' }}</td>
                                </tr>

                            </tbody>
                        </table>

                        <div class="text-end">
                            {{-- <a href="{{ route('customers.edit', $party->id) }}" class="btn btn-primary">Edit</a> --}}
                            <a href="{{ route('party.index') }}" class="btn btn-secondary">Back</a>
                        </div>

                    </div>


                </div>
            </div>
        </section>
    </main>
@endsection

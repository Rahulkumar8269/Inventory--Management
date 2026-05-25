@extends('layouts.main')
@section('title', 'Show Dispatch - Inventory Management')
@section('content')
    @include('partials.alert.index')

    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Dispatch Details</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dispatch.index') }}">Dispatchs</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div>
            <div>
                {{-- Approve Button On View of those Who are Pending For Approval --}}
                @can('Dispatch-Approve')
                    @include('partials.approve', [
                        'routeName' => 'dispatch.approve',
                        'recordId' => $dispatch->id,
                        'status' => $dispatch->status,
                    ])
                @endcan

                <a href="{{ route('dispatch.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div><!-- End Page Title -->
        <section class="section">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mt-4 overflow-auto" style="max-height: 600px;">
                                    <h3 class="mb-4">Dispatch Details</h3>

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th style="width:50%">WareHouse Name</th>
                                                <td style="width:50%">{{ $dispatch->warehouse->prefix ?? 'N/A' }} </td>
                                            </tr>


                                            <tr>
                                                <th>Customer Name</th>
                                                <td>{{ $customer->name ?? 'N/A' }}
                                                    {{ $customer->last_name ?? '' }}</td>
                                            </tr>

                                            @if ($dispatch->broker == 'Yes')
                                                <tr>
                                                    <th>Party Name</th>
                                                    <td>{{ $dispatch->party->name ?? ($dispatch->customer->name ?? '') }}
                                                    </td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <th>Customer Type</th>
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
                                                <th>Dispatch No</th>
                                                <td>{{ $dispatch->dispatch_number ?? 'N/A' }}</td>
                                            </tr>



                                            <tr>
                                                <th>Dispatch Date</th>
                                                <td>{{ date('d-M-Y', strtotime($dispatch->date)) }}</td>
                                            </tr>
                                            {{-- <tr>
                                                <th>Dispatch Time</th>
                                                <td>{{ date('h:i A', strtotime($dispatch->time)) }}</td>
                                            </tr> --}}

                                            <tr>
                                                <th>Broker </th>
                                                <td>{{ $dispatch->broker ?? 'N/A' }}</td>
                                            </tr>

                                            <tr>
                                                <th>Dispatch For </th>
                                                <td>{{ $dispatch->dispatch_for ?? 'N/A' }}</td>
                                            </tr>

                                            <tr>
                                                <th>Created By</th>
                                                <td>{{ $dispatch->creator->name ?? 'N/A' }}
                                                    {{ $dispatch->creator->last_name ?? '' }}</td>
                                            </tr>

                                            <tr>
                                                <th>Status</th>
                                                <td>{{ $dispatch->status ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Remark</th>
                                                <td>{{ $dispatch->remark ?? 'N/A' }}</td>
                                            </tr>


                                        </tbody>
                                    </table>
                                </div>


                                <div class="col-lg-6 mt-4 overflow-auto" style="max-height: 600px;">
                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <h3 class="mb-0">Transport Details</h3>

                                    </div>
                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th style="width:50%">Transporter Name</th>
                                                <td style="width:50%">{{ $dispatch->transporter_name ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th>Vehicle No.</th>
                                                <td>{{ $dispatch->vehicle ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th>Driver Name</th>
                                                <td>{{ $dispatch->driver_name ?? 'N/A' }}</td>
                                            </tr>

                                            <tr>
                                                <th>E-Way Bill No.</th>
                                                <td>{{ $dispatch->eway_bill ?? 'N/A' }} </td>
                                            </tr>

                                            <tr>
                                                <th>Remark</th>
                                                <td>{{ $dispatch->transport_remark ?? 'N/A' }}</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 mt-4 overflow-auto" style="max-height: 600px;">
                                    <h3 class="mb-4">Delivery Address</h3>

                                    <table class="table table-bordered">
                                        <tbody>

                                            <tr>
                                                <th style="width:50%">Consignee Name</th>
                                                <td style="width:50%">{{ $dispatch->delivery_name ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th>Address</th>
                                                <td>{{ $dispatch->delivery_address ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th>State</th>
                                                <td>{{ $dispatch->delivery_state ?? 'N/A' }}</td>
                                            </tr>

                                            <tr>
                                                <th>City</th>
                                                <td>{{ $dispatch->delivery_city ?? 'N/A' }} </td>
                                            </tr>

                                            <tr>
                                                <th>Pincode</th>
                                                <td>{{ $dispatch->delivery_pincode ?? 'N/A' }}</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>

                                <div class="col-lg-6 mt-4 overflow-auto" style="max-height: 600px;">
                                    <h3 class="mb-4">Invoice Address</h3>

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th style="width:50%">Bill To</th>
                                                <td style="width:50%">
                                                    {{ $dispatch->bill_to ?? 'N/A' }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Address</th>
                                                <td>{{ $dispatch->invoice_address ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th>State</th>
                                                <td>{{ $dispatch->invoice_state ?? 'N/A' }}</td>
                                            </tr>

                                            <tr>
                                                <th>City</th>
                                                <td>{{ $dispatch->invoice_city ?? 'N/A' }} </td>
                                            </tr>

                                            <tr>
                                                <th>Pincode</th>
                                                <td>{{ $dispatch->invoice_pincode ?? 'N/A' }}</td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- SAuda Agreed Price -->
                    @include('partials.dispatch_items.sauda_price')


                    @if ($selected_items->isNotEmpty())
                        <div class="card mt-5">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 mt-4 overflow-auto" style="max-height: 600px;">
                                        <h3 class="mb-4">Dispatch Items List Details</h3>

                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>S. No</th>
                                                    <th>Sales <br> Order No </th>
                                                    <th>Item </th>
                                                    <th>Size </th>

                                                    <th>Length</th>
                                                    <th>Sales <br>Order Qty(MT)</th>
                                                    <th>Sales <br>Order Item Qty(MT)</th>

                                                    <th>Dispatched <br> Qty(MT)</th>
                                                    <th>Negotiated <br> Price (MT)</th>
                                                    <th>Laoding <br> Charge </th>

                                                    <th>Insurance</th>
                                                    <th>Commission</th>
                                                    <th>OverBilling</th>
                                                    <th>Other <br> Extra Charges</th>
                                                    <th>Amount</th>

                                                    <th>Total Amount</th>
                                                    <th>Payment Term</th>
                                                    <th>Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($selected_items as $item)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        <td>{{ $item->sauda->sauda_number ?? 'N/A' }}</td>
                                                        <td>{{ $item->item->name ?? 'N/A' }}</td>
                                                        <td>{{ $item->size->size ?? 'N/A' }} </td>
                                                        <td>{{ $item->length ?? 'N/A' }}</td>
                                                        <td>{{ $item->sauda_quantity ?? 'N/A' }}</td>
                                                        <td>{{ $item->sauda_item_quantity ?? 'N/A' }}</td>
                                                        <td>{{ $item->dis_quantity ?? 'N/A' }}</td>
                                                        <td>{{ $item->sauda_negotiate_price ?? 'N/A' }}</td>
                                                        <td>{{ $item->loading_charge ?? 'N/A' }}</td>
                                                        <td>{{ $item->insurance ?? 'N/A' }} </td>
                                                        <td>{{ $item->commission ?? 'N/A' }} </td>
                                                        <td>{{ $item->over_billing ?? 'N/A' }} </td>
                                                        <td>{{ $item->other_charges ?? 'N/A' }} </td>
                                                        <td>{{ $item->final_price ?? 'N/A' }} </td>
                                                        <td>{{ $item->total_price ?? 'N/A' }} </td>
                                                        <td>{{ $item->payment_type ?? 'N/A' }}
                                                            <br>
                                                            @if ($item->payment_type == 'Other')
                                                                ({{ $item->other_payment_type ?? 'N/A' }})
                                                            @endif
                                                        </td>
                                                        <td>{{ $item->remark_item ?? 'N/A' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="17" class="text-center">No items found.</td>
                                                    </tr>
                                                @endforelse
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <td class="text-end" colspan="7"><b>Total</b></td>
                                                    <td>{{ $dispatch->total__dis_quantity ?? 0.0 }}</td>

                                                    <td colspan="7"></td>
                                                    <td class="text-left">{{ $dispatch->total_amount }} </td>
                                                    <td colspan="2"></td>

                                                </tr>
                                            </tfoot>
                                        </table>


                                    </div>

                                </div>



                            </div>
                        </div>
                    @endif


                    {{-- for attachment details --}}
                    @include('partials.attachment.show', [
                        'cancelRoute' => 'dispatch_show',
                    ])

                    <div class="d-flex justify-content-end mb-5">
                        <div class="col-md-4">
                            <div class="card w-100 d-flex flex-column">
                                <div class="card-body mt-4">

                                    <table class="table table-bordered">
                                        <tbody>
                                            <tr>
                                                <th style="width:50%">Total Amount</th>
                                                <td style="width:50%">{{ $dispatch->total_amount ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th style="width:50%">Issurance On Sale</th>
                                                <td style="width:50%">{{ $dispatch->insurance_on_sale ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th style="width:50%">Net Total Amount</th>
                                                <td style="width:50%">{{ $dispatch->round_total_amount ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th style="width:50%">GST Type</th>
                                                <td style="width:50%">{{ $dispatch->gst_type ?? 'N/A' }} </td>
                                            </tr>
                                            <tr>
                                                <th>GST %</th>
                                                <td>{{ $dispatch->percent ?? 'N/A' }} %</td>
                                            </tr>
                                            @if ($dispatch->gst_type === 'Central')
                                                <tr>
                                                    <th>IGST</th>
                                                    <td> {{ $dispatch->i_gst ?? '0.00' }} </td>
                                                </tr>
                                            @endif
                                            @if ($dispatch->gst_type === 'State')
                                                <tr>
                                                    <th>SGST</th>
                                                    <td> {{ $dispatch->s_gst ?? '0.00' }} </td>
                                                </tr>
                                            @endif
                                            @if ($dispatch->gst_type === 'State')
                                                <tr>
                                                    <th>CGST</th>
                                                    <td> {{ $dispatch->c_gst ?? '0.00' }} </td>
                                                </tr>
                                            @endif

                                            <tr>
                                                <th>Grand Total Amount</th>
                                                <td>{{ $dispatch->grand_total_amount ?? 'N/A' }}</td>
                                            </tr>

                                        </tbody>
                                    </table>

                                </div>

                                <div class="text-end p-4">
                                    <a href="{{ route('dispatch.index') }}" class="btn btn-secondary">Back</a>
                                </div>
                            </div>
                        </div>
                    </div>



                </div>



            </div>


        </section>

    </main><!-- End #main -->
@endsection

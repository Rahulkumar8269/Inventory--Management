@extends('layouts.main')
@section('title', 'Show Sales Order - Inventory Management')
@section('content')
    @include('partials.alert.index')

    <main id="main" class="main">
        <div class="dashboard-header pagetitle d-flex justify-content-between align-items-center">
            <div>
                <h1>Sales Order Details</h1>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('sales-order.index') }}">Sales Order</a></li>
                        <li class="breadcrumb-item active">Details</li>
                    </ol>
                </nav>
            </div>
            <div>
                {{-- Approve Button On View of those Who are Pending For Approval --}}
                @can('Sales-Order-Approve')
                    @include('partials.approve', [
                        'routeName' => 'sauda.approve',
                        'recordId' => $sauda->id,
                        'status' => $sauda->status,
                    ])
                @endcan

                <a href="{{ route('sales-order.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
        <!-- End Page Title -->
        <section class="section">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6 mt-4 overflow-auto" style="max-height: 600px;">
                            <h3 class="mb-4">Sales Order Details</h3>
                            <table class="table table-bordered">
                                <tbody>

                                    <tr>
                                        <th style="width:30%">Sales Order Number</th>
                                        <td>{{ $sauda->sauda_number ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Customer Name</th>
                                        <td>{{ $sauda->customer->name ?? 'N/A' }}
                                            {{ $sauda->customer->last_name ?? '' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Customer Type</th>
                                        <td>
                                            @foreach ($sauda->customer->type as $index => $type)
                                                <span>{{ $type }}@if ($index !== count($sauda->customer->type) - 1)
                                                        ,
                                                    @endif
                                                </span>
                                            @endforeach
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Contact Person</th>
                                        <td>{{ $sauda->contact_person ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Sales Order Date</th>
                                        <td>{{ isset($sauda->date) ? date('d-M-Y', strtotime($sauda->date)) : 'N/A' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Sales Order Quantity</th>
                                        <td>{{ $sauda->sauda_quantity ?? 'N/A' }}</td>

                                    </tr>
                                    <tr>
                                        <th>Sales Order Payment Term</th>
                                        <td>{{ $sauda->payment_type ?? 'N/A' }}
                                            <br>
                                            @if ($sauda->payment_type == 'Other')
                                                ( {{ $sauda->other_payment_type ?? 'N/A' }} )
                                            @endif

                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Created By</th>
                                        <td>{{ $sauda->creator->name ?? 'N/A' }}
                                            {{ $sauda->creator->last_name ?? ' ' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Status</th>
                                        <td>{{ $sauda->status ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Remark</th>
                                        <td style=" text-wrap: auto;">{{ $sauda->remark ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Change Status Date</th>
                                        <td>
                                            @if (!empty($sauda->status_changed_date))
                                                {{ date('d-M-Y', strtotime($sauda->status_changed_date)) }}
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Change Status Remark</th>
                                        <td style=" text-wrap: auto;">{{ $sauda->status_changed_remark ?? 'N/A' }}</td>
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
                                        <th>Address</th>
                                        <td>{{ $sauda->delivery_address ?? 'N/A' }} </td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td>{{ $sauda->delivery_state ?? 'N/A' }}</td>
                                    </tr>

                                    <tr>
                                        <th>City</th>
                                        <td>{{ $sauda->delivery_city ?? 'N/A' }} </td>
                                    </tr>

                                    <tr>
                                        <th>Pincode</th>
                                        <td>{{ $sauda->delivery_pincode ?? 'N/A' }}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>

                        <div class="col-lg-6 mt-4 overflow-auto" style="max-height: 600px;">
                            <h3 class="mb-4">Invoice Details</h3>

                            <table class="table table-bordered">
                                <tbody>

                                    <tr>
                                        <th>Address</th>
                                        <td>{{ $sauda->invoice_address ?? 'N/A' }} </td>
                                    </tr>
                                    <tr>
                                        <th>State</th>
                                        <td>{{ $sauda->invoice_state ?? 'N/A' }}</td>
                                    </tr>

                                    <tr>
                                        <th>City</th>
                                        <td>{{ $sauda->invoice_city ?? 'N/A' }} </td>
                                    </tr>

                                    <tr>
                                        <th>Pincode</th>
                                        <td>{{ $sauda->invoice_pincode ?? 'N/A' }}</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>


            @if ($reasons->isNotEmpty())
                <div class="card mt-5">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mt-4 overflow-auto" style="max-height: 600px;">
                                <h3 class="mb-4">Updated Reasons</h3>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S. No</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>User Name</th>
                                            <th>Reason Remark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($reasons as $reason)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ date('d-M-Y', strtotime($reason->created_at)) ?? 'N/A' }}</td>
                                                <td>{{ date('h:i A', strtotime($reason->created_at)) ?? 'N/A' }}</td>
                                                <td>{{ $reason->user->name ?? 'N/A' }}
                                                    {{ $reason->user->last_name ?? '' }}
                                                </td>
                                                <td>{{ $reason->reason_remark ?? 'N/A' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center">No reason found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>


                            </div>

                        </div>
                    </div>
                </div>
            @endif

            <div class="card mt-5">
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 mt-4 overflow-auto" style="max-height: 600px;">
                            <h3 class="mb-4">Sales Order Item</h3>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>S. No</th>
                                        <th>Group Name</th>
                                        <th>Basic Price </th>
                                        <th>Agreed Sales Order Basic Price </th>
                                        <th>Remark </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($selected_groups as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $item->sauda_group ?? 'N/A' }}</td>
                                            <td>{{ $item->sauda_basic_price ?? 'N/A' }} </td>
                                            <td>{{ $item->agreed_basic_price ?? 'N/A' }}
                                            </td>
                                            <td>{{ $item->sauda_remark ?? 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">No items found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>


                        </div>

                    </div>
                </div>
            </div>





            @if ($selected_items->isNotEmpty())
                <div class="card mt-5">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mt-4 overflow-auto" style="max-height: 600px;">
                                <h3 class="mb-4">Sales Order Items List Details</h3>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S. No</th>
                                            <th>Item </th>
                                            <th>Size </th>
                                            <th>Length</th>
                                            <th>Quantity(MT)</th>
                                            <th>Agreed Sales Order <br> Basic Price (MT)</th>
                                            <th>Rate </th>
                                            <th>Calculated <br> Price(MT)</th>
                                            <th>Negotiated <br> Price(MT)</th>

                                            <th>Loading Charge </th>
                                            <th>Insurance </th>
                                            <th>Commission </th>
                                            <th>Overbilling </th>
                                            <th>Other <br> Extra Charges </th>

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
                                                <td>{{ $item->item->name ?? 'N/A' }}</td>
                                                <td>{{ $item->size->size ?? 'N/A' }} </td>
                                                <td>
                                                    @if ($item->length === null)
                                                        N/A
                                                    @elseif(is_numeric($item->length))
                                                        {{ $item->length }}
                                                    @else
                                                        {{ strtoupper($item->length) }}
                                                    @endif
                                                </td>
                                                <td>{{ $item->quantity ?? 'N/A' }}</td>
                                                <td>{{ $item->basic_price ?? 'N/A' }}</td>
                                                <td>{{ $item->rate ?? 'N/A' }}</td>
                                                <td>{{ $item->price_mt }} </td>
                                                <td>{{ $item->negotiated_price }} </td>
                                                <td>{{ $item->loading_charge }} </td>
                                                <td>{{ $item->insurance }} </td>
                                                <td>{{ $item->commission }} </td>
                                                <td>{{ $item->over_billing }} </td>
                                                <td>{{ $item->other_charges }} </td>
                                                <td>{{ $item->final_price }} </td>
                                                <td>{{ $item->total_price }} </td>
                                                <td>{{ $item->sauda_item_payment_type ?? 'N/A' }}
                                                    <br>
                                                    @if ($item->sauda_item_payment_type == 'Other')
                                                        ({{ $item->sauda_item_other_payment_type ?? 'N/A' }})
                                                    @endif
                                                </td>
                                                <td>{{ $item->remark_item ?? 'N/A' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="12" class="text-center">No items found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                    <tfoot>
                                        <tr>
                                            <td class="text-end" colspan="4"><b>Total</b></td>
                                            <td>{{ $sauda->total_quantity }}</td>

                                            <td colspan="10"></td>
                                            <td class="text-left">{{ $sauda->grand_total_amount }} </td>
                                            <td colspan="3"></td>

                                        </tr>
                                    </tfoot>
                                </table>


                            </div>

                        </div>


                    </div>
                </div>
            @endif


            @if ($dispatched_items->isNotEmpty())
                <div class="card mt-5">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 mt-4 overflow-auto" style="max-height: 600px;">
                                <h3 class="mb-4">Dispatched Items List Details</h3>

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S No</th>
                                            <th>Sales Order No </th>
                                            <th>Dispatch No </th>
                                            <th>Item </th>
                                            <th>Size </th>

                                            <th>Length</th>
                                            <th>Sales Order <br> Qty(MT)</th>
                                            <th>Sales Order <br> Item Qty(MT)</th>

                                            <th>Dispatched <br> Qty(MT)</th>
                                            <th>Negotiated <br> Price (MT)</th>
                                            <th>Laoding <br> Charge </th>

                                            <th>Insurance </th>
                                            <th>Commission </th>

                                            <th>Overbilling </th>
                                            <th>Other <br> Extra Charges</th>

                                            <th>Amount (₹) </th>
                                            <th>Total Amount (₹) </th>
                                            <th>Payment Term </th>

                                            <th>Remark </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($dispatched_items as $dis_item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $dis_item->sauda->sauda_number ?? 'N/A' }}</td>
                                                <td>{{ $dis_item->dispatch->dispatch_number ?? 'N/A' }}</td>
                                                <td>{{ $dis_item->item->name ?? 'N/A' }}</td>
                                                <td>{{ $dis_item->size->size ?? 'N/A' }} </td>
                                                <td>{{ $dis_item->length ?? 'N/A' }}</td>
                                                <td>{{ $dis_item->sauda->sauda_quantity ?? '0' }}</td>
                                                <td>{{ $dis_item->sauda_item_quantity ?? '0' }}</td>
                                                <td>{{ $dis_item->dis_quantity ?? '0' }}</td>
                                                <td>{{ $dis_item->sauda_negotiate_price ?? '0' }}</td>
                                                <td>{{ $dis_item->loading_charge ?? '0' }}</td>
                                                <td>{{ $dis_item->insurance ?? '0' }}</td>
                                                <td>{{ $dis_item->commission ?? '0' }}</td>
                                                <td>{{ $dis_item->over_billing ?? '0' }}</td>
                                                <td>{{ $dis_item->other_charges ?? '0' }}</td>
                                                <td>{{ $dis_item->final_price ?? '0' }}</td>
                                                <td>{{ $dis_item->total_price ?? '0' }}</td>
                                                <td>{{ $dis_item->payment_type ?? 'N/A' }}
                                                    <br>
                                                    @if ($dis_item->payment_type == 'Other')
                                                        ({{ $dis_item->other_payment_type ?? 'N/A' }})
                                                    @endif
                                                </td>
                                                <td>{{ $dis_item->remark_item ?? 'N/A' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="18" class="text-center">No items found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                    <tfoot>

                                        <tr>
                                            <td class="text-end" colspan="8"><b>Total</b></td>
                                            <td>{{ $totalDisQty ?? 0.0 }}</td>

                                            <td colspan="7"></td>
                                            <td class="text-left">{{ $totalAmt ?? 0.0 }} </td>
                                            <td colspan="2"></td>

                                        </tr>
                                    </tfoot>
                                </table>


                            </div>

                        </div>

                        <!-- Inside partials/enq/attachment.blade.php -->

                        @if ($selected_images->isEmpty())
                            <div class="text-end p-4">
                                <a href="{{ route('sales-order.index') }}" class="btn btn-secondary mt-3">Back</a>
                            </div>
                        @endif


                    </div>
                </div>
            @endif

            {{-- for attachment details --}}
            @include('partials.attachment.show', [
                'cancelRoute' => route('sales-order.index'),
            ])


        </section>

    </main><!-- End #main -->
@endsection

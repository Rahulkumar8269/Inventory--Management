<div class="card mt-5">
    <div class="card-body">
        <div class="row">
            <div class="col-lg-12 mt-4">
                <h3 class="mb-4"> Items Details</h3>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>S No.</th>
                            <th>Item Name</th>
                            <th>Size</th>
                            <th>Quantity (MT)</th>
                            <th>Basic Price</th>
                            <th>Tax(%)</th>
                            <th>Rate</th>
                            <th>Total Amount</th>
                            <th>Remark</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($selected_items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->item->name ?? 'N/A' }}</td>
                                <td>{{ $item->size->size ?? 'N/A' }} ( {{ $item->size->weight ?? '' }}
                                    )</td>
                                <td>{{ $item->quantity ?? 'N/A' }}</td>
                                <td>{{ $item->basic_price ?? 'N/A' }}</td>
                                <td>
                                    <div class="d-flex">
                                        GST {{ $item->gst_percent ?? 'N/A' }} %
                                    </div>
                                    @if ($type === 'central_gst')
                                        <div class="mt-1">{{ $item->igst ?? 'N/A' }}</div>
                                    @else
                                        <div class="d-flex mt-1">
                                            <div class="me-2">{{ $item->sgst ?? 'N/A' }}</div>
                                            <div class="me-2">{{ $item->cgst ?? 'N/A' }}</div>
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $item->rate ?? 'N/A' }}</td>
                                <td>
                                    {{ $item->total_price }}
                                </td>
                                <td>{{ $item->remark_item ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No items found.</td>
                            </tr>
                        @endforelse
                    </tbody>

                    <tfoot>
                        <tr>
                            <td></td>
                            <td></td>
                            <td class="text-end"><b>Total</b></td>
                            <td>{{ $total_quantity }}</td>
                            <td>{{ $total_basic_price }}</td>
                            <td></td>
                            <td>{{ $total_rate }}</td>
                            <td>{{ $grand_total_amount }}</td>
                            <td></td>

                        </tr>
                    </tfoot>
                </table>


            </div>
            @if ($selected_images->isEmpty())
                <div class="text-end">
                    <a href="{{ $cancelRoute ?? '#' }}" class="btn btn-secondary mt-3">Back</a>
                </div>
            @endif


        </div>
    </div>
</div>

@if ($selected_images->isNotEmpty())
    <div class="dashboard-header pd-30 card-box mb-30 mt-4">

        <div class="wizard-content">

            <div class="pd-15 ms-3">
                <h4 class="text-blue h4">Attachment Details</h4>
            </div>

            <div class="wizard-content">
                <section>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="container mt-4">
                                <div class="form-group">
                                    <div class=" ">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>File</th>
                                                    <th>Remarks</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($selected_images as $img)
                                                    <tr>
                                                        <td>
                                                            @if (!empty($img->file_path))
                                                                @php
                                                                    $filename =
                                                                        $img->file_name ?? basename($img->file_path);
                                                                    $filePath = 'storage/' . $img->file_path;
                                                                @endphp

                                                                <a href="{{ asset($filePath) }}"
                                                                    class="link-primary text-primary" target="_blank">
                                                                    {{ $filename }}
                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td>{{ $img->atch_remarks ?? 'N/A' }}</td>
                                                    </tr>
                                                @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="text-end">
            <a href="{{ $cancelRoute ?? '#' }}" class="btn btn-secondary mt-3">Back</a>
        </div>

    </div>
@endif

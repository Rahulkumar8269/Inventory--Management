<!--  Sauda Items List -->
<style>
    .note-text {
        position: absolute;
        top: -12px;
        left: 0;
        font-size: 10px;
        color: red;
    }

    .th-wrapper {
        position: relative;
    }
</style>
<div class="card mb-4">
    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
        Dispatch Items List

        <button type="button" class="btn btn-success" onclick="add_Row_items(event)">Add
            Row</button>
    </div>
    <div>
        <p style="color: red" class="ps-3 m-0">
            Note <br>
            1. Dispatch quantity cannot exceed the total Sales Order quantity plus the allowed Threshold %. <br>
            2. ₹300 will be added for <b>FSR</b> group length 18, 20 and 22.
        </p>

    </div>
    <div class="card-body table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Sales Order No <span class="text-danger">*</span></th>
                    <th>Item <span class="text-danger">*</span></th>

                    <th>Size <span class="text-danger">*</span></th>
                    <th>Length (ft) <span class="text-danger">*</span></th>
                    <th>Sales <br> Order Quantity</th>
                    <th>Remaining <br> Sales Order Qty(MT)</th>
                    <th>Sales Order <br> Item Qty(MT) </th>
                    <th>Stock <br> Qty(MT)</th>
                    <th>Dispatch <br> Qty (MT) <span class="text-danger">*</span></th>

                    {{-- <th>Item Remaining Qty</th> --}}
                    {{-- <th>Item Rate(Rs)</th>
                    <th>Sales Order Basic Price
                        (/MT) </th> --}}
                    <th class="th-wrapper">
                        Negotiated <br> Price (MT) <span class="text-danger">*</span>
                        <span class="note-text">Note: GST Exclusive</span>
                    </th>

                    <th>Loading Charge </th>
                    <th>Insurance </th>
                    <th>Commission </th>

                    <th>Overbilling </th>
                    <th>Other <br> Extra Charges </th>
                    <th>Amount (₹) </th>
                    <th>Total Amount (₹) </th>
                    <th>Payment Term <span class="text-danger">*</span></th>

                    <th>Remark </th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="productTable">

            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>

                    <td class="text-end"><b>Total</b></td>
                    <td><input type="number" name="total__dis_quantity" class="form-control"
                            value="{{ $dispatch->total__dis_quantity }}" id="total__dis_quantity" readonly></td>
                    <td></td>
                    <td> </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td>
                        <input type="number" name="total_amount" class="form-control"
                            value="{{ $dispatch->total_amount }}" id="total__basic_amount" readonly>
                    </td>

                    </td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>

                </tr>
            </tfoot>
        </table>

        <style>
            #productTable td:first-child select,
            #productTable td:first-child input {
                width: 200px !important;
            }

            #productTable td:nth-child(2) select,
            #productTable td:nth-child(2) input {
                width: 150px !important;
            }

            #productTable td:nth-child(3) select,
            #productTable td:nth-child(3) input {
                width: 150px !important;
            }

            #productTable td:nth-child(5) select,
            #productTable td:nth-child(5) input {
                width: 150px !important;
            }

            #productTable td:nth-child(6) select,
            #productTable td:nth-child(6) input {
                width: 150px !important;
            }

            /* Mobile (max 768px) */
            @media (max-width: 768px) {

                #productTable td:first-child select,
                #productTable td:first-child input {
                    width: 100px !important;
                }

                #productTable td:nth-child(2) select,
                #productTable td:nth-child(2) input {
                    width: 100px !important;
                }

                #productTable td:nth-child(3) select,
                #productTable td:nth-child(3) input {
                    width: 100px !important;
                }

                #productTable td:nth-child(5) select,
                #productTable td:nth-child(5) input {
                    width: 110px !important;
                }

                #productTable td:nth-child(6) select,
                #productTable td:nth-child(6) input {
                    width: 110px !important;
                }

            }
        </style>
        <script>
            var lastItemId = 1; // Initial Item ID

            @include('partials.dispatch_items.edit_fetch_row')

            @include('partials.dispatch_items.add_row')

            function resetLastItemId() {
                lastItemId = 1; // Reset to initial Item ID
                // Clear all rows inside the tbody
                document.getElementById("productTable").innerHTML = "";

                document.getElementById('total__quantity').value = 0.000;
                document.getElementById('total__basic_price').value = 0.00;
                document.getElementById('total__rate').value = 0.00;
                document.getElementById('total__basic_amount').value = 0.00;

            }

            function deleteRow_items(button, lastItemId) {
                var row = button.parentNode.parentNode;
                var table = document.getElementById("productTable");
                var rowIndex = row.rowIndex;

                row.parentNode.removeChild(row);

                calculat_price(lastItemId);

                lastItemId--;

            }
        </script>


    </div>

</div>

<!-- End  Sauda Items List -->


<script>
    //  function for get_ group_ name
    function get_group_name(val, lastItemId) {
        $.ajax({
            url: "{{ route('group_data') }}",
            method: "POST",
            data: {
                item_id: val,
                "_token": "{{ csrf_token() }}",
            },
            success: function(res) {

                $(`#store_group__${lastItemId}`).val(res.group);
            },
            error: function(err) {
                console.error("Error fetching item data:", err);
            }
        });
    }

    //  function for check dupllicate item row
    function get_suada_qty_data(val, lastItemId) {

        $.ajax({
            url: "{{ route('sauda_data') }}",
            method: "POST",
            data: {
                sauda_id: val,
                "_token": "{{ csrf_token() }}",
            },
            success: function(res) {

                $(`#length__${lastItemId}`).val('');

                $(`#sauda_quantity__${lastItemId}`).val(res.quantity);
                $(`#sauda__payment_type${lastItemId}`).val(res.payment_type);
                $(`#other__type_input_${lastItemId}`).val(res.other_payment_type);

                let p_value = res.payment_type;

                // Manually trigger the function
                sauda_item_change__payment_type(p_value, lastItemId);
            },
            error: function(err) {
                console.error("Error fetching item data:", err);
            }
        });
    }






    // Function for check all items qty
    function check_all_dispatch_qty(val, lastItemId) {
        let saudaId = $(`#sauda__id__${lastItemId}`).val();
        let maxQty = parseFloat($(`#sauda_quantity__${lastItemId}`).val()) || 0;
        let remaining = parseFloat($(`#remmaining_sauda_quantity__${lastItemId}`).val()) || 0;
        let threshold_val = parseFloat($('#company__threshold').val()) || 0;

        // console.log(threshold_val);

        const extraQty = (maxQty * threshold_val) / 100;
        let total__qty = remaining + extraQty;

        let totalQty = 0;

        if (saudaId === null) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: `Please select sales order.`,
                confirmButtonText: 'Ok',
                reverseButtons: true
            });
            $(`#dis_quantity${lastItemId}`).val('');
        }

        $("input[name='sauda_id[]'], select[name='sauda_id[]']").each(function() {
            let currentSaudaId = $(this).val();
            let Souda__thisId = $(this).attr('id') || ''; // ensure string
            if (!Souda__thisId.includes('sauda__id__')) {
                // console.warn('Missing or invalid ID for element:', this);
                return; // skip this iteration safely
            }

            let Souda__rowId = Souda__thisId.replace('sauda__id__', '');

            if (currentSaudaId == saudaId) {
                let qty = parseFloat($(`#dis_quantity${Souda__rowId}`).val()) || 0;
                totalQty += qty;
            }
        });

        // console.log(`Allowed: ${total__qty}, Entered: ${totalQty}`);

        if (totalQty > total__qty) {
            Swal.fire({
                icon: 'warning',
                title: 'Quantity Exceeded',
                text: `Quantity exceeded. Allowed limit (Qty + Threshold): ${total__qty}`,
                showCancelButton: true,
                confirmButtonText: 'Continue Anyway',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
            }).then((result) => {
                if (result.isDismissed) {
                    // 🧹 User clicked on Cancel → clear input and recalculate totals
                    $(`#dis_quantity${lastItemId}`).val('');
                    updateFooterTotals();
                    calculat_price(lastItemId);
                }
                // ✅ If Continue: do nothing, allow the value
            });
        }
    }

    // Function for check item quantity
    // function check_item_qty(val, lastItemId) {
    //     let item_qty = parseFloat($(`#sauda_item_quantity__${lastItemId}`).val());
    //     if (val > item_qty) {
    //         Swal.fire({
    //             icon: 'warning',
    //             title: 'Oops!',
    //             text: `Dispatch quantity exceeded — maximum allowed is: ${item_qty}`,
    //             confirmButtonText: 'Ok',
    //             reverseButtons: true
    //         });
    //         $(`#dis_quantity${lastItemId}`).val('');
    //     }
    // }



    // Function to check length
    function check__length(val, lastItemId) {
        let g_value = $(`#store_group__${lastItemId}`).val();

        // Define the allowed lengths in JS
        const allowedLengths = ['R', '18', '20', '22', 'SL', 'FL'];

        if (g_value === "FSR") {
            if (!allowedLengths.includes(val)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oops!',
                    text: `Item length not matched. Allowed lengths: ${allowedLengths.join(', ')}`,
                    confirmButtonText: 'Ok',
                    reverseButtons: true
                });
                $(`#length__${lastItemId}`).val('');
            }
        }
    }

    $(document).ready(function() {
        $('[id^="sauda__payment_type"]').each(function() {
            let id = $(this).attr('id').replace('sauda__payment_type', '');
            let val = $(this).val();

            // Manually trigger the function
            sauda_item_change__payment_type(val, id);
        });
    });

    function sauda_item_change__payment_type(val, id) {

        const wrapper = document.getElementById(`sauda_item_other__type_input_${id}`);
        const input = wrapper.querySelector('input');

        if (val === 'Other') {
            wrapper.classList.remove('d-none');
        } else {
            wrapper.classList.add('d-none');
            input.value = '';
        }
    }




    function qty_resetRow_in_data(lastItemId) {
        // Reset specific input fields in the row
        $(`#quantity_${lastItemId}`).val('');
    }


    $(document).ready(function() {

        $('#customer_input').select2();

        $(document).on('select2:open', () => {
            document.querySelector('.select2-search__field').focus();
        });

    });

    //  function for check dupllicate item row
    function get_stock_qty(val, lastItemId) {

        let war_id = $('#war_id').val();
        let sauda_id = $(`#sauda__id__${lastItemId}`).val();
        let item_id = $(`#enq_item_id_${lastItemId}`).val();
        let size_id = $(`#size_id_${lastItemId}`).val();
        let group = $(`#store_group__${lastItemId}`).val();

        $(`#sauda_item_quantity__${lastItemId}`).val('');

        $.ajax({
            url: "{{ route('stock_data') }}",
            method: "POST",
            data: {
                war_id: war_id,
                sauda_id: sauda_id,
                item_id: item_id,
                size_id: size_id,
                group: group,
                length: val,
                "_token": "{{ csrf_token() }}",
            },
            success: function(res) {

                $(`#sauda_item_quantity__${lastItemId}`).val(res.sauda_item_qty);
                $(`#stc_qty_quantity__${lastItemId}`).val(res.stock_qty);
                $(`#sauda_negotiated_price_${lastItemId}`).val((res.negotiate_price));
                $(`#remmaining_sauda_quantity__${lastItemId}`).val(res.remaining);

                calculat_price(lastItemId);
            },
            error: function(err) {
                console.error("Error fetching item data:", err);
            }
        });
    }


    //  function for check dupllicate item row
    function check_same_data(lastItemId) {

        const currentsaudaId = document.getElementById(`sauda__id__${lastItemId}`);
        const currentItemId = document.getElementById(`enq_item_id_${lastItemId}`);
        const currentSize = document.getElementById(`size_id_${lastItemId}`);
        const currentLength = document.getElementById(`length__${lastItemId}`);

        const value_currentSaudaId = currentsaudaId?.value;
        const value_currentItemId = currentItemId?.value;
        const value_currentSize = currentSize?.value;
        const value_currentLength = currentLength?.value?.replace(/\s+/g, '').toLowerCase();


        if (!value_currentSaudaId || !value_currentItemId || !value_currentSize || !value_currentLength) return;

        let isDuplicate = false;

        // Check all rows except the current one
        $('[id^="enq_item_id_"]').each(function() {
            const thisId = $(this).attr('id'); // enq_item_id_1, enq_item_id_2, etc.
            const rowId = thisId.replace('enq_item_id_', '');

            if (parseInt(rowId) === parseInt(lastItemId)) return; // skip current row

            const saudaVal = $(`#sauda__id__${rowId}`).val();
            const itemVal = $(`#enq_item_id_${rowId}`).val();
            const sizeVal = $(`#size_id_${rowId}`).val();
            const lengthVal = $(`#length__${rowId}`).val()?.replace(/\s+/g, '').toLowerCase();

            if (
                saudaVal && itemVal && sizeVal && lengthVal &&
                saudaVal === value_currentSaudaId &&
                itemVal === value_currentItemId &&
                sizeVal === value_currentSize &&
                lengthVal === value_currentLength
            ) {
                isDuplicate = true;
                return false; // stop loop
            }
        });

        if (isDuplicate) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: 'Duplicate entry found.'
            }).then(() => {
                resetRow_in_same_data(event, lastItemId);
            });
        }
    }


    function resetRow_in_same_data(event, lastItemId) {
        event.preventDefault();

        // Reset specific input fields in the row
        //  $(`#enq_item_id_${lastItemId}`).val('').trigger('change');
        //  $(`#size_id_${lastItemId}`).val('').trigger('change');
        // const $sauda__ = $(`#sauda__id__${lastItemId}`);
        const $item = $(`#enq_item_id_${lastItemId}`);
        const $size = $(`#size_id_${lastItemId}`);

        // Reset Select2 only if value is not already empty
        // if ($sauda__.val()) {
        //     $sauda__.val(null).trigger('change.select2');
        // }
        if ($item.val()) {
            $item.val(null).trigger('change.select2');
        }
        if ($size.val()) {
            $size.val(null).trigger('change.select2');
        }

        $(`#store_group__${lastItemId}`).val('').trigger('change');
        $(`#length__${lastItemId}`).val('');
        // $(`#sauda_quantity__${lastItemId}`).val('');
        // $(`#sauda_item_quantity__${lastItemId}`).val('');
        $(`#stc_qty_quantity__${lastItemId}`).val('');
        $(`#delivered_quantity${lastItemId}`).val('');
        $(`#dis_quantity${lastItemId}`).val('');
        $(`#sauda_negotiated_price_${lastItemId}`).val('');
        $(`#loading_charge_${lastItemId}`).val('');
        $(`#insurance_${lastItemId}`).val('');
        $(`#commission_${lastItemId}`).val('');
        $(`#over_billing_${lastItemId}`).val('');
        $(`#other_charges__${lastItemId}`).val('');
        $(`#final_price__${lastItemId}`).val('');
        $(`#total_price${lastItemId}`).val('');
        $(`#sauda__payment_type${lastItemId}`).val('');
        $(`#remark_item_${lastItemId}`).val('');
    }

    function get_size_data(id, lastItemId) {
        $.ajax({
            url: "{{ route('item_data') }}",
            method: "POST",
            data: {
                item_id: id,
                "_token": "{{ csrf_token() }}",
            },
            success: function(res) {
                //  console.log(res);
                //  $(`#basic_price${lastItemId}`).val(res.item_data.price);
                $(`#group__${lastItemId}`).val(res.item_data.item_group);
                $(`#size_id_${lastItemId}`).empty();

                let currentGroup = res.item_data.item_group;


                // Add the default "Select Item" option
                $(`#size_id_${lastItemId}`).append(
                    '<option value="" selected disabled>Select Size</option>');

                // Check if grade_data exists and is an array
                if (Array.isArray(res.size_data)) {
                    // Loop through the grade_data and append each option
                    res.size_data.forEach(function(item) {
                        $(`#size_id_${lastItemId}`).append(
                            '<option value="' + item.id + '" >' + item.size + '</option>'
                        );
                    });
                } else {
                    $(`#size_id_${lastItemId}`).append(
                        '<option value="" selected disabled>Select Size</option>');
                }



                // After loop completes
                if (!res.size_data || res.size_data.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops!',
                        text: `Item size not categorized`,
                        confirmButtonText: 'Ok',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            resetRow_in_same_data(event, lastItemId);
                            //  resetRow_in_same_data(event, lastItemId);
                            updateFooterTotals(); // update totals

                        }
                    });
                }




                check_same_data(lastItemId);
                // Reset the total price and quantity fields
                resetRow__in_Selecting_time(lastItemId);

                calculat_price(lastItemId);
            },
            error: function(err) {
                console.error("Error fetching item data:", err);
            }
        });
    }

    function get__size_details(id, lastItemId) {
        let sauda_id = $(`#sauda__id__${lastItemId}`).val();
        let item_id = $(`#enq_item_id_${lastItemId}`).val();
        let group = $(`#store_group__${lastItemId}`).val();
        $.ajax({
            url: "{{ route('item_size.check') }}",
            method: "POST",
            data: {
                sauda_id: sauda_id,
                item_id: item_id,
                size_id: id,
                group: group,
                "_token": "{{ csrf_token() }}",
            },
            success: function(res) {
                // console.log(res);
                if (res.size_data) {
                    $(`#rate_${lastItemId}`).val(res.size_data.price);
                } else {
                    $(`#rate_${lastItemId}`).val('');
                }

                calculat_price(lastItemId);
                resetRow__in_Selecting_time(lastItemId);

            },
            error: function(err) {
                console.error("Error fetching item data:", err);
            }
        });
    }


    function resetRow__in_Selecting_time(lastItemId) {
        // Reset specific input fields in the row
        $(`#length__${lastItemId}`).val('');
        // $(`#sauda_item_quantity__${lastItemId}`).val('');
        $(`#stc_qty_quantity__${lastItemId}`).val('');
        $(`#delivered_quantity${lastItemId}`).val('');
        $(`#dis_quantity${lastItemId}`).val('');
        $(`#sauda_negotiated_price_${lastItemId}`).val('');
        $(`#loading_charge_${lastItemId}`).val('');
        $(`#insurance_${lastItemId}`).val('');
        $(`#commission_${lastItemId}`).val('');
        $(`#over_billing_${lastItemId}`).val('');
        $(`#other_charges__${lastItemId}`).val('');
        $(`#final_price__${lastItemId}`).val('');
        $(`#total_price${lastItemId}`).val('');
        // $(`#sauda__payment_type${lastItemId}`).val('');
        $(`#remark_item_${lastItemId}`).val('');
    }

    function calculat_price(lastItemId) {
        const quantity = parseFloat($(`#dis_quantity${lastItemId}`).val()) || 0;

        const sauda_negotiated_price_ = parseFloat($(`#sauda_negotiated_price_${lastItemId}`).val()) || 0;
        const loading_charge = parseFloat($(`#loading_charge_${lastItemId}`).val()) || 0;
        const insurance = parseFloat($(`#insurance_${lastItemId}`).val()) || 0;
        const commission = parseFloat($(`#commission_${lastItemId}`).val()) || 0;
        const over_billing = parseFloat($(`#over_billing_${lastItemId}`).val()) || 0;
        const other_charges = parseFloat($(`#other_charges__${lastItemId}`).val()) || 0;
        const length__ = parseFloat($(`#length__${lastItemId}`).val()) || 0;


        // ✅ Allowed lengths (without 300)
        const allowedLengths = [18, 20, 22];

        let amount = 0; // let use karo

        if (length__ != null && length__ !== "") {
            // Check if it's numeric or string (like "R", "SL", "L")
            const isNumeric = !isNaN(length__);
            const lengthVal = isNumeric ? Number(length__) : String(length__).trim().toUpperCase();

            if (isNumeric && allowedLengths.includes(lengthVal)) {
                // ✅ Numeric and allowed → +300
                amount =
                    (sauda_negotiated_price_ || 0) +
                    (loading_charge || 0) +
                    (insurance || 0) +
                    (commission || 0) +
                    (over_billing || 0) +
                    (other_charges || 0);
            } else if (["R", "SL", "L"].includes(lengthVal)) {
                // ✅ Text type → no +300
                amount =
                    (sauda_negotiated_price_ || 0) +
                    (loading_charge || 0) +
                    (insurance || 0) +
                    (commission || 0) +
                    (over_billing || 0) +
                    (other_charges || 0);
            } else {
                // ✅ Other lengths → no +300
                amount =
                    (sauda_negotiated_price_ || 0) +
                    (loading_charge || 0) +
                    (insurance || 0) +
                    (commission || 0) +
                    (over_billing || 0) +
                    (other_charges || 0);
            }
        }

        // Total for quantity
        const totalPrice = quantity * amount;

        $(`#final_price__${lastItemId}`).val(amount.toFixed(2)); // per MT price
        $(`#total_price${lastItemId}`).val(totalPrice.toFixed(2)); // total price

        updateFooterTotals();


        // --- Step 2: Add insurance_on_sale from input ---
        const insurance_on_sale = parseFloat($('#insurance_on_sale_input').val()) || 0;

        let netAmount = (parseFloat($('#total__basic_amount').val()) || 0) + insurance_on_sale;
        $('#round_total_amount__input').val(netAmount.toFixed(2));

        // Get GST percentage
        let gst_per = $('#gst_percentage').val(); // just read, don't set ''

        // Get total amount
        let total_amt = parseFloat($('#round_total_amount__input').val()) || 0;
        let gst_percent = parseFloat(gst_per) || 0;

        let gst_type_selected = $('#gst_type_select').val();
        let grand_total = total_amt;

        if (gst_type_selected === 'Central') {
            // Clear SGST & CGST
            $('[name="s_gst"]').val('');
            $('[name="c_gst"]').val('');

            // IGST calculation
            let igst_amt = (total_amt * gst_percent) / 100;
            $('[name="i_gst"]').val(igst_amt.toFixed(2));

            grand_total += igst_amt;

        } else {
            // Clear IGST
            $('[name="i_gst"]').val('');

            // SGST + CGST (split equally)
            let half_percent = gst_percent / 2;
            let sgst_amt = (total_amt * half_percent) / 100;
            let cgst_amt = (total_amt * half_percent) / 100;

            $('[name="s_gst"]').val(sgst_amt.toFixed(2));
            $('[name="c_gst"]').val(cgst_amt.toFixed(2));

            grand_total += sgst_amt + cgst_amt;
        }

        // Set grand total
        $('#grand_total_amount__input').val(grand_total.toFixed(2));

    }


    // function updateFooterTotals() {
    //     let totalQuantity = 0;
    //     let totalRate = 0;
    //     let totalBasicPrice = 0;
    //     let totalPrice__mt = 0;
    //     let totalPrice = 0;


    //     $('#productTable tr').each(function() {
    //         const rowId = $(this).data('row-id'); // Get dynamic row ID

    //         const quantity = parseFloat($(`#dis_quantity${rowId}`).val()) || 0;

    //         const total_price = parseFloat($(`#total_price${rowId}`).val()) || 0;


    //         totalQuantity += quantity;

    //         totalPrice += total_price;

    //     });


    //     $('#total__dis_quantity').val(totalQuantity.toFixed(3));

    //     $('#total__basic_amount').val(totalPrice.toFixed(2));

    // }


    function updateFooterTotals() {
        let totalQuantity = 0;
        let totalPrice = 0;

        // Sum all table rows
        $('#productTable tr').each(function() {
            const rowId = $(this).data('row-id');
            const quantity = parseFloat($(`#dis_quantity${rowId}`).val()) || 0;
            const total_price = parseFloat($(`#total_price${rowId}`).val()) || 0;

            totalQuantity += quantity;
            totalPrice += total_price;
        });

        // Update table footer totals
        $('#total__dis_quantity').val(totalQuantity.toFixed(3));
        $('#total__basic_amount').val(totalPrice.toFixed(2));

        // Add Insurance On Sale
        // const insurance_on_sale = parseFloat($('#insurance_on_sale_input').val()) || 0;
        // let netAmount = totalPrice + insurance_on_sale;

        // 3️⃣ Auto-calc Insurance on Sale = 30 * total dispatch qty
        // 3️⃣ Use the value entered by user (no override)
        let insurance_on_sale = parseFloat($('#insurance_on_sale_input').val()) || 0;



        // 4️⃣ Add Insurance to total price
        let netAmount = totalPrice + insurance_on_sale;
        // Update Net Amount field
        $('#round_total_amount__input').val(netAmount.toFixed(2));

        // GST calculation
        const gstPercent = parseFloat($('#gst_percentage').val()) || 0;
        const gstType = $('#gst_type_select').val();
        let grandTotal = netAmount;

        if (gstType === 'Central') {
            // IGST only
            $('[name="s_gst"], [name="c_gst"]').val('');
            let igst = (netAmount * gstPercent) / 100;
            $('[name="i_gst"]').val(igst.toFixed(2));
            grandTotal += igst;
        } else if (gstType === 'State') {
            // SGST + CGST
            $('[name="i_gst"]').val('');
            let half = gstPercent / 2;
            let sgst = (netAmount * half) / 100;
            let cgst = (netAmount * half) / 100;
            $('[name="s_gst"]').val(sgst.toFixed(2));
            $('[name="c_gst"]').val(cgst.toFixed(2));
            grandTotal += sgst + cgst;
        }

        // Update Grand Total
        $('#grand_total_amount__input').val(grandTotal.toFixed(2));
    }


    // Auto update insurance when dispatch quantity changes
    $(document).on('input', 'input[name^="dis_quantity"]', function() {
        let totalQuantity = 0;
        $('#productTable tr').each(function() {
            const rowId = $(this).data('row-id');
            const qty = parseFloat($(`#dis_quantity${rowId}`).val()) || 0;
            totalQuantity += qty;
        });

        // Auto calculate only here
        let insurance_on_sale = totalQuantity * 30;
        $('#insurance_on_sale_input').val(insurance_on_sale.toFixed(2));

        // Recalculate totals after auto-update
        updateFooterTotals();
    });
</script>

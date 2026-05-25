<!--  Sales Order Items List -->

<style>
    @media (max-width: 768px) {

        [id^="enq_item_id_"],
        [id^="size_id_"],
        [id^="remark_item_"],
        [id^="store_group__"] {
            width: 100px !important;
        }
    }
</style>
</style>
<div class="card mb-4">
    <div class="card-header fw-bold d-flex justify-content-between align-items-center">
        Sales Order Items List
        <button type="button" class="btn btn-success" onclick="add_Row_items(event)">Add
            Row</button>
    </div>
    <div>
        <p style="color: red" class="ps-3 m-0">
            Note <br>
            1. ₹300 will be added for <b>FSR</b> group length 18, 20 and 22.
        </p>
    </div>
    <div class="card-body table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Item </th>
                    <th>Size </th>
                    <th>Length(ft)</th>
                    <th>Quantity (MT)</th>
                    <th>Agreed Sales <br>Order Basic Price (MT)</th>
                    <th>Rate (MT)</th>
                    <th>Calculated <br> Price(MT)</th>
                    <th>Negotiated <br> Price(MT) </th>

                    <th>Loading Charge </th>
                    <th>Insurance </th>
                    <th>Commission </th>
                    <th>Overbilling </th>
                    <th>Other <br> Extra Charges </th>
                    <th>Amount (₹) </th>
                    <th>Total Amount</th>
                    <th>Payment Term</th>
                    <th>Remark</th>
                    <th class="sticky-action">Action</th>
                </tr>
            </thead>

            <tbody id="productTable">

            </tbody>
            <tfoot>
                <tr>
                    <td></td>
                    <td></td>
                    <td class="text-end"><b>Total</b></td>
                    <td><input type="number" name="total_quantity" value="{{ $sauda->total_quantity }}"
                            class="form-control" id="total__quantity" readonly>
                    </td>
                    <td></td>
                    <td></td>
                    <td></td>

                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>

                    <td></td>
                    <td></td>

                    <td><input type="number" name="grand_total_amount" value="{{ $sauda->grand_total_amount }}"
                            class="form-control" id="total__basic_amount" readonly></td>
                    <td></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        <script>
            var lastItemId = 1; // Initial Item ID


            function fetch_add_Row_items() {

                var table = document.getElementById("productTable");
                @foreach ($selected_items as $item)
                    var newRow = table.insertRow(table.rows.length);
                    newRow.setAttribute("data-row-id", lastItemId);

                    var cell1 = newRow.insertCell(0);
                    var cell2 = newRow.insertCell(1);
                    var cell3 = newRow.insertCell(2);
                    var cell4 = newRow.insertCell(3);
                    var cell5 = newRow.insertCell(4);
                    var cell6 = newRow.insertCell(5);
                    var cell7 = newRow.insertCell(6);
                    var cell8 = newRow.insertCell(7);
                    var cell9 = newRow.insertCell(8);
                    var cell10 = newRow.insertCell(9);
                    var cell11 = newRow.insertCell(10);
                    var cell12 = newRow.insertCell(11);
                    var cell13 = newRow.insertCell(12);
                    var cell14 = newRow.insertCell(13);
                    var cell15 = newRow.insertCell(14);
                    var cell16 = newRow.insertCell(15);
                    var cell17 = newRow.insertCell(16);
                    var cell18 = newRow.insertCell(17);
                    var cell19 = newRow.insertCell(18);
                    var cell20 = newRow.insertCell(19);



                    cell1.innerHTML = `
                                    <select name="item_id[]" class="enq_item-select form-select" id="enq_item_id_${lastItemId}"
                                          onchange="get_size_data(this.value, ${lastItemId}) ">
                                        <option value="" disabled>Select Item Name</option> <!-- Default unselected option -->
                                         @foreach ($itemNames as $itemdata)
                                            <option value="{{ $itemdata->id }}" {{ $item->item_id == $itemdata->id ? 'selected' : '' }}>
                                                {{ $itemdata->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                     <input type="hidden" name="group[]" value="{{ $item->group }}" class="form-control" id="store_group__${lastItemId}">
                                            `;
                    $('.enq_item-select').select2();


                    cell2.innerHTML = `
                        <select name="size_id[]" class="size_id_-select form-select" id="size_id_${lastItemId}" 
                                  onchange="get__size_details(this.value, ${lastItemId});check_same_data(${lastItemId})" 
                                >
                            
                            <option value="" disabled {{ $item->size_id === null ? 'selected' : '' }}>Select Size</option>
                            @foreach ($item->available_sizes as $size)
                                <option value="{{ $size->id }}" {{ $item->size_id === $size->id ? 'selected' : '' }}>
                                    {{ $size->size }}
                                </option>
                            @endforeach
                        </select>`;
                    $('.size_id_-select').select2();


                    cell3.innerHTML =
                        `
                        <input type="text" name="length[]" value="{{ $item->length }}" class="form-control" id="length__${lastItemId}" style="width: 150px!important"
                            placeholder="0.00" onchange="check_same_data(${lastItemId});basic__Price_calculat_(${lastItemId});calculat_price(${lastItemId});  check_item_id_item_size(${lastItemId})" >`;

                    cell4.innerHTML =
                        `
                                    <input type="text" name="quantity[]" class="form-control" id="quantity_${lastItemId}" style="width: 150px!important"
                                        placeholder="0.000"  value="{{ $item->quantity }}"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{3}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); check_item_id_item_size(${lastItemId}); calculat_price(${lastItemId}) ; check_group_qty(${lastItemId})" >`;

                    cell5.innerHTML =
                        `
                                     <input type="text" name="basic_price[]" class="form-control" id="basic_price${lastItemId}" style="width: 150px!important"
                                         placeholder="0.00"  value="{{ $item->basic_price }}"
                                         oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1');set_price_rate(${lastItemId});calculat_price(${lastItemId}) " >`;

                    cell6.innerHTML =
                        `
                                  <input type="text" name="rate[]" class="form-control" id="rate_${lastItemId}" style="width: 150px!important"
                                        placeholder="0.00"  value="{{ $item->rate }}"
                                         oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1');basic__Price_calculat_(${lastItemId});set_price_rate(${lastItemId}); calculat_price(${lastItemId})">`;

                    cell7.innerHTML = `
                                    <input type="text" name="price_mt[]"value="{{ $item->price_mt }}" style="width: 150px!important" class="form-control" id="price__mt${lastItemId}"
                                        placeholder="0.00" readonly>`;

                    cell8.innerHTML =
                        `
                                    <input type="text" name="negotiated_price[]" style="width: 150px!important" class="form-control" id="negotiated_price${lastItemId}"
                                        placeholder="0.00" value="{{ $item->negotiated_price }}" 
                                         oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1');set_total_price_innegotialte_price(${lastItemId})">`;


                    cell9.innerHTML =
                        `
                    <input type="text" name="loading_charge[]" class="form-control" id="loading_charge_${lastItemId}"
                    style="width: 150px!important" placeholder="0.00" value="{{ $item->loading_charge }}"
                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                    cell10.innerHTML = `
                    <input type="text" name="insurance[]" class="form-control" id="insurance_${lastItemId}"
                        style="width: 150px!important" placeholder="0.00" value="{{ $item->insurance }}"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                    cell11.innerHTML = `
                    <input type="text" name="commission[]" class="form-control" id="commission_${lastItemId}"
                        style="width: 150px!important" placeholder="0.00" value="{{ $item->commission }}"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                    cell12.innerHTML = `
                    <input type="text" name="over_billing[]" class="form-control" id="over_billing_${lastItemId}"
                        style="width: 150px!important" placeholder="0.00" value="{{ $item->over_billing }}"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;


                    cell13.innerHTML = `
                    <input type="text" name="other_charges[]" class="form-control" id="other_charges__${lastItemId}"
                        style="width: 150px!important" placeholder="0.00" value="{{ $item->other_charges }}"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                    cell14.innerHTML = `
                        <input type="text" name="final_price[]" value="{{ $item->final_price }}" style="width: 150px!important" class="form-control"
                        id="final_price__${lastItemId}" placeholder="0.00" readonly>
                    `;

                    cell15.innerHTML = `
                                    <input type="text" name="total_price[]"value="{{ $item->total_price }}" style="width: 150px!important" class="form-control" id="total_price${lastItemId}"
                                        placeholder="0.00" readonly>`;

                    cell16.innerHTML = `
                            <div>
                                <input type="text" name="sauda_item_payment_type[]" style="width: 150px!important"  id="sauda__payment_type${lastItemId}" class="form-control mt-1" placeholder="Other Payment" readonly>

                                <div id="sauda_item_other__type_input_${lastItemId}" class="{{ $item->sauda_item_payment_type == 'Other' ? '' : 'd-none' }}" >
                                    <input type="text" name="sauda_item_other_payment_type[]" class="form-control mt-1"  readonly placeholder="Other Payment" id="other__type_input_${lastItemId}"
                                        value="{{ $item->sauda_item_other_payment_type }}">
                                </div>
                            </div>
                        `;


                    cell17.innerHTML = `
                                    <input type="text" name="remark_item[]"value="{{ $item->remark_item }}" style="width: 250px!important" class="form-control" id="remark_item_${lastItemId}"
                                        placeholder="Item Remark">`;

                    cell18.innerHTML =
                        `
                                        <button  onclick="add_Row_items(event)" class="btn btn-success"><i class="fas fa-plus-circle"></i></button>`;
                    cell19.innerHTML = (lastItemId === 1) ?
                        `<button class="btn btn-secondary" onclick="resetRow_in_same_data(event, ${lastItemId})">
                        <i class="fa-solid fa-rotate-right"></i>
                        </button>` :
                        `<button class="btn btn-danger" onclick="deleteRow_items(this, ${lastItemId})">
                            <i class="fas fa-minus-circle"></i>
                        </button>`;
                    // Select2 focus fix
                    $('.enq_item-select').on('select2:open', function() {
                        document.querySelector('.select2-search__field').focus();
                    });
                    $('.size_id_-select').on('select2:open', function() {
                        document.querySelector('.select2-search__field').focus();
                    });

                    lastItemId++;
                @endforeach

            }

            function initializeTable_fetch_add_Row_items() {
                fetch_add_Row_items();
                // calculat_price(lastItemId);
            }

            // Add event listener for DOMContentLoaded
            document.addEventListener('DOMContentLoaded', initializeTable_fetch_add_Row_items);

            @if ($selected_items->isEmpty())

                function initializeTable_items() {
                    add_Row_items(event);
                }
                document.addEventListener('DOMContentLoaded', initializeTable_items);
            @endif

            function add_Row_items(event) {
                event.preventDefault();
                var table = document.getElementById("productTable");
                var newRow = table.insertRow(table.rows.length);
                newRow.setAttribute("data-row-id", lastItemId);


                var cell1 = newRow.insertCell(0);
                var cell2 = newRow.insertCell(1);
                var cell3 = newRow.insertCell(2);
                var cell4 = newRow.insertCell(3);
                var cell5 = newRow.insertCell(4);
                var cell6 = newRow.insertCell(5);
                var cell7 = newRow.insertCell(6);
                var cell8 = newRow.insertCell(7);
                var cell9 = newRow.insertCell(8);
                var cell10 = newRow.insertCell(9);
                var cell11 = newRow.insertCell(10);
                var cell12 = newRow.insertCell(11);
                var cell13 = newRow.insertCell(12);
                var cell14 = newRow.insertCell(13);
                var cell15 = newRow.insertCell(14);
                var cell16 = newRow.insertCell(15);
                var cell17 = newRow.insertCell(16);
                var cell18 = newRow.insertCell(17);
                var cell19 = newRow.insertCell(18);

                cell1.innerHTML = `
                                        <select name="item_id[]" class="enq_item-select form-select" id="enq_item_id_${lastItemId}"
                                             onchange="get_size_data(this.value, ${lastItemId}) " >
                                            <option value="" selected disabled>Select Item</option>
                                            @foreach ($itemNames as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>

                                          <input type="hidden" name="group[]" class="form-control" id="store_group__${lastItemId}" >
                                        `;
                $('.enq_item-select').select2();

                cell2.innerHTML = `
                                        <select name="size_id[]" class="size_id_-select form-select" id="size_id_${lastItemId}"
                                         onchange="get__size_details(this.value, ${lastItemId});" >
                                        <option value="" selected disabled>Select Size</option>
                                    </select>
                                        `;

                $('.size_id_-select').select2();


                cell3.innerHTML =
                    `
                        <input type="text" name="length[]" class="form-control" id="length__${lastItemId}" style="width: 150px!important"
                            placeholder="0.00" onchange="check_same_data(${lastItemId});basic__Price_calculat_(${lastItemId});calculat_price(${lastItemId}); check_item_id_item_size(${lastItemId})" >`;

                cell4.innerHTML =
                    `
                                    <input type="text" name="quantity[]" class="form-control" id="quantity_${lastItemId}" style="width: 150px!important"
                                        placeholder="0.000" 
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{3}).*$/, '$1').replace(/^0+([^\\.])/, '$1');
                                        check_item_id_item_size(${lastItemId}); calculat_price(${lastItemId}); check_group_qty(${lastItemId})" >`;
                cell5.innerHTML =
                    `
                                    <input type="text" name="basic_price[]" class="form-control" id="basic_price${lastItemId}" style="width: 150px!important"
                                        placeholder="0.00" 
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1');set_price_rate(${lastItemId});calculat_price(${lastItemId}) ">`;
                cell6.innerHTML =
                    `
                                  <input type="text" name="rate[]" class="form-control" id="rate_${lastItemId}" style="width: 150px!important"
                                        placeholder="0.00" 
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1');set_price_rate(${lastItemId});basic__Price_calculat_(${lastItemId}); calculat_price(${lastItemId})">`;

                cell7.innerHTML = `
                                    <input type="text" name="price_mt[]" style="width: 150px!important" class="form-control" id="price__mt${lastItemId}"
                                        placeholder="0.00" readonly>`;

                cell8.innerHTML = `
                  <input type="text" name="negotiated_price[]" style="width: 150px!important" class="form-control" id="negotiated_price${lastItemId}"
                                        placeholder="0.00"
                                         oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1');set_total_price_innegotialte_price(${lastItemId})">
                    `;


                cell9.innerHTML =
                    `
                    <input type="text" name="loading_charge[]" class="form-control" id="loading_charge_${lastItemId}"
                    style="width: 150px!important" placeholder="0.00"
                    oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                cell10.innerHTML = `
                    <input type="text" name="insurance[]" class="form-control" id="insurance_${lastItemId}"
                        style="width: 150px!important" placeholder="0.00"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                cell11.innerHTML = `
                    <input type="text" name="commission[]" class="form-control" id="commission_${lastItemId}"
                        style="width: 150px!important" placeholder="0.00"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                cell12.innerHTML = `
                    <input type="text" name="over_billing[]" class="form-control" id="over_billing_${lastItemId}"
                        style="width: 150px!important" placeholder="0.00"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;


                cell13.innerHTML = `
                    <input type="text" name="other_charges[]" class="form-control" id="other_charges__${lastItemId}"
                        style="width: 150px!important" placeholder="0.00"
                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); calculat_price(${lastItemId})">
                    `;

                cell14.innerHTML = `
                    <input type="text" name="final_price[]" value="{{ $item->final_price }}" style="width: 150px!important" class="form-control"
                        id="final_price__${lastItemId}" placeholder="0.00" readonly>
                    `;

                cell15.innerHTML = `
                                    <input type="text" name="total_price[]" style="width: 150px!important" class="form-control" id="total_price${lastItemId}"
                                        placeholder="0.00" readonly>`;

                cell16.innerHTML = `
                    <div>
                        <input type="text" name="sauda_item_payment_type[]" style="width: 150px!important"  id="sauda__payment_type${lastItemId}" class="form-control mt-1" placeholder="Other Payment" readonly>

                        <div id="sauda_item_other__type_input_${lastItemId}" class="d-none">
                            <input type="text" name="sauda_item_other_payment_type[]" id="other__type_input_${lastItemId}" class="form-control mt-1" placeholder="Other Payment" readonly>
                        </div>
                    </div>
                `;

                cell17.innerHTML = `
                                    <input type="text" name="remark_item[]" style="width: 250px!important" class="form-control" id="remark_item_${lastItemId}"
                                        placeholder="Item Remark">`;

                cell18.innerHTML =
                    `
                                        <button  onclick="add_Row_items(event)" class="btn btn-success"><i class="fas fa-plus-circle"></i></button>`;
                cell19.innerHTML = (lastItemId === 1) ?
                    `<button class="btn btn-secondary" onclick="resetRow_in_same_data(event, ${lastItemId})">
                        <i class="fa-solid fa-rotate-right"></i>
                        </button>` :
                    `<button class="btn btn-danger" onclick="deleteRow_items(this, ${lastItemId})">
                            <i class="fas fa-minus-circle"></i>
                        </button>`;

                // Select2 focus fix
                $('.enq_item-select').on('select2:open', function() {
                    document.querySelector('.select2-search__field').focus();
                });
                $('.size_id_-select').on('select2:open', function() {
                    document.querySelector('.select2-search__field').focus();
                });

                lastItemId++;
            }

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
    // ✅ Function to validate Item & Size before entering Quantity/Length
    function check_item_id_item_size(id) {
        let item_id = $(`#enq_item_id_${id}`).val();
        let size_id = $(`#size_id_${id}`).val();
        let qty = $(`#quantity_${id}`).val();
        let length = $(`#length__${id}`).val();

        // 🔎 Check when Quantity is entered
        if (qty) {
            // If Item is missing, show warning and clear Quantity
            if (!item_id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Field',
                    text: 'Please select Item before entering Quantity.'
                });
                $(`#quantity_${id}`).val('');
                return false;
            }

            // 👉 Uncomment this block if Size is also required for Quantity
            /*
            if (!size_id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Field',
                    text: 'Please select Size before entering Quantity.'
                });
                $(`#quantity_${id}`).val('');
                return false;
            }
            */
        }

        // 🔎 Check when Length is entered
        if (length) {
            // If Item is missing, show warning and clear Length
            if (!item_id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Field',
                    text: 'Please select Item before entering Length.'
                });
                $(`#length__${id}`).val('');
                return false;
            }

            // 👉 Uncomment this block if Size is also required for Length
            /*
            if (!size_id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Missing Field',
                    text: 'Please select Size before entering Length.'
                });
                $(`#length__${id}`).val('');
                return false;
            }
            */
        }
    }



    // Function change Payment Term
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


    let groupQtyExceededAlreadyShown = false;


    // Function to check if total quantity for a group is exceeded
    function check_group_qty(lastItemId) {

        // if (groupQtyExceededAlreadyShown) {
        //     return; // 🔁 Skip further alerts if already shown once
        // }

        // Step 2: Get total quantity from all matching group__ rows (Item section)
        let item_totalGroupQty = 0;

        $('[id^="store_group__"]').each(function() {
            const thisId = $(this).attr('id');
            const rowId = thisId.replace('store_group__', '');
            const groupVal = $(this).val();

            const item_qtyVal = parseFloat($(`#quantity_${rowId}`).val()) || 0;

            item_totalGroupQty += item_qtyVal;
        });

        // Step 3: Get threshold value
        let threshold_val = parseFloat($('#company__threshold').val()) || 0;
        let sauda__quantity_val = parseFloat($('#sauda__quantity').val()) || 0;



        // Calculate extra as percentage
        const extraQty = (sauda__quantity_val * threshold_val) / 100;

        let total__qty = sauda__quantity_val;

        // Step 4: Check if exceeded


        if (item_totalGroupQty > total__qty) {
            groupQtyExceededAlreadyShown = true; // ✅ Prevent next time
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: `Quantity exceeded. Allowed limit Quantity  : ${total__qty}`,
            }).then(() => {
                //  qty_resetRow_in_data(lastItemId);
                updateFooterTotals();
                calculat_price(lastItemId);
            });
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
    function check_same_data(lastItemId) {
        const currentItemId = document.getElementById(`enq_item_id_${lastItemId}`);
        const currentSize = document.getElementById(`size_id_${lastItemId}`);
        const currentLength = document.getElementById(`length__${lastItemId}`);

        const value_currentItemId = currentItemId?.value;
        const value_currentSize = currentSize?.value;
        const value_currentLength = currentLength?.value?.replace(/\s+/g, '').toLowerCase();


        if (!value_currentItemId || !value_currentSize || !value_currentLength) return;

        let isDuplicate = false;

        // Check all rows except the current one
        $('[id^="enq_item_id_"]').each(function() {
            const thisId = $(this).attr('id'); // enq_item_id_1, enq_item_id_2, etc.
            const rowId = thisId.replace('enq_item_id_', '');

            if (parseInt(rowId) === parseInt(lastItemId)) return; // skip current row

            const itemVal = $(`#enq_item_id_${rowId}`).val();
            const sizeVal = $(`#size_id_${rowId}`).val();
            const lengthVal = $(`#length__${rowId}`).val()?.replace(/\s+/g, '').toLowerCase();

            if (
                itemVal && sizeVal &&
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
        const $item = $(`#enq_item_id_${lastItemId}`);
        const $size = $(`#size_id_${lastItemId}`);

        // Reset Select2 only if value is not already empty
        if ($item.val()) {
            $item.val(null).trigger('change.select2');
        }
        if ($size.val()) {
            $size.val(null).trigger('change.select2');
        }

        $(`#store_group__${lastItemId}`).val('').trigger('change');
        $(`#quantity_${lastItemId}`).val('');
        $(`#length__${lastItemId}`).val('');
        $(`#basic_price${lastItemId}`).val('');
        $(`#rate_${lastItemId}`).val('');
        $(`#negotiated_price${lastItemId}`).val('');
        $(`#loading_charge_${lastItemId}`).val('');
        $(`#insurance_${lastItemId}`).val('');
        $(`#commission_${lastItemId}`).val('');
        $(`#over_billing_${lastItemId}`).val('');
        $(`#other_charges__${lastItemId}`).val('');
        $(`#total_price${lastItemId}`).val('');
        $(`#price__mt${lastItemId}`).val('');
        $(`#remark_item_${lastItemId}`).val('');


        updateFooterTotals(); // update totals

    }

    function get_size_data(id, lastItemId) {
        $.ajax({
            url: "{{ url('check-size-data') }}",
            method: "POST",
            data: {
                item_id: id,
                "_token": "{{ csrf_token() }}",
            },
            success: function(res) {
                //  console.log(res);

                let payment_type = $('#sauda__payment_type').val();
                let other_payment_type = $('#other__payment_type').val();



                //  $(`#basic_price${lastItemId}`).val(res.item_data.price);
                $(`#store_group__${lastItemId}`).val(res.item_data.item_group);
                $(`#size_id_${lastItemId}`).empty();

                let currentGroup = res.item_data.item_group;
                let matchedPrice = null;

                let matched = false;

                // Loop through all group inputs
                $('[id^="item_group__input"]').each(function() {
                    const thisId = $(this).attr('id');
                    const rowId = thisId.replace('item_group__input', '');
                    const groupVal = $(this).val();

                    // Skip if groupVal is empty
                    if (!groupVal) return;

                    // Check for match
                    if (groupVal === currentGroup) {
                        matched = true;
                        // Set matched price
                        const matchedPrice = $(`#agreed__basic_price${rowId}`).val();
                        const matched__Price = $(`#sauda__basic_price${rowId}`).val();

                        if (matchedPrice) {
                            $(`#basic_price${lastItemId}`).val(matchedPrice);
                        } else {
                            $(`#basic_price${lastItemId}`).val(matched__Price);
                        }
                        return false; // stop loop early
                    }
                }); // Add the default "Select Item" option

                // After loop completes

                if (!matched) {
                    $(`#basic_price${lastItemId}`).val(res.item_data.price);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops!',
                        text: `Item group not selected: "${currentGroup}"`,
                        showCancelButton: true,
                        confirmButtonText: 'Continue',
                        cancelButtonText: 'Cancel',
                        reverseButtons: true
                    }).then((result) => {
                        if (!result.isConfirmed) {
                            // If Cancel clicked
                            resetRow_in_same_data(event, lastItemId);
                            updateFooterTotals(); // update totals
                            $(`#basic_price${lastItemId}`).val('');
                            $(`#basic_price${lastItemId}`).val('');
                        }
                    });
                }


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


                if (payment_type) {
                    $(`#sauda__payment_type${lastItemId}`).val(payment_type).trigger('change');
                    $(`#other__type_input_${lastItemId}`).val(other_payment_type);
                    sauda_item_change__payment_type(payment_type, lastItemId);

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
        $.ajax({
            url: "{{ url('check-size-details-data') }}",
            method: "POST",
            data: {
                item_id: id,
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
                set_price_rate(lastItemId);
                basic__Price_calculat_(lastItemId);

            },
            error: function(err) {
                console.error("Error fetching item data:", err);
            }
        });
    }


    function resetRow__in_Selecting_time(lastItemId) {
        // Reset specific input fields in the row
        $(`#quantity_${lastItemId}`).val('');
        $(`#rate_${lastItemId}`).val('');
        $(`#length__${lastItemId}`).val('');
        $(`#negotiated_price${lastItemId}`).val('');
        $(`#total_price${lastItemId}`).val('');
        $(`#price__mt${lastItemId}`).val('');
        $(`#remark_item_${lastItemId}`).val('');
        $(`#loading_charge_${lastItemId}`).val('');
        $(`#insurance_${lastItemId}`).val('');
        $(`#commission_${lastItemId}`).val('');
        $(`#over_billing_${lastItemId}`).val('');
        $(`#other_charges__${lastItemId}`).val('');
    }

    // ✅ Function to calculate price


    function set_price_rate(lastItemId) {
        const rate = parseFloat($(`#rate_${lastItemId}`).val()) || 0;
        const basic_price = parseFloat($(`#basic_price${lastItemId}`).val()) || 0;
        const length__ = parseFloat($(`#length__${lastItemId}`).val()) || 0;

        let g_value = $(`#store_group__${lastItemId}`).val();
        let calculatted_per_mt_price = 0;

        if (g_value === 'FSR') {
            // ✅ Allowed lengths (where +300 should be added)
            const allowedLengths = [18, 20, 22];

            // ✅ Convert to usable form
            if (length__ !== undefined && length__ !== null && length__ !== '') {
                const lengthVal = String(length__).trim().toUpperCase();

                // Convert to number if numeric
                const numericLength = Number(lengthVal);

                // ✅ Case 1: Numeric & matches allowed list → add +300
                if (!isNaN(numericLength) && allowedLengths.includes(numericLength)) {
                    calculatted_per_mt_price = (basic_price || 0) + (rate || 0) +
                        300;
                }
                // ✅ Case 2: R / SL / L → calculate normally (no +300)
                else if (['R', 'SL', 'L'].includes(lengthVal)) {
                    calculatted_per_mt_price = (basic_price || 0) + (rate || 0);
                }
                // ✅ Case 3: Other values (safety fallback)
                else {
                    calculatted_per_mt_price = (basic_price || 0) + (rate || 0);
                }
            }

        } else {
            // ✅ Normal case (no +300)
            calculatted_per_mt_price = (basic_price || 0) + (rate || 0);
        }
        // ✅ Set values in inputs
        $(`#price__mt${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Calculated Price (MT)
        $(`#negotiated_price${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Negotiated Price (MT)
        $(`#final_price__${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // per MT price


        updateFooterTotals(); // ✅ Refresh footer
    }

    function basic__Price_calculat_(lastItemId) {
        const quantity = parseFloat($(`#quantity_${lastItemId}`).val()) || 0;
        const rate = parseFloat($(`#rate_${lastItemId}`).val()) || 0;
        const basic_price = parseFloat($(`#basic_price${lastItemId}`).val()) || 0;
        const loading_charge = parseFloat($(`#loading_charge_${lastItemId}`).val()) || 0;
        const insurance = parseFloat($(`#insurance_${lastItemId}`).val()) || 0;
        const commission = parseFloat($(`#commission_${lastItemId}`).val()) || 0;
        const over_billing = parseFloat($(`#over_billing_${lastItemId}`).val()) || 0;
        const other_charges = parseFloat($(`#other_charges__${lastItemId}`).val()) || 0;
        const length__ = parseFloat($(`#length__${lastItemId}`).val()) || 0;

        let g_value = $(`#store_group__${lastItemId}`).val();
        let per_mt_price = 0;
        let calculatted_per_mt_price = 0;

        if (g_value === 'FSR') {


            // ✅ Allowed lengths (where +300 should be added)
            const allowedLengths = [18, 20, 22];

            // ✅ Convert to usable form
            if (length__ !== undefined && length__ !== null && length__ !== '') {
                const lengthVal = String(length__).trim().toUpperCase();

                // Convert to number if numeric
                const numericLength = Number(lengthVal);

                // ✅ Case 1: Numeric & matches allowed list → add +300
                if (!isNaN(numericLength) && allowedLengths.includes(numericLength)) {
                    per_mt_price =
                        (basic_price || 0) +
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0) +
                        300;
                    calculatted_per_mt_price = (basic_price || 0) + (rate || 0) +
                        300;
                }
                // ✅ Case 2: R / SL / L → calculate normally (no +300)
                else if (['R', 'SL', 'L'].includes(lengthVal)) {
                    per_mt_price =
                        (basic_price || 0) +
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);
                    calculatted_per_mt_price = (basic_price || 0) + (rate || 0);
                }
                // ✅ Case 3: Other values (safety fallback)
                else {
                    per_mt_price =
                        (basic_price || 0) +
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);
                    calculatted_per_mt_price = (basic_price || 0) + (rate || 0);
                }
            }

        } else {
            // ✅ Normal case (no +300)
            per_mt_price = loading_charge + insurance + commission + over_billing + other_charges + rate;
            calculatted_per_mt_price = (basic_price || 0) + (rate || 0);


        }
        // ✅ Set values in inputs
        $(`#price__mt${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Calculated Price (MT)
        $(`#negotiated_price${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Negotiated Price (MT)
        // $(`#final_price__${lastItemId}`).val(per_mt_price.toFixed(2)); // per MT price

        updateFooterTotals(); // ✅ Refresh footer
    }

    function calculat_price(lastItemId) {
        const quantity = parseFloat($(`#quantity_${lastItemId}`).val()) || 0;
        const rate = parseFloat($(`#negotiated_price${lastItemId}`).val()) || 0;
        const basic_price = parseFloat($(`#basic_price${lastItemId}`).val()) || 0;
        const loading_charge = parseFloat($(`#loading_charge_${lastItemId}`).val()) || 0;
        const insurance = parseFloat($(`#insurance_${lastItemId}`).val()) || 0;
        const commission = parseFloat($(`#commission_${lastItemId}`).val()) || 0;
        const over_billing = parseFloat($(`#over_billing_${lastItemId}`).val()) || 0;
        const other_charges = parseFloat($(`#other_charges__${lastItemId}`).val()) || 0;
        const length__ = parseFloat($(`#length__${lastItemId}`).val()) || 0;

        let g_value = $(`#store_group__${lastItemId}`).val();
        let per_mt_price = 0;
        let calculatted_per_mt_price = 0;
        let total_amount = 0;

        if (g_value === 'FSR') {


            // ✅ Allowed lengths (where +300 should be added)
            const allowedLengths = [18, 20, 22];

            // ✅ Convert to usable form
            if (length__ !== undefined && length__ !== null && length__ !== '') {
                const lengthVal = String(length__).trim().toUpperCase();

                // Convert to number if numeric
                const numericLength = Number(lengthVal);

                // ✅ Case 1: Numeric & matches allowed list → add +300
                if (!isNaN(numericLength) && allowedLengths.includes(numericLength)) {
                    per_mt_price =
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);

                }
                // ✅ Case 2: R / SL / L → calculate normally (no +300)
                else if (['R', 'SL', 'L'].includes(lengthVal)) {
                    per_mt_price =
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);
                }
                // ✅ Case 3: Other values (safety fallback)
                else {
                    per_mt_price =
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);
                }
            }



            if (quantity > 0) {
                // ✅ Total = (per MT price * qty)
                total_amount = per_mt_price * quantity;
            }
        } else {
            // ✅ Normal case (no +300)
            per_mt_price = loading_charge + insurance + commission + over_billing + other_charges + rate;
            if (quantity > 0) {
                total_amount = per_mt_price * quantity;
            }

        }
        // ✅ Set values in inputs
        //  $(`#price__mt${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Calculated Price (MT)
        //  $(`#negotiated_price${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Negotiated Price (MT)
        $(`#final_price__${lastItemId}`).val(per_mt_price.toFixed(2)); // per MT price
        $(`#total_price${lastItemId}`).val(total_amount.toFixed(2)); // Total Amount

        updateFooterTotals(); // ✅ Refresh footer
    }

    function set_total_price_innegotialte_price(lastItemId) {

        const quantity = parseFloat($(`#quantity_${lastItemId}`).val()) || 0;
        const rate = parseFloat($(`#negotiated_price${lastItemId}`).val()) || 0;
        const basic_price = parseFloat($(`#basic_price${lastItemId}`).val()) || 0;
        const loading_charge = parseFloat($(`#loading_charge_${lastItemId}`).val()) || 0;
        const insurance = parseFloat($(`#insurance_${lastItemId}`).val()) || 0;
        const commission = parseFloat($(`#commission_${lastItemId}`).val()) || 0;
        const over_billing = parseFloat($(`#over_billing_${lastItemId}`).val()) || 0;
        const other_charges = parseFloat($(`#other_charges__${lastItemId}`).val()) || 0;
        const length__ = parseFloat($(`#length__${lastItemId}`).val()) || 0;

        let g_value = $(`#store_group__${lastItemId}`).val();
        let per_mt_price = 0;
        let calculatted_per_mt_price = 0;
        let total_amount = 0;

        if (g_value === 'FSR') {


            // ✅ Allowed lengths (where +300 should be added)
            const allowedLengths = [18, 20, 22];

            // ✅ Convert to usable form
            if (length__ !== undefined && length__ !== null && length__ !== '') {
                const lengthVal = String(length__).trim().toUpperCase();

                // Convert to number if numeric
                const numericLength = Number(lengthVal);

                // ✅ Case 1: Numeric & matches allowed list → add +300
                if (!isNaN(numericLength) && allowedLengths.includes(numericLength)) {
                    per_mt_price =
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);

                }
                // ✅ Case 2: R / SL / L → calculate normally (no +300)
                else if (['R', 'SL', 'L'].includes(lengthVal)) {
                    per_mt_price =
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);
                }
                // ✅ Case 3: Other values (safety fallback)
                else {
                    per_mt_price =
                        (loading_charge || 0) +
                        (insurance || 0) +
                        (commission || 0) +
                        (over_billing || 0) +
                        (other_charges || 0) +
                        (rate || 0);
                }
            }

            if (quantity > 0) {
                // ✅ Total = (per MT price * qty)
                total_amount = per_mt_price * quantity;
            }
        } else {
            // ✅ Normal case (no +300)
            per_mt_price = loading_charge + insurance + commission + over_billing + other_charges + rate;
            if (quantity > 0) {
                total_amount = per_mt_price * quantity;
            }

        }
        // ✅ Set values in inputs
        //  $(`#price__mt${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Calculated Price (MT)
        //  $(`#negotiated_price${lastItemId}`).val(calculatted_per_mt_price.toFixed(2)); // Negotiated Price (MT)
        $(`#final_price__${lastItemId}`).val(per_mt_price.toFixed(2)); // per MT price
        $(`#total_price${lastItemId}`).val(total_amount.toFixed(2)); // Total Amount

        updateFooterTotals(); // ✅ Refresh footer
    }



    // ✅ Function to calculate price and total


    function updateFooterTotals() {
        let totalQuantity = 0;
        let totalRate = 0;
        let totalBasicPrice = 0;
        let totalPrice__mt = 0;
        let totalPrice = 0;


        $('#productTable tr').each(function() {
            const rowId = $(this).data('row-id'); // Get dynamic row ID

            const quantity = parseFloat($(`#quantity_${rowId}`).val()) || 0;
            const rate = parseFloat($(`#rate_${rowId}`).val()) || 0;
            const basic_price = parseFloat($(`#basic_price${rowId}`).val()) || 0;
            const priceMt = parseFloat($(`#price__mt${rowId}`).val()) || 0;
            const total_price = parseFloat($(`#total_price${rowId}`).val()) || 0;


            totalQuantity += quantity;
            totalRate += rate;
            totalBasicPrice += basic_price;
            totalPrice__mt += priceMt;
            totalPrice += total_price;

        });


        $('#total__quantity').val(totalQuantity.toFixed(3));
        $('#total__basic_price').val(totalBasicPrice.toFixed(2));
        $('#total__rate').val(totalRate.toFixed(2));
        $('#total__price_mt').val(totalPrice__mt.toFixed(2));
        $('#total__basic_amount').val(totalPrice.toFixed(2));

    }
</script>

<style>
    #productTable td:first-child select,
    #productTable td:first-child input {
        width: 250px !important;
    }

    #productTable td:nth-child(2) select,
    #productTable td:nth-child(2) input {
        width: 250px !important;
    }

    /* Mobile (max 768px) */
    @media (max-width: 768px) {

        #productTable td:first-child select,
        #productTable td:first-child input {
            width: 110px !important;
        }

        #productTable td:nth-child(2) select,
        #productTable td:nth-child(2) input {
            width: 110px !important;
        }

    }
</style>

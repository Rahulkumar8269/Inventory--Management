<script>
    // Function to check if total quantity for a group is exceeded
    function check_group_qty(lastItemId) {
        let selectedGroup = $(`#group__${lastItemId}`).val();
        if (!selectedGroup) return;

        // Step 1: Get quantity from item_group__input (Group section)
        let group_Qty = 0;
        $('[id^="item_group__input"]').each(function() {
            const thisId = $(this).attr('id');
            const rowId = thisId.replace('item_group__input', '');
            const groupVal = $(this).val();

            if (groupVal === selectedGroup) {
                group_Qty = parseFloat($(`#sauda__quantity_${rowId}`).val()) || 0;
            }
        });

        // Step 2: Get total quantity from all matching group__ rows (Item section)
        let item_totalGroupQty = 0;
        $('[id^="group__"]').each(function() {
            const thisId = $(this).attr('id');
            const rowId = thisId.replace('group__', '');
            const groupVal = $(this).val();

            if (groupVal === selectedGroup) {
                const item_qtyVal = parseFloat($(`#quantity_${rowId}`).val()) || 0;
                item_totalGroupQty += item_qtyVal;
            }
        });

        // Step 3: Get threshold value
        let threshold_val = parseFloat($('#company__threshold').val()) || 0;

        // Calculate extra as percentage
        const extraQty = (group_Qty * threshold_val) / 100;



        const maxQtyAllowed = group_Qty + extraQty;

        // Step 4: Check if exceeded
        if (item_totalGroupQty > group_Qty) {
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: `Group "${selectedGroup}" quantity exceeded. Allowed limit: ${group_Qty}`,
            }).then(() => {
                qty_resetRow_in_data(lastItemId);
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

        const value_currentItemId = currentItemId?.value;
        const value_currentSize = currentSize?.value;

        if (!value_currentItemId || !value_currentSize) return;

        let isDuplicate = false;

        // Check all rows except the current one
        $('[id^="enq_item_id_"]').each(function() {
            const thisId = $(this).attr('id'); // enq_item_id_1, enq_item_id_2, etc.
            const rowId = thisId.replace('enq_item_id_', '');

            if (parseInt(rowId) === parseInt(lastItemId)) return; // skip current row

            const itemVal = $(`#enq_item_id_${rowId}`).val();
            const sizeVal = $(`#size_id_${rowId}`).val();

            if (itemVal && sizeVal && itemVal === value_currentItemId && sizeVal === value_currentSize) {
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
                resetRow_in_same_data(lastItemId);
            });
        }
    }


    function resetRow_in_same_data(lastItemId) {
        // Reset specific input fields in the row
        //  $(`#enq_item_id_${lastItemId}`).val('').trigger('change');
        //  $(`#size_id_${lastItemId}`).val('').trigger('change');
        const $item = $(`#enq_item_id_${lastItemId}`);

        // Reset Select2 only if value is not already empty
        if ($item.val()) {
            $item.val(null).trigger('change.select2');
        }

        $(`#group__${lastItemId}`).val('').trigger('change');
        $(`#quantity_${lastItemId}`).val('');
        $(`#basic_price${lastItemId}`).val('');
        $(`#rate_${lastItemId}`).val('');
        $(`#total_price${lastItemId}`).val('');
        $(`#remark_item_${lastItemId}`).val('');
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



                //  $(`#basic_price${lastItemId}`).val(res.item_data.price);
                $(`#group__${lastItemId}`).val(res.item_data.item_group);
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
                        const matchedPrice = $(`#sauda__basic_price${rowId}`).val();
                        $(`#basic_price${lastItemId}`).val(matchedPrice);
                        return false; // stop loop early
                    }
                });

                // After loop completes
                if (!matched) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Oops!',
                        text: `Item group not matched: "${currentGroup}"`,
                        confirmButtonText: 'Ok',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            resetRow_in_same_data(lastItemId);
                            updateFooterTotals(); // update totals
                        }
                    });

                    // fallback to default price
                    $(`#basic_price${lastItemId}`).val(res.item_data.price);

                }

                if (matched) {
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
                            resetRow_in_same_data(lastItemId);
                            //  resetRow_in_same_data(lastItemId);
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
        $(`#total_price${lastItemId}`).val('');
        $(`#remark_item_${lastItemId}`).val('');
    }

    function calculat_price(lastItemId) {
        const quantity = parseFloat($(`#quantity_${lastItemId}`).val()) || 0;
        const rate = parseFloat($(`#rate_${lastItemId}`).val()) || 0;
        const basic_price = parseFloat($(`#basic_price${lastItemId}`).val()) || 0;
        const gst_percent = parseFloat($(`#gst_percent_${lastItemId}`).val()) || 0;

        // Total before tax
        const totalPrice = (quantity * rate) + (quantity * basic_price);



        $(`#total_price${lastItemId}`).val(totalPrice.toFixed(2));

        updateFooterTotals(); // update totals
    }

    function updateFooterTotals() {
        let totalQuantity = 0;
        let totalRate = 0;
        let totalBasicPrice = 0;
        let totalPrice = 0;


        $('#productTable tr').each(function() {
            const rowId = $(this).data('row-id'); // Get dynamic row ID

            const quantity = parseFloat($(`#quantity_${rowId}`).val()) || 0;
            const rate = parseFloat($(`#rate_${rowId}`).val()) || 0;
            const basic_price = parseFloat($(`#basic_price${rowId}`).val()) || 0;
            const total_price = parseFloat($(`#total_price${rowId}`).val()) || 0;


            totalQuantity += quantity;
            totalRate += rate;
            totalBasicPrice += basic_price;
            totalPrice += total_price;

        });


        $('#total__quantity').val(totalQuantity.toFixed(3));
        $('#total__basic_price').val(totalBasicPrice.toFixed(2));
        $('#total__rate').val(totalRate.toFixed(2));
        $('#total__basic_amount').val(totalPrice.toFixed(2));

    }
</script>

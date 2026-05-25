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

<!--  Sauda Items Lists -->

<div class="card mb-4  ">
    <div class="card-header d-flex  align-items-center">
        <div class=" fw-bold">Items List</div>
        <p style="color: red" class="ps-3 m-0">
            <strong>Note:</strong>
            For Rejected Items, add <b>REJ</b> to the Length. For Tested Items, add <b>T</b> to the Length. (Ex. 20T or
            20REJ)
        </p>


        <button type="button" class="btn btn-success" id="addRowBtn" style="display: none">Add
            Row</button>
    </div>
    <div class="card-body table-responsive  col-lg-12">
        <table class="table">
            <thead>
                <tr>
                    <th style="width:50px">Item <span class="text-danger">*</span></th>
                    <th style="width:50px">Size <span class="text-danger">*</span></th>
                    <th style="width:50px">Length <span class="text-danger">*</span></th>
                    <th style="width:50px">Quantity (MT) <span class="text-danger">*</span></th>
                    <th style="width:50px">Action</th>
                </tr>
            </thead>

            <tbody id="productTable">

            </tbody>

        </table>

        <script>
            var lastItemId = 1; // Initial Item ID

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


                cell1.innerHTML = `
                                        <select name="item_id[]" class="enq_item-select form-select" id="enq_item_id_${lastItemId}"
                                             onchange="get_size_data(this.value, ${lastItemId}) " required>
                                            <option value="" selected disabled>Select Item</option>
                                            @foreach ($itemNames as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>`;
                $('.enq_item-select').select2();

                cell2.innerHTML = `
                                    <select name="size_id[]" class="size_id_-select form-select" id="size_id_${lastItemId}"
                                         required>
                                        <option value="" selected disabled>Select Size</option>
                                    </select>
                                        `;

                $('.size_id_-select').select2();


                cell3.innerHTML = `
                    <input type="text" 
                        name="length[]" 
                        class="form-control" 
                        id="length__id_${lastItemId}" 
                        style="width: 150px!important"
                        placeholder="Enter Length" 
                        required  
                        onchange="this.value = this.value.toUpperCase(); check_same_data(${lastItemId});">
                `;



                cell4.innerHTML =
                    `
                                    <input type="text" name="quantity[]" class="form-control" id="quantity_${lastItemId}" style="width: 150px!important"
                                        placeholder="0.000" required
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{3}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); " >`;


                cell5.innerHTML =
                    `
                                        <button  onclick="add_Row_items(event)" class="btn btn-success"><i class="fas fa-plus-circle"></i></button>`;

                if (lastItemId == 1) {
                    cell6.innerHTML =
                        `
                                     <button class="btn btn-secondary" onclick="resetRow_in_same_data(event,${lastItemId})"><i class="fa-solid fa-rotate-right"></i></button>`;
                }
                if (lastItemId !== 1) {
                    cell6.innerHTML =
                        `
                                     <button class="btn btn-danger" onclick="deleteRow_items(this, ${lastItemId})"><i class="fas fa-minus-circle"></i></button>`;
                }

                // Select2 focus fix
                $('.enq_item-select').on('select2:open', function() {
                    document.querySelector('.select2-search__field').focus();
                });
                $('.size_id_-select').on('select2:open', function() {
                    document.querySelector('.select2-search__field').focus();
                });

                lastItemId++;
            }


            function initializeTable_items() {
                add_Row_items(event);
            }
            document.addEventListener('DOMContentLoaded', initializeTable_items);

            function deleteRow_items(button, lastItemId) {
                var row = button.parentNode.parentNode;
                var table = document.getElementById("productTable");
                var rowIndex = row.rowIndex;

                row.parentNode.removeChild(row);

                lastItemId--;

            }
        </script>
    </div>

    <!-- Inside partials/enq/attachment.blade.php -->
    <div class="text-end p-4">
        <a href="{{ route('stocks.index') }}" class="btn btn-secondary me-2">Cancel</a>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</div>

<!-- End  Sauda Items List -->

<script>
    function check_same_data(lastItemId) {
        const currentItemId = document.getElementById(`enq_item_id_${lastItemId}`);
        const currentSize = document.getElementById(`size_id_${lastItemId}`);
        const currentLength = document.getElementById(`length__id_${lastItemId}`);

        const value_currentItemId = currentItemId?.value?.trim();
        const value_currentSize = currentSize?.value?.trim();
        const value_currentLength = currentLength?.value?.replace(/\s+/g, '').toLowerCase();

        if (!value_currentItemId || !value_currentSize || !value_currentLength) return;

        let isDuplicate = false;

        // Check all rows except the current one
        $('[id^="enq_item_id_"]').each(function() {
            const thisId = $(this).attr('id'); // enq_item_id_1, enq_item_id_2, etc.
            const rowId = thisId.replace('enq_item_id_', '');

            if (parseInt(rowId) === parseInt(lastItemId)) return; // skip current row

            const itemVal = $(`#enq_item_id_${rowId}`).val()?.trim();
            const sizeVal = $(`#size_id_${rowId}`).val()?.trim();
            const lengthVal = $(`#length__id_${rowId}`).val()?.replace(/\s+/g, '').toLowerCase();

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
        const $length__ = $(`#length__id_${lastItemId}`);

        //  // Reset Select2 only if value is not already empty
        if ($item.val()) {
            $item.val(null).trigger('change.select2');
        }

        if ($size.val()) {
            $size.val(null).trigger('change.select2');
        }
        if ($length__.val()) {
            $length__.val(null).trigger('change.select2');
        }

        $(`#quantity_${lastItemId}`).val('');
        $(`#length__id_${lastItemId}`).val('');
        $(`#remark_item_${lastItemId}`).val('');
    }

    function get_size_data(id, lastItemId) {
        $.ajax({
            url: "{{ url('stock-check-size-data') }}",
            method: "POST",
            data: {
                item_id: id,
                "_token": "{{ csrf_token() }}",
            },
            success: function(res) {
                //  console.log(res);
                $(`#quantity_${lastItemId}`).val('');
                $(`#length__id_${lastItemId}`).val('');
                $(`#remark_item_${lastItemId}`).val('');
                const select = $(`#size_id_${lastItemId}`);

                // Clear all previous options
                select.empty();

                // Add placeholder again
                select.append('<option value="" selected disabled>Select Size</option>');

                // Check if size_data exists and is an array
                if (Array.isArray(res.size_data) && res.size_data.length > 0) {
                    res.size_data.forEach(function(item) {
                        select.append(
                            '<option value="' + item.id + '">' + item.size + '</option>'
                        );
                    });
                }
            },
            error: function(err) {
                console.error("Error fetching item data:", err);
            }
        });
    }
</script>

<div class="card mb-4">
    <div class="card-header mb-3 fw-bold">Sales Order Group</div>
    <div class="card-body table-responsive">

        <table class="col-md-12 table">
            <thead>
                <tr>
                    <th style="width: 20%"><strong>Group Name <span class="text-danger">*</span></strong></th>
                    <th style="width: 10%"><strong>Basic Price </strong></th>
                    <th style="width: 10%"><strong>Agreed Sales Order Basic Price <span
                                class="text-danger">*</span></strong>
                    </th>
                    <th style="width: 20%"><strong>Remark</strong></th>
                    <th class="table_heading_action"><strong>Action</strong></th>
                </tr>
            </thead>
            <tbody id="sauda_item_table">
                <tr></tr>
            </tbody>
        </table>
        <script>
            var sauda_lastItemId = 1; // Initial Item ID
            function fetch_add_Row_Sauda_items() {

                undefined
                var table = document.getElementById("sauda_item_table");
                @foreach ($selected_groups as $group)

                    var newRow = table.insertRow(table.rows.length);

                    var cell1 = newRow.insertCell(0);
                    var cell2 = newRow.insertCell(1);
                    var cell3 = newRow.insertCell(2);
                    var cell4 = newRow.insertCell(3);
                    var cell5 = newRow.insertCell(4);
                    var cell6 = newRow.insertCell(5);
                    var cell7 = newRow.insertCell(6);
                    var cell8 = newRow.insertCell(7);


                    cell1.innerHTML =
                        `
                    <select name="sauda_group[]" class="form-select"  id="item_group__input${sauda_lastItemId}" 
                        onclick="check_same_sauda_data(${sauda_lastItemId})"
                        onchange="get_basic_price_data(this.value, ${sauda_lastItemId});" 
                        required>
                             <option value="" disabled {{ !$group->sauda_group ? 'selected' : '' }}>Select Group</option>
                             <option value="FSR" {{ $group->sauda_group == 'FSR' ? 'selected' : '' }}>FSR</option>
                             <option value="Light Channel" {{ $group->sauda_group == 'Light Channel' ? 'selected' : '' }}>Light Channel</option>
                             <option value="Heavy Channel" {{ $group->sauda_group == 'Heavy Channel' ? 'selected' : '' }}>Heavy Channel</option>
                    </select>
                    `;
                    cell2.innerHTML =
                        `
                                    <input type="text" name="sauda_basic_price[]" class="form-control" id="sauda__basic_price${sauda_lastItemId}" style="width: 150px!important"
                                        placeholder="0.00"  readonly  value="{{ $group->sauda_basic_price }}"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1')">`;

                    cell3.innerHTML =
                        `
                                    <input type="text" name="agreed_basic_price[]" class="form-control" id="agreed__basic_price${sauda_lastItemId}" style="width: 250px!important"
                                        placeholder="0.00"  required   value="{{ $group->agreed_basic_price }}"
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); rechange_amount_price(this.value, ${sauda_lastItemId})">`;

                    cell4.innerHTML =
                        `<textarea type="text" rows="1" name="sauda_remark[]"
                          id="sauda__remarks${sauda_lastItemId}"class="form-control" placeholder="Enter Remarks">{{ $group->sauda_remark }}</textarea>`;

                    cell5.innerHTML =
                        `<button onclick="add_Row_1(event)" class="btn btn-success"><i class="fas fa-plus-circle"></i></button>`;

                    if (lastItemId == 1) {
                        cell6.innerHTML =
                            `
                                     <button class="btn btn-secondary" onclick="sauda__resetRow_in_same_data(event,${lastItemId})"><i class="fa-solid fa-rotate-right"></i></button>`;
                    }

                    if (sauda_lastItemId != 1) {
                        cell6.innerHTML =
                            `<button class="btn btn-danger" onclick="check_select_item(this,event,${sauda_lastItemId})"><i class="fas fa-minus-circle"></i></button>`;
                    }

                    sauda_lastItemId++;
                @endforeach
            }

            function initializeTable_fetch_add_Row_Sauda_items() {
                fetch_add_Row_Sauda_items();
                // calculat_price(lastItemId);
            }
            // Add event listener for DOMContentLoaded
            document.addEventListener('DOMContentLoaded', initializeTable_fetch_add_Row_Sauda_items);

            function add_Row_1(event) {
                event.preventDefault();
                var table = document.getElementById("sauda_item_table");
                var newRow = table.insertRow(table.rows.length);

                var cell1 = newRow.insertCell(0);
                var cell2 = newRow.insertCell(1);
                var cell3 = newRow.insertCell(2);
                var cell4 = newRow.insertCell(3);
                var cell5 = newRow.insertCell(4);
                var cell6 = newRow.insertCell(5);
                var cell7 = newRow.insertCell(6);
                var cell8 = newRow.insertCell(7);


                cell1.innerHTML =
                    `
                     <select name="sauda_group[]" class="form-select"  id="item_group__input${sauda_lastItemId}" 
                                         onclick="check_same_sauda_data(${sauda_lastItemId}, event)"
                                         onchange="get_basic_price_data(this.value, ${sauda_lastItemId});" 
                                         required>
                                            <option value="" selected disabled>Select Group</option>
                                            <option value="FSR">FSR</option>
                                            <option value="Light Channel">Light Channel</option>
                                            <option value="Heavy Channel">Heavy Channel</option>
                                        </select>
                    `;

                cell2.innerHTML =
                    `
                                    <input type="text" name="sauda_basic_price[]" class="form-control" id="sauda__basic_price${sauda_lastItemId}" style="width: 150px!important"
                                        placeholder="0.00"  readonly 
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1')">`;
                cell3.innerHTML =
                    `
                                    <input type="text" name="agreed_basic_price[]" class="form-control" id="agreed__basic_price${sauda_lastItemId}" style="width: 250px!important"
                                        placeholder="0.00"  required 
                                        oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..{2}).*$/, '$1').replace(/^0+([^\\.])/, '$1'); rechange_amount_price(this.value, ${sauda_lastItemId})">`;

                cell4.innerHTML =
                    `<textarea type="text" rows="1" name="sauda_remark[]"    id="sauda__remarks${sauda_lastItemId}"class="form-control" placeholder="Enter Remarks"></textarea>`;
                cell5.innerHTML =
                    `<button onclick="add_Row_1(event)" class="btn btn-success"><i class="fas fa-plus-circle"></i></button>`;

                if (lastItemId == 1) {
                    cell6.innerHTML =
                        `
                                     <button class="btn btn-secondary" onclick="sauda__resetRow_in_same_data(event,${lastItemId})"><i class="fa-solid fa-rotate-right"></i></button>`;
                }
                if (sauda_lastItemId != 1) {
                    cell6.innerHTML =
                        `<button class="btn btn-danger" onclick="check_select_item(this,event,${sauda_lastItemId})"><i class="fas fa-minus-circle"></i></button>`;
                }


                sauda_lastItemId++;

            }

            // function initializeTable_2() {
            //     add_Row_1(event);
            // }
            // document.addEventListener('DOMContentLoaded', initializeTable_2);

            function deleteRow(button, event, sauda_lastItemId) {
                event.preventDefault();
                var row = button.parentNode.parentNode;
                var table = document.getElementById("myTable");
                var rowIndex = row.rowIndex;


                row.parentNode.removeChild(row);
                sauda_lastItemId--;
            }
        </script>

    </div>



</div>

@include('partials.sauda_items.js.sauda_item')

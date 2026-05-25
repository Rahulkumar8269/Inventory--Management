 <script>
     // function for rechange the amount
     function rechange_amount_price(val, lastItemId) {
         let selected_val = $(`#item_group__input${lastItemId}`).val();

         if (selected_val) {
             // Loop through all group inputs
             $('[id^="store_group__"]').each(function() {
                 const thisId = $(this).attr('id');
                 const rowId = thisId.replace('store_group__', '');
                 const groupVal = $(this).val();

                 if (!groupVal) return;

                 // If the group matches, update the corresponding basic_price input
                 if (groupVal === selected_val) {
                     $(`#basic_price${rowId}`).val(val);
                     calculat_price(rowId);
                     set_price_rate(rowId);
                     //  console.log(rowId);
                 }
             });
         }

         //   else {
         //      Swal.fire({
         //          icon: 'warning',
         //          title: 'Oops!',
         //          text: `Item group not selected`,
         //          confirmButtonText: 'Ok',
         //      });
         //  }
     }






     // function for check samse group use in bottom item list
     function check_select_item(button, event, lastItemId) {
         event.preventDefault();

         let selected_val = $(`#item_group__input${lastItemId}`).val();

         let duplicateCount = 0;

         if (selected_val) {
             // Loop through all group inputs
             $('[id^="group__"]').each(function() {
                 const groupVal = $(this).val();

                 if (!groupVal) return;

                 if (groupVal === selected_val) {
                     duplicateCount++;
                 }
             });

             // ✅ If the selected_val appears more than once, it's a duplicate
             if (duplicateCount > 0) {
                 Swal.fire({
                     icon: 'warning',
                     title: 'Oops!',
                     text: `Item group already used: "${selected_val}"`,
                     confirmButtonText: 'Ok',
                 });
             } else {
                 deleteRow(button, event, sauda_lastItemId);
             }
         } else {
             // If value is empty, just delete
             deleteRow(button, event, sauda_lastItemId);
         }
     }



     function get_basic_price_data(type, lastItemId) {
         $.ajax({
             url: "{{ url('check-basic_price-data') }}",
             method: "POST",
             data: {
                 item_type: type,
                 "_token": "{{ csrf_token() }}",
             },
             success: function(res) {
                 $(`#sauda__basic_price${lastItemId}`).val(res.item_data.price);
                 $(`#agreed__basic_price${lastItemId}`).val(res.item_data.price);
             },
             error: function(err) {
                 console.error("Error fetching item data:", err);
             }
         });
     }

     function check_same_sauda_data(lastItemId, event) {

         const currentInput = document.getElementById(`item_group__input${lastItemId}`);
         const currentValue = currentInput?.value;

         if (!currentValue) return; // Nothing to compare

         let isDuplicate = false;

         // Loop through all item_group inputs
         $('[id^="item_group__input"]').each(function() {
             const thisId = $(this).attr('id');
             const rowId = thisId.replace('item_group__input', '');
             const value = $(this).val();

             if (!value || rowId == lastItemId) return; // skip empty or current

             if (value === currentValue) {
                 isDuplicate = true;
                 return false; // exit loop
             }
         });

         if (isDuplicate) {
             Swal.fire({
                 icon: 'warning',
                 title: 'Oops!',
                 text: 'Duplicate entry found.'
             }).then(() => {
                 sauda__resetRow_in_same_data(event, lastItemId);
             });
         } else {
             // ✅ If no duplicate found, run same_group_check
             same_group_check(lastItemId, event);
         }
     }


     function sauda__resetRow_in_same_data(event, lastItemId) {
         event.preventDefault();

         // Reset specific input fields in the row
         $(`#item_group__input${lastItemId}`).val('');
         $(`#sauda__basic_price${lastItemId}`).val('');
         $(`#agreed__basic_price${lastItemId}`).val('');
         $(`#sauda__remarks${lastItemId}`).val('');
     }


     // function for same group check use in bottom item list
     function same_group_check(lastItemId, event) {
         event.preventDefault();
         let selected_val = $(`#item_group__input${lastItemId}`).val();


         let duplicateCount = 0;

         if (selected_val) {
             // Loop through all group inputs
             $('[id^="group__"]').each(function() {
                 const groupVal = $(this).val();
                 if (!groupVal) return;

                 if (groupVal === selected_val) {
                     duplicateCount++;
                 }
             });

             // ✅ If the selected_val appears more than once, it's a duplicate
             if (duplicateCount > 0) {
                 Swal.fire({
                     icon: 'warning',
                     title: 'Oops!',
                     text: `Item group already used: "${selected_val}"`,
                     confirmButtonText: 'Ok',
                 });
             }
         }
     }
 </script>

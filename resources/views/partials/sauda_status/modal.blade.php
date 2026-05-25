<!-- Status Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ $submitRoute ?? '#' }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="{{ $column_name }}" id="status_item_id">
            <div class="modal-header">
                <h5 class="modal-title" id="statusModalLabel">Update Status
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label for="remark" class="form-label">Status <span class="text-danger">*</span></label>

                <select name="status" class="form-select" required>
                    <option value="" selected Disabled>Select Status</option>
                    @foreach (['Closed With Conditions'] as $status)
                        <option value="{{ $status }}">
                            {{ $status }}
                        </option>
                    @endforeach
                </select>


                <label for="remark" class="form-label mt-3">Remark</label>
                <textarea name="{{ $remark_name }}" id="remark" class="form-control" rows="3"
                    placeholder="Enter reason or note (if any)..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary btn-sm">Update</button>
            </div>
        </form>
    </div>
</div>



<script>
    function setStatusItemId(id, status) {
        // Set hidden field value
        document.getElementById('status_item_id').value = id;

        // Get the select dropdown
        const select = document.querySelector('#statusModal select[name="status"]');
        if (!select) return;

        // Reset dropdown to default option
        select.selectedIndex = 0;

        // Show all options first
        Array.from(select.options).forEach(option => {
            option.hidden = false; // Unhide all options first
        });

        // Hide the current status from dropdown
        Array.from(select.options).forEach(option => {
            if (option.value === status) {
                option.hidden = true; // hide current status
            }
        });
    }
</script>

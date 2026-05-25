 <div class="col-md-2 col-sm-12 mt-3">
     <label><strong>From Date</strong></label>
     <input type="date" name="from_date" class="form-control" id="filterFromdate"
         value="{{ request('from_date', now()->startOfMonth()->format('Y-m-d')) }}" required>
 </div>

 <div class="col-md-2 col-sm-12 mt-3">
     <label><strong>To Date</strong></label>
     <input type="date" name="to_date" class="form-control" id="filterTodate"
         value="{{ request('to_date', now()->endOfMonth()->format('Y-m-d')) }}" required>
 </div>

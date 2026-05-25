<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\DispatchAttachment;
use App\Models\DispatchItem;
use App\Models\GstSetting;
use Illuminate\Http\Request;
use App\Models\ItemName;
use App\Models\ItemSize;

use App\Models\SoItemsModel;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;

class DirectDispatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $req)
    {
        $customer = Customer::withTrashed()->where('id', $req->customer_id)->first();
        $warehouse = Warehouse::where('id', $req->warehouse_id)->first();
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();
        $gstsetting = GstSetting::all();

        $users = User::where('user_type', 'web')->get();
        // dd($products); // Check output if needed
        return view('dispatch.direct.create', compact('customer', 'itemNames', 'itemSizes', 'users', 'gstsetting', 'warehouse'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        try {
            // ✅ Generate SO number
            $year = date('Y');
            $month = date('m');
            $fy_start = $month >= 4 ? $year : $year - 1;
            $fy_end = $month >= 4 ? $year + 1 : $year;
            $fy_short_start = substr($fy_start, -2);
            $fy_short_end = substr($fy_end, -2);

            $last = Dispatch::whereBetween('created_at', [
                "$fy_start-04-01 00:00:00",
                "$fy_end-03-31 23:59:59"
            ])->latest('id')->first();

            $next_serial = $last ? str_pad(((int) substr($last->dispatch_number, -4)) + 1, 4, '0', STR_PAD_LEFT) : '0001';
            $dis_number = 'DIS' . $fy_short_start . $fy_short_end . '_' . $next_serial;
            // ✅ Create Dispatch
            $dispatch = Dispatch::create([
                'customer_id'         => $request->customer_id,
                'warehouse_id'        => $request->warehouse_id,
                'created_by'          => $request->created_by,
                'dispatch_number'     => $dis_number,
                'vehicle'             => $request->vehicle,
                'transport'           => $request->transport,
                'time'                => $request->time,
                'date'                => $request->date,
                'gst_type'            => $request->gst_type,
                'dispatch_type'       => 'Direct',

                'remark'              => $request->remark,
                'terms_conditions'    => $request->terms_conditions,

                'total_quantity'      => $request->total_quantity,
                'total_basic_price'   => $request->total_basic_price,
                'total_rate'          => $request->total_rate,
                'grand_total_amount'  => $request->grand_total_amount,

                'total_item'          => $request->total_item,
                'total_amount'        => $request->total_amount,
                'total_igst'          => $request->total_igst ?? 0,
                'total_sgst'          => $request->total_sgst ?? 0,
                'total_cgst'          => $request->total_cgst ?? 0,
                'loading_cutting'     => $request->loading_cutting,
                'insurance'           => $request->insurance,
                'additional_charges'  => $request->additional_charges,
                'grand_total'         => $request->grand_total,

                'status'              => 'Pending',
            ]);

            // ✅ Save items
            foreach ($request->item_id as $index => $item_id) {
                DispatchItem::create([
                    'dispatch_id'  => $dispatch->id,
                    'warehouse_id'  => $request->warehouse_id,
                    'item_id'      => $item_id,
                    'size_id'      => $request->size_id[$index] ?? null,
                    'quantity'     => $request->quantity[$index],
                    'basic_price'  => $request->basic_price[$index],
                    'rate'         => $request->rate[$index],
                    'gst_percent'  => $request->gst_percent[$index] ?? 0,
                    'sgst'         => $request->sgst[$index] ?? 0,
                    'cgst'         => $request->cgst[$index] ?? 0,
                    'igst'         => $request->igst[$index] ?? 0,
                    'total_price'  => $request->total_price[$index],
                    'remark_item'  => $request->remark_item[$index] ?? null,
                ]);
            }

            // ✅ Save attachments
            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $index => $file) {
                    if ($file) {
                        $originalName = $file->getClientOriginalName();
                        $filePath = $file->storeAs('uploads/dispatch_attachments', $originalName, 'public');

                        DispatchAttachment::create([
                            'dispatch_id'        => $dispatch->id,
                            'file_path'    => $filePath,
                            'file_name'    => $originalName,
                            'atch_remarks' => $request->atch_remarks[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('dispatch.index')->with('success', 'Dispatch created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error creating Dispatch: ' . $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();
        $gstsetting = GstSetting::all();

        // Note this var name set salseOrder becuse we are using partial there have same var name
        $salesOrder = Dispatch::with(['creator'])->findOrFail($id);

        $customer = Customer::withTrashed()->findOrFail($salesOrder->customer_id);
        $warehouse = Warehouse::where('id', $salesOrder->warehouse_id)->first();


        $selected_items = DispatchItem::with(['item', 'size'])
            ->where('dispatch_id', $id)
            ->get();


        foreach ($selected_items as $so_item) {
            $stk_data = Stock::where('warehouse_id', $salesOrder->warehouse_id)
                ->where('item_name_id', $so_item->item_id)
                ->where('size_id', $so_item->size_id)
                ->first();

            $so_item->stc_qty = $stk_data?->available_quantity ?? 0;
        }
        // dd($selected_items);
        $selected_images = DispatchAttachment::where('dispatch_id', $id)->get();

        $users = User::where('user_type', 'web')->get();

        return view('dispatch.direct.edit', compact(
            'salesOrder',
            'customer',
            'warehouse',
            'itemNames',
            'itemSizes',
            'users',
            'gstsetting',
            'selected_items',
            'selected_images'
        ));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $dispatch = Dispatch::findOrFail($id);
        // dd($request);
        // Update Dispatch header
        $dispatch->update([
            'created_by'          => $request->created_by,
            'vehicle'             => $request->vehicle,
            'transport'           => $request->transport,
            'time'                => $request->time,
            'date'                => $request->date,
            'gst_type'            => $request->gst_type,
            'remark'              => $request->remark,
            'terms_conditions'    => $request->terms_conditions,

            'total_quantity'      => $request->total_quantity,
            'total_basic_price'   => $request->total_basic_price,
            'total_rate'          => $request->total_rate,
            'grand_total_amount'  => $request->grand_total_amount,

            'total_item'          => $request->total_item,
            'total_amount'        => $request->total_amount,
            'total_igst'          => $request->total_igst ?? 0,
            'total_sgst'          => $request->total_sgst ?? 0,
            'total_cgst'          => $request->total_cgst ?? 0,

            'loading_cutting'     => $request->loading_cutting,
            'insurance'           => $request->insurance,
            'additional_charges'  => $request->additional_charges,
            'grand_total'         => $request->grand_total,

        ]);


        $attachment_data = DispatchAttachment::where('dispatch_id', $id)->get();

        // Extract IDs from the database attachments
        $AttachmentIds = [];
        foreach ($attachment_data as $Attachment_d) {
            $AttachmentIds[] = $Attachment_d->id;
        }
        // dd($AttachmentIds);
        // Extract the requested attachment IDs from the request
        if ($request->dispatch_id != null) {
            // dd('hii1111');
            $req_AttachmentIds = [];
            foreach ($request->dispatch_id as $key => $Attachment_id) {
                $req_AttachmentIds[] = $Attachment_id;
            }

            // Find the IDs that are in the database but NOT in the request
            $idsToDelete = array_diff($AttachmentIds, $req_AttachmentIds);
            // dd($idsToDelete);
            // Delete the unmatched IDs from the database
            if (!empty($idsToDelete)) {
                DispatchAttachment::where('dispatch_id', $id)
                    ->whereIn('id', $idsToDelete)
                    ->delete();
            }
        } else {
            // dd('hii222');
            if (!empty($AttachmentIds)) {
                DispatchAttachment::where('dispatch_id', $id)
                    ->whereIn('id', $AttachmentIds)
                    ->delete();
            }
        }
        // dd($request->enq_file_attachment, $request->attachment);


        if ($request->hasFile('attachment')) {
            // Get the IDs of attachments that should NOT be deleted
            $excludeAttachmentIds = [];
            if (isset($request->dispatch_id)) {
                // Create an array to store the IDs to exclude from deletion
                $excludeAttachmentIds = [];

                foreach ($request->attachment as $key => $fileAttachment) {
                    // Check if the attachment ID exists at this index to avoid undefined index error
                    if (isset($request->dispatch_id[$key]) && $fileAttachment === null) {
                        // If file attachment is null, add the corresponding attachment ID to exclude
                        $excludeAttachmentIds[] = $request->dispatch_id[$key];
                    }
                }

                // Delete previous attachments for the enquiry, except the ones that are excluded
                if (!empty($excludeAttachmentIds)) {
                    DispatchAttachment::where('dispatch_id', $id)
                        ->whereNotIn('id', $excludeAttachmentIds) // Exclude these IDs from deletion
                        ->delete();
                }
            } else {
                // If no dispatch_id is present and $AttachmentIds is not empty, delete the attachments
                if (!empty($AttachmentIds)) {
                    DispatchAttachment::where('dispatch_id', $id)
                        ->whereIn('id', $AttachmentIds)
                        ->delete();
                }
            }

            // Loop through each file and save individually

            foreach ($request->file('attachment') as $key => $file) {

                // Generate unique file name
                $fileName = $file->getClientOriginalName();
                // Move file to the desired location
                $filePath = $file->storeAs('uploads/dispatch_attachments', $fileName, 'public');

                if (isset($_FILES['attachment'])) {
                    $fileNames = $_FILES['attachment']['name'];
                    $finalName = [];

                    foreach ($fileNames as $fileName) {
                        $fileNameWithoutExt = pathinfo($fileName, PATHINFO_FILENAME);
                        $fileParts = explode(" ", $fileNameWithoutExt);  // Split name into words

                        $firstTwoWords = array_slice($fileParts, 0, 2);
                        $finalName[] = implode(" ", $firstTwoWords);
                    }
                }
                // dd($finalName[$key]);
                // Now, save each file path along with the corresponding remark in the database
                $po_sailAttachment = new DispatchAttachment();
                $po_sailAttachment->dispatch_id = $id;

                // Check if the file attachment array has this key
                $po_sailAttachment->file_path = $filePath; // Save new file path


                // Ensure the remarks array has the corresponding key
                if (isset($request->atch_remarks[$key])) {
                    $po_sailAttachment->atch_remarks = $request->atch_remarks[$key];
                } else {
                    $po_sailAttachment->atch_remarks = ''; // Or handle the missing remark case appropriately
                }
                $po_sailAttachment->file_name = $finalName[$key]; // Or handle the missing remark case appropriately

                $po_sailAttachment->save();
            }
        }

        // Delete old enquiry items and re-insert
        DispatchItem::where('dispatch_id', $id)->delete();

        foreach ($request->size_id as $index => $size_id) {
            DispatchItem::create([
                'dispatch_id'  => $dispatch->id,
                'warehouse_id'  => $dispatch->warehouse_id,
                'item_id' => $request->item_id[$index] ?? null,
                'size_id' => $request->size_id[$index],
                'quantity' => $request->quantity[$index],
                'basic_price' => $request->basic_price[$index],
                'rate'         => $request->rate[$index],
                'gst_percent'  => $request->gst_percent[$index] ?? 0,
                'sgst'         => $request->sgst[$index] ?? 0,
                'cgst'         => $request->cgst[$index] ?? 0,
                'igst'         => $request->igst[$index] ?? 0,
                'total_price'  => $request->total_price[$index],
                'remark_item'  => $request->remark_item[$index] ?? null,
            ]);
        }

        return redirect()->route('dispatch.index')
            ->with('success', 'Dispatch updated successfully.');
    }
}

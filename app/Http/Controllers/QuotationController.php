<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\QuotationPaymentTerm;
use App\Models\Customer;
use App\Models\Enquiry;
use App\Models\EnquiryItem;
use App\Models\GstSetting;
use App\Models\ItemName;
use App\Models\ItemSize;
use App\Models\QuotationAttachment;
use App\Models\User;

class QuotationController extends Controller
{
    // 🟢 List Quotations
    public function index()
    {
        $quotations = Quotation::with(['customer' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }, 'enquiry'])->latest('updated_at')->get();

        $customers = Customer::get();
        // dd($quotations);

        return view('quotation.index', compact('quotations', 'customers'));
    }

    // 🟢 Show Create Form
    public function direct_create($enq_id, $c_id)
    {

        $customer = Customer::withTrashed()->where('id', $c_id)->first();
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();



        $users = User::where('user_type', 'web')->get();

        $selected_items = EnquiryItem::with(['item', 'size'])
            ->where('enquiry_id', $enq_id)
            ->get();

        $enquiry = Enquiry::with(['leadBy'])->where('id', $enq_id)->first();
        $gstsetting = GstSetting::all();


        return view('quotation.create', compact(
            'itemNames',
            'itemSizes',
            'enquiry',
            'selected_items',
            'customer',
            'gstsetting',
            'users'
        ));
    }



    // 🟢 Show Create Form
    public function create(Request $req)
    {
        $customer = Customer::withTrashed()->where('id', $req->customer_id)->first();
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();



        $users = User::where('user_type', 'web')->get();

        $selected_items = EnquiryItem::with(['item', 'size'])
            ->where('enquiry_id', $req->enquiry_id)
            ->get();

        $enquiry = Enquiry::with(['leadBy'])->where('id', $req->enquiry_id)->first();

        $gstsetting = GstSetting::all();

        return view('quotation.create', compact(
            'itemNames',
            'itemSizes',
            'enquiry',
            'selected_items',
            'customer',
            'gstsetting',
            'users'
        ));
    }

    // 🟢 Store Quotation
    public function store(Request $request)
    {

        try {

            // ✅ Generate enquiry number
            $year = date('Y');
            $month = date('m');
            $fy_start = $month >= 4 ? $year : $year - 1;
            $fy_end = $month >= 4 ? $year + 1 : $year;
            $fy_short_start = substr($fy_start, -2);
            $fy_short_end = substr($fy_end, -2);

            $last = Quotation::whereBetween('created_at', [
                "$fy_start-04-01 00:00:00",
                "$fy_end-03-31 23:59:59"
            ])->latest('id')->first();

            $next_serial = $last ? str_pad(((int) substr($last->quotation_number, -4)) + 1, 4, '0', STR_PAD_LEFT) : '0001';
            $quo_number = 'QT' . $fy_short_start . $fy_short_end . '_' . $next_serial;


            $quotation = Quotation::create([
                'quotation_number' => $quo_number,
                'quotation_name' => $request->quotation_name,

                'date' => $request->date,
                'remark' => $request->remark,
                'gst_type' => $request->gst_type,
                'terms_and_conditions' => $request->terms_and_conditions,

                'total_amount' => $request->total_amount ?? 0,
                'status' => 'Pending',
                'created_by' =>  $request->created_by,

                'enq_id' => $request->enq_id,
                'customer_id' => $request->customer_id,


                'total_quantity' => $request->total_quantity,
                'total_basic_price' => $request->total_basic_price,
                'total_rate' => $request->total_rate,
                'grand_total_amount' => $request->grand_total_amount,
            ]);


            // ✅ Create enquiry items
            foreach ($request->size_id as $index => $size_id) {
                QuotationItem::create([
                    'quotation_id' => $quotation->id,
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


            // ✅ Save uploaded attachments

            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $index => $file) {
                    if ($file) {
                        $originalName = $file->getClientOriginalName();
                        $filename = $originalName;
                        $filePath = $file->storeAs('uploads/quotation_attachments', $filename, 'public');

                        QuotationAttachment::create([
                            'quotation_id' => $quotation->id,
                            'file_path' => $filePath,
                            'file_name' => $originalName,
                            'atch_remarks' => $request->atch_remarks[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('quotation.index')->with('success', 'Quotation created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error creating enquiry: ' . $e->getMessage());
        }
    }

    // 🟢 Show Quotation

    public function show($id)
    {
        // dd($id);
        $quotation = Quotation::with(['customer' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }])->findOrFail($id);
        // ItemSize::where('id',)



        $selected_items = QuotationItem::with(['item', 'size'])->where('quotation_id', $id)->get();

        $selected_images = QuotationAttachment::where('quotation_id', $id)->get();
        // dd($selected_images);
        return view('quotation.show', compact('quotation', 'selected_images', 'selected_items'));
    }


    // 🟢 Edit Quotation
    public function edit($id)
    {
        $quotation = Quotation::with(['createdBy'])->findOrFail($id);
        $customer = Customer::withTrashed()->where('id', $quotation->customer_id)->first();

        $itemNames = ItemName::all();
        $users = User::where('user_type', 'web')->get();


        $selected_items = QuotationItem::with(['item', 'size'])
            ->where('quotation_id', $id)
            ->get();


        $selected_images = QuotationAttachment::where('quotation_id', $id)->get();

        $users = User::where('user_type', 'web')->get();
        $enquiry = Quotation::where('id', $quotation->enq_id)->first();


        $gstsetting = GstSetting::all();


        return view('quotation.edit', [
            'quotation' => $quotation,
            'customer' => $customer,
            'enquiry' => $enquiry,
            'selected_items' => $selected_items,
            'selected_images' => $selected_images,
            'itemNames' => $itemNames,
            'gstsetting' => $gstsetting,
            'users' => $users,
        ]);
    }

    // 🟢 Update Quotation
    public function update(Request $request, $id)
    {
        $quotation = Quotation::findOrFail($id);

        // Update quotation header
        $quotation->update([
            'quotation_name' => $request->quotation_name,

            'date' => $request->date,
            'remark' => $request->remark,
            'gst_type' => $request->gst_type,
            'terms_and_conditions' => $request->terms_and_conditions,

            'total_amount' => $request->total_amount ?? 0,
            'created_by' =>  $request->created_by,

            'enq_id' => $request->enq_id,
            'customer_id' => $request->customer_id,


            'total_quantity' => $request->total_quantity,
            'total_basic_price' => $request->total_basic_price,
            'total_rate' => $request->total_rate,
            'grand_total_amount' => $request->grand_total_amount,
        ]);



        $attachment_data = QuotationAttachment::where('quotation_id', $id)->get();

        // Extract IDs from the database attachments
        $AttachmentIds = [];
        foreach ($attachment_data as $Attachment_d) {
            $AttachmentIds[] = $Attachment_d->id;
        }
        // dd($AttachmentIds);
        // Extract the requested attachment IDs from the request
        if ($request->quotation_id != null) {
            // dd('hii1111');
            $req_AttachmentIds = [];
            foreach ($request->quotation_id as $key => $Attachment_id) {
                $req_AttachmentIds[] = $Attachment_id;
            }

            // Find the IDs that are in the database but NOT in the request
            $idsToDelete = array_diff($AttachmentIds, $req_AttachmentIds);
            // dd($idsToDelete);
            // Delete the unmatched IDs from the database
            if (!empty($idsToDelete)) {
                QuotationAttachment::where('quotation_id', $id)
                    ->whereIn('id', $idsToDelete)
                    ->delete();
            }
        } else {
            // dd('hii222');
            if (!empty($AttachmentIds)) {
                QuotationAttachment::where('quotation_id', $id)
                    ->whereIn('id', $AttachmentIds)
                    ->delete();
            }
        }
        // dd($request->enq_file_attachment, $request->attachment);


        if ($request->hasFile('attachment')) {
            // Get the IDs of attachments that should NOT be deleted
            $excludeAttachmentIds = [];
            if (isset($request->quotation_id)) {
                // Create an array to store the IDs to exclude from deletion
                $excludeAttachmentIds = [];

                foreach ($request->attachment as $key => $fileAttachment) {
                    // Check if the attachment ID exists at this index to avoid undefined index error
                    if (isset($request->quotation_id[$key]) && $fileAttachment === null) {
                        // If file attachment is null, add the corresponding attachment ID to exclude
                        $excludeAttachmentIds[] = $request->quotation_id[$key];
                    }
                }

                // Delete previous attachments for the quotation, except the ones that are excluded
                if (!empty($excludeAttachmentIds)) {
                    QuotationAttachment::where('quotation_id', $id)
                        ->whereNotIn('id', $excludeAttachmentIds) // Exclude these IDs from deletion
                        ->delete();
                }
            } else {
                // If no quotation_id is present and $AttachmentIds is not empty, delete the attachments
                if (!empty($AttachmentIds)) {
                    QuotationAttachment::where('quotation_id', $id)
                        ->whereIn('id', $AttachmentIds)
                        ->delete();
                }
            }

            // Loop through each file and save individually

            foreach ($request->file('attachment') as $key => $file) {

                // Generate unique file name
                $fileName = $file->getClientOriginalName();
                // Move file to the desired location
                $filePath = $file->storeAs('uploads/enquiry_attachments', $fileName, 'public');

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
                $po_sailAttachment = new QuotationAttachment();
                $po_sailAttachment->quotation_id = $id;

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

        // Delete old quotation items and re-insert
        QuotationItem::where('quotation_id', $quotation->id)->delete();

        foreach ($request->size_id as $index => $size_id) {
            QuotationItem::create([
                'quotation_id' => $quotation->id,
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

        return redirect()->route('quotation.index')
            ->with('success', 'Quotation updated successfully.');
    }

    // 🔴 Delete Quotation
    public function destroy($id)
    {
        $quotation = Quotation::findOrFail($id);
        $quotation->items()->delete();
        $quotation->payments()->delete();
        $quotation->delete();

        return redirect()->route('quotation.index')->with('success', 'Quotation deleted successfully.');
    }

    // 🔍 AJAX: Get Customer Enquiries
    public function getEnquiriesByCustomer($customerId)
    {
        $enquiries = Enquiry::where('customer_id', $customerId)
            ->select('id', 'enquiry_number')
            ->get();
        return response()->json($enquiries);
    }

    // 🔍 AJAX: Get Enquiry Items
    public function getEnquiryItems($id)
    {
        $items = EnquiryItem::where('enquiry_id', $id)
            ->select(
                'item_name',
                'size',
                'quantity',
                'rate',
                'total_rate',
                'enq_item_remark as remark'
            )
            ->get();



        return response()->json($items);
    }


    // 🔍 AJAX: Get Customer Details
    public function getCustomerDetails($id)
    {
        $customer = Customer::withTrashed()->findOrFail($id);
        return response()->json([
            'company_name' => $customer->company_name,
            'gst_no' => $customer->gst_no,
            'pan_no' => $customer->pan_no,
            'phone' => $customer->phone,
            'address' => $customer->address,
            'state' => $customer->state,
            'state_code' => $customer->state_code,
            'city' => $customer->city,
            'pincode' => $customer->pincode,
        ]);
    }


    public function getEnquiries($customerId)
    {
        $enquiries = Enquiry::whereNot('status', 'pending')->where('customer_id', $customerId)->select('id', 'enquiry_number')->get();
        return response()->json($enquiries);
    }

    public function approve($id)
    {
        try {
            $item = Quotation::findOrFail($id);

            if ($item) {
                // Approve only if not already approved
                $item->update(['status' => 'approved']);
            } else {
                return redirect()
                    ->route('quotation.index')
                    ->with('error', 'Quotation data not found.');
            }

            return redirect()
                ->route('quotation.index')
                ->with('success', 'Quotation approved successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error approving item: ' . $e->getMessage());
        }
    }
}

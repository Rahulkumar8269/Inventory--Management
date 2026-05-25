<?php

namespace App\Http\Controllers;

use App\Models\CityStateModel;
use App\Models\EnquiryItem;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\User;
use App\Models\Customer;
use App\Models\EnquiryAttachment;
use App\Models\GstSetting;
use App\Models\ItemGroup;
use App\Models\ItemName;
use App\Models\ItemSize;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Models\Size;
use App\Models\Stock;

class EnquiryController extends Controller
{
    // Display Enquiry List with search and pagination
    public function index(Request $request)
    {
        // $search = $request->input('search');
        // $limit = $request->input('limit', 10); // Default: 10 rows per page

        // $enquiries = Enquiry::query()
        //     ->when($search, function ($query, $search) {
        //         $query->where('customer_name', 'like', "%$search%")
        //             ->orWhere('enquiry_id', 'like', "%$search%");
        //     })
        //     ->orderBy('enquiry_date', 'desc')
        //     ->paginate($limit);

        $enquiries = Enquiry::with(['customer'  => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }, 'leadBy'])
            ->orderBy('updated_at', 'desc')
            ->get();

        $customers = Customer::get();

        return view('enquiries.index', compact('enquiries', 'customers'));
    }

    // Export CSV of Enquiries
    public function exportCSV()
    {
        $enquiries = Enquiry::all();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="enquiries.csv"',
        ];

        $columns = [
            'Enquiry ID',
            'Customer Name',
            'Customer Type',
            'Phone',
            'City',
            'Source',
            'Total Products',
            'Enquiry Date',
            'Enquiry Status',
            'Lead By'
        ];

        $callback = function () use ($enquiries, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($enquiries as $e) {
                fputcsv($file, [
                    $e->enquiry_id,
                    $e->customer_name,
                    $e->customer_type,
                    $e->phone,
                    $e->city,
                    $e->source,
                    $e->total_products,
                    $e->enquiry_date,
                    $e->status,
                    $e->lead_by,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Show Create Enquiry Form
    public function create(Request $req)
    {
        $customer = Customer::withTrashed()->where('id', $req->customer_id)->first();
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();
        $gstsetting = GstSetting::all();


        // dd($customer);
        $state_list = CityStateModel::select('state')
            ->distinct()
            ->get();

        $users = User::where('user_type', 'web')->get();
        // dd($products); // Check output if needed
        return view('enquiries.create', compact(
            'customer',
            'itemNames',
            'gstsetting',
            'itemSizes',
            'state_list',
            'users'
        ));
    }



    public function store(Request $request)
    {
        // dd($request);

        try {

            // ✅ Generate enquiry number
            $year = date('Y');
            $month = date('m');
            $fy_start = $month >= 4 ? $year : $year - 1;
            $fy_end = $month >= 4 ? $year + 1 : $year;
            $fy_short_start = substr($fy_start, -2);
            $fy_short_end = substr($fy_end, -2);

            $last = Enquiry::whereBetween('created_at', [
                "$fy_start-04-01 00:00:00",
                "$fy_end-03-31 23:59:59"
            ])->latest('id')->first();

            $next_serial = $last ? str_pad(((int) substr($last->enquiry_number, -4)) + 1, 4, '0', STR_PAD_LEFT) : '0001';
            $enquiry_number = 'ENQ' . $fy_short_start . $fy_short_end . '_' . $next_serial;



            // ✅ Create main enquiry
            $enquiry = Enquiry::create([
                'enquiry_number' => $enquiry_number,
                'enquiry_name' => $request->enquiry_name,
                'description' => $request->description,
                'enquiry_date' => $request->enquiry_date,
                'gst_type' => $request->gst_type,
                'remark' => $request->remark,
                'status' => 'Pending',

                'created_by' =>  $request->created_by,
                'source' =>  $request->source,
                'total_products' => count($request->size_id ?? []),

                'customer_id' => $request->customer_id,



                'total_quantity' => $request->total_quantity,
                'total_basic_price' => $request->total_basic_price,
                'total_rate' => $request->total_rate,
                'total_tax' => $request->total_tax,
                'grand_total_amount' => $request->grand_total_amount,
            ]);

            // dd($enquiry);
            // ✅ Create enquiry items
            foreach ($request->size_id as $index => $size_id) {
                EnquiryItem::create([
                    'enquiry_id' => $enquiry->id,
                    'item_id'      => $request->item_id[$index],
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

            // dd($request);

            // ✅ Save uploaded attachments

            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $index => $file) {
                    if ($file) {
                        $originalName = $file->getClientOriginalName();
                        $filename = $originalName;
                        $filePath = $file->storeAs('uploads/enquiry_attachments', $filename, 'public');

                        EnquiryAttachment::create([
                            'enquiry_id' => $enquiry->id,
                            'file_path' => $filePath,
                            'file_name' => $originalName,
                            'atch_remarks' => $request->atch_remarks[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('enquiries.index')->with('success', 'Enquiry created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error creating enquiry: ' . $e->getMessage());
        }
    }



    // EnquiryController.php

    public function show($id)
    {
        // dd($id);
        $enquiry = Enquiry::with(['customer' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }])->findOrFail($id);
        // ItemSize::where('id',)



        $selected_items = EnquiryItem::with(['item', 'size'])->where('enquiry_id', $id)->get();

        $selected_images = EnquiryAttachment::where('enquiry_id', $id)->get();
        // dd($selected_images);
        return view('enquiries.show', compact('enquiry', 'selected_images', 'selected_items'));
    }




    public function edit($id)
    {
        $enquiry = Enquiry::with(['leadBy'])->findOrFail($id);
        $customer = Customer::withTrashed()->findOrFail($enquiry->customer_id);

        $itemNames = ItemName::all();
        $users = User::where('user_type', 'web')->get();


        $selected_items = EnquiryItem::with(['item', 'size'])
            ->where('enquiry_id', $id)
            ->get();


        $selected_images = EnquiryAttachment::where('enquiry_id', $id)->get();

        $users = User::where('user_type', 'web')->get();

        $gstsetting = GstSetting::all();

        return view('enquiries.edit', [
            'enquiry' => $enquiry,
            'customer' => $customer,
            'selected_items' => $selected_items,
            'selected_images' => $selected_images,
            'itemNames' => $itemNames,
            'users' => $users,
            'gstsetting' => $gstsetting,
        ]);
    }

    public function update(Request $request, $id)
    {
        $enquiry = Enquiry::findOrFail($id);

        // Update enquiry header
        $enquiry->update([
            'enquiry_name' => $request->enquiry_name,
            'description' => $request->description,
            'created_by' => $request->created_by,
            'source' => $request->source,
            'enquiry_date' => $request->enquiry_date,
            'gst_type' => $request->gst_type,
            'remark' => $request->remark_item ?? '',

            'total_products' => count($request->size_id ?? []),

            'total_quantity' => $request->total_quantity,
            'total_basic_price' => $request->total_basic_price,
            'total_rate' => $request->total_rate,
            'total_tax' => $request->total_tax,
            'grand_total_amount' => $request->grand_total_amount,
        ]);



        $attachment_data = EnquiryAttachment::where('enquiry_id', $id)->get();

        // Extract IDs from the database attachments
        $AttachmentIds = [];
        foreach ($attachment_data as $Attachment_d) {
            $AttachmentIds[] = $Attachment_d->id;
        }
        // dd($AttachmentIds);
        // Extract the requested attachment IDs from the request
        if ($request->enquiry_id != null) {
            // dd('hii1111');
            $req_AttachmentIds = [];
            foreach ($request->enquiry_id as $key => $Attachment_id) {
                $req_AttachmentIds[] = $Attachment_id;
            }

            // Find the IDs that are in the database but NOT in the request
            $idsToDelete = array_diff($AttachmentIds, $req_AttachmentIds);
            // dd($idsToDelete);
            // Delete the unmatched IDs from the database
            if (!empty($idsToDelete)) {
                EnquiryAttachment::where('enquiry_id', $id)
                    ->whereIn('id', $idsToDelete)
                    ->delete();
            }
        } else {
            // dd('hii222');
            if (!empty($AttachmentIds)) {
                EnquiryAttachment::where('enquiry_id', $id)
                    ->whereIn('id', $AttachmentIds)
                    ->delete();
            }
        }
        // dd($request->enq_file_attachment, $request->attachment);


        if ($request->hasFile('attachment')) {
            // Get the IDs of attachments that should NOT be deleted
            $excludeAttachmentIds = [];
            if (isset($request->enquiry_id)) {
                // Create an array to store the IDs to exclude from deletion
                $excludeAttachmentIds = [];

                foreach ($request->attachment as $key => $fileAttachment) {
                    // Check if the attachment ID exists at this index to avoid undefined index error
                    if (isset($request->enquiry_id[$key]) && $fileAttachment === null) {
                        // If file attachment is null, add the corresponding attachment ID to exclude
                        $excludeAttachmentIds[] = $request->enquiry_id[$key];
                    }
                }

                // Delete previous attachments for the enquiry, except the ones that are excluded
                if (!empty($excludeAttachmentIds)) {
                    EnquiryAttachment::where('enquiry_id', $id)
                        ->whereNotIn('id', $excludeAttachmentIds) // Exclude these IDs from deletion
                        ->delete();
                }
            } else {
                // If no enquiry_id is present and $AttachmentIds is not empty, delete the attachments
                if (!empty($AttachmentIds)) {
                    EnquiryAttachment::where('enquiry_id', $id)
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
                $po_sailAttachment = new EnquiryAttachment();
                $po_sailAttachment->enquiry_id = $id;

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
        EnquiryItem::where('enquiry_id', $enquiry->id)->delete();

        foreach ($request->size_id as $index => $size_id) {
            EnquiryItem::create([
                'enquiry_id' => $enquiry->id,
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

        return redirect()->route('enquiries.index')
            ->with('success', 'Enquiry updated successfully.');
    }

    public function getSizesByItem($itemId)
    {
        $sizes = ItemSize::where('id', $itemId)->get();
        // dd($sizes);

        return response()->json($sizes);
    }

    public function destroy($id)
    {
        $enquiry = Enquiry::findOrFail($id);

        // Delete related items
        EnquiryItem::where('enquiry_id', $enquiry->id)->delete();

        // Delete related attachments
        EnquiryAttachment::where('enquiry_id', $enquiry->id)->delete();

        // Delete the enquiry itself
        $enquiry->delete();

        return redirect()->route('enquiries.index')
            ->with('success', 'Enquiry deleted successfully.');
    }


    public function get_size_list(Request $request)
    {
        $id = $request->item_id;

        $item_data = ItemName::where('id', $id)->first();
        $itemMasterIds = ItemGroup::pluck('item_master_id')->flatten();

        $section_data = ItemSize::where('item_name_id', $id)
            ->whereIn('id', $itemMasterIds)
            ->get();

        $data = [
            'item_data' => $item_data,
            'size_data' => $section_data,
        ];
        // dd($data);

        return response($data);
    }
    public function size_details(Request $request)
    {
        $id = $request->item_id;

        $section_data = ItemSize::where('id', $id)->first();

        $data = [
            'size_data' => $section_data,
        ];

        // dd($data);
        return response($data);
    }

    public function approve($id)
    {
        try {
            $item = Enquiry::findOrFail($id);

            if ($item) {
                // Approve only if not already approved
                $item->update(['status' => 'approved']);
            } else {
                return redirect()
                    ->route('enquiries.index')
                    ->with('error', 'Enquiry data not found.');
            }

            return redirect()
                ->route('enquiries.index')
                ->with('success', 'Enquiry approved successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error approving item: ' . $e->getMessage());
        }
    }
}

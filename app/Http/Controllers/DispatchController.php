<?php

namespace App\Http\Controllers;

use App\Helpers\NumberHelper;
use App\Models\CompanySetting;
use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\DispatchAttachment;
use App\Models\DispatchItem;
use App\Models\GstSetting;
use App\Models\ItemGroup;
use App\Models\ItemName;
use App\Models\ItemSize;
use App\Models\Party;
use App\Models\Sauda;
use App\Models\SaudaGroup;
use App\Models\SaudaItem;
use App\Models\Stock;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\StockTransactionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class DispatchController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Dispatch-Index', ['only' => ['index']]);
        $this->middleware('permission:Dispatch-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Dispatch-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Dispatch-Delete', ['only' => ['destroy']]);
        $this->middleware('permission:Dispatch-View', ['only' => ['show']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dispatches = Dispatch::with([
            'creator',
            'customer' => function ($query) {
                $query->withTrashed(); // Include soft-deleted customers
            },
            'warehouse',
            'party',
        ])
            ->orderBy('id', 'desc')
            ->latest('updated_at')
            ->get();

        // dd($dispatches);
        // Fetch all customers of type 'Buyer' and all warehouses
        $customers = Customer::latest('updated_at')->with([
            'sauda' => function ($query) {
                $query->whereIn('status', ['Approved', 'Partial Dispatched'])
                    ->latest('updated_at');
            }
        ])->get();
        // dd($customers);
        $warehouses = Warehouse::select('id', 'prefix')->get();

        return view('dispatch.index', compact('dispatches', 'customers', 'warehouses'));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $req)
    {
        // Basic data
        $itemNames = ItemName::all();
        $itemSizes = ItemSize::all();
        $gstsetting = GstSetting::all();

        // Required main models
        $customer = Customer::withTrashed()->findOrFail($req->customer_id);
        $warehouse = Warehouse::findOrFail($req->warehouse_id);

        // ✅ Fix: handle multiple sauda_id values safely
        $saudaIds = is_array($req->sauda_id) ? $req->sauda_id : [$req->sauda_id];
        $all_saudas = Sauda::whereIn('id', $saudaIds)->get();


        $sauda_groups = Sauda::with('groups')->whereIn('id', $saudaIds)->get();

        // 🧠 Validation: if any selected Sauda is completed
        $completedSaudas = $all_saudas->filter(function ($sauda) {
            return floatval($sauda->remaining ?? 0) <= 0; // also catches negative
        });

        if ($completedSaudas->isNotEmpty()) {
            $soNumbers = $completedSaudas->pluck('sauda_number')->join(', ');
            return back()->with('error', "This sales order ($soNumbers) is completed or fully dispatched. You can change its status to Completed or Closed With Condition.");
        }

        // ✅ single_sauda for UI
        $single_sauda = Sauda::where('customer_id', $req->customer_id)
            ->where('id', $req->sauda_id[0] ?? null) // 0 index use kiya, fallback null agar array empty ho
            ->whereIn('status', ['Approved', 'Partial Dispatched'])
            ->first();

        // ✅ Multiple saudas (for same customer)
        $saudas = Sauda::where('customer_id', $req->customer_id)
            ->whereIn('id', $req->sauda_id)
            ->whereIn('status', ['Approved', 'Partial Dispatched'])
            ->get();

        $sauda_id = $req->sauda_id;



        // dd($sauda_id);

        $total_quantity = 0;
        $total_basic_price = 0;
        $total_rate = 0;
        $total_price_mt = 0;
        $grand_total_amount = 0;

        foreach ($all_saudas as $sauda) {
            $total_quantity += (float) $sauda->total_quantity;
            $total_basic_price += (float) $sauda->total_basic_price;
            $total_rate += (float) $sauda->total_rate;
            $total_price_mt += (float) $sauda->total__price_mt;
            $grand_total_amount += (float) $sauda->grand_total_amount;
        }

        // ✅ Format after calculation (for 2 decimal places)
        $total_quantity = number_format($total_quantity, 2, '.', '');
        $total_basic_price = number_format($total_basic_price, 2, '.', '');
        $total_rate = number_format($total_rate, 2, '.', '');
        $total_price_mt = number_format($total_price_mt, 2, '.', '');
        $grand_total_amount = number_format($grand_total_amount, 2, '.', '');




        // Fetch selected items based on sauda_id from the request
        $selected_dis_items = DispatchItem::with(['sauda', 'item', 'size'])
            ->whereIn('sauda_id',  $req->sauda_id)
            ->where('status', 'Dispatched') // removed extra space
            ->get();


        $selected_items = SaudaItem::with(['sauda', 'item', 'size'])
            ->whereIn('sauda_id', $req->sauda_id)
            ->whereIn('status', ['Approved', 'Partial Dispatched'])
            ->get();

        // dd($sauda_id);
        // dd($grand_total_amount);

        foreach ($selected_items as $item) {
            $item->available_sizes = ItemSize::withTrashed()
                ->where('item_name_id', $item->item_id)
                ->get();

            $stk_data = Stock::where('item_id', $item->item_id)
                ->where('size_id', $item->size_id)
                ->where('length', $item->length)
                ->first();

            $column = $req->warehouse_id == 1 ? 'sunil_sponge' : 'sunil_steel';

            $item->stc_qty = $stk_data?->$column ?? 0;
        }

        $users = User::where('user_type', 'web')->get();
        $company_setting = CompanySetting::first();

        $parties = Customer::whereNot('id', $req->customer_id)->latest('updated_at')->get();
        $customers = Customer::latest('updated_at')->get();

        return view('dispatch.create', compact(
            'sauda_groups',
            'sauda_id',
            'single_sauda',
            'saudas',
            'customer',
            'customers',
            'warehouse',
            'itemNames',
            'itemSizes',
            'users',
            'gstsetting',
            'selected_dis_items',
            'selected_items',
            'total_quantity',
            'total_basic_price',
            'total_rate',
            'company_setting',
            'total_price_mt',
            'grand_total_amount',
            'parties',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // dd($request);

        try {
            // ✅ Generate DO number
            // ✅ Use request date (not now)
            $inputDate = Carbon::parse($request->date);
            $today     = $inputDate->format('Y-m-d'); // Example: 2025-08-10
            $day       = $inputDate->format('d');     // 10
            $month     = $inputDate->format('M');     // Aug
            $year      = $inputDate->format('Y');     // 2025

            // 🔹 Last sauda for that input date
            $last = Dispatch::whereDate('date', $today)
                ->latest('id')
                ->first();

            $customer = Customer::where('id',  $request->customer_id,)
                ->first();

            $name = $customer->name;

            // Split string into words by space
            $words = explode(' ', $name);

            // Take first letter of each word
            $abbr = '';
            foreach ($words as $word) {
                $abbr .= strtoupper(substr($word, 0, 1));
            }

            // dd($abbr);
            // 🔹 Serial number increment
            $next_serial = $last
                ? str_pad(((int) substr($last->dispatch_number, -3)) + 1, 3, '0', STR_PAD_LEFT)
                : '001';

            // Final number format
            $dis_number = $abbr . "_{$day}{$month}{$year}_{$next_serial}";

            $sauda_ids = $request->multiple_sauda_id;

            // Duplicate hatao
            $sauda_id = array_unique($sauda_ids);

            // Agar indexes reset karne ho to
            $sauda_id = array_values($sauda_id);

            // dd($sauda_id);

            // ✅ Create Dispatch
            $dispatch = Dispatch::create([
                'sauda_id' =>   $sauda_id,
                'party_id' => $request->party_id,
                'customer_id' => $request->customer_id,
                'warehouse_id' => $request->warehouse_id,
                'created_by' => $request->created_by,

                'dispatch_number' => $dis_number,
                'vehicle' => $request->vehicle,
                'dispatch_for' => $request->dispatch_for,
                'date' => $request->date,
                'remark' => $request->remark,

                'status' => 'Pending',
                'bill_to' => $request->bill_to ?? null,
                'bill_status' => null,
                'gst_type' => $request->gst_type,
                'broker' => $request->broker ?? null,
                'transporter_name' => $request->transporter_name ?? null,
                'driver_name' => $request->driver_name ?? null,
                'eway_bill' => $request->eway_bill ?? null,
                'transport_remark' => $request->transport_remark ?? null,

                'invoice_name' => $request->invoice_name ?? null,
                'invoice_address' => $request->invoice_address ?? null,
                'invoice_state' => $request->invoice_state ?? null,
                'invoice_city' => $request->invoice_city ?? null,

                'invoice_pincode' => $request->invoice_pincode ?? null,
                'delivery_name' => $request->delivery_name ?? null,
                'delivery_address' => $request->delivery_address ?? null,
                'delivery_state' => $request->delivery_state ?? null,
                'delivery_city' => $request->delivery_city ?? null,
                'delivery_pincode' => $request->delivery_pincode ?? null,
                'terms_conditions' => $request->terms_conditions,

                'total__dis_quantity' => $request->total__dis_quantity ?? 0,
                'total_amount' => $request->total_amount ?? 0,

                'insurance_on_sale' => $request->insurance_on_sale ?? 0,
                'round_total_amount' => $request->round_total_amount__input ?? 0,

                'gst_type' => $request->gst_type ?? null,
                'percent' => $request->percent ?? null,
                'i_gst' => $request->i_gst ?? 0,
                's_gst' => $request->s_gst ?? 0,
                'c_gst' => $request->c_gst ?? 0,
                'grand_total_amount' => $request->grand_total_amount ?? 0,
            ]);

            // dd($dispatch);

            // ✅ Save items
            foreach ($request->item_id as $index => $item_id) {
                DispatchItem::create([
                    'dispatch_id' => $dispatch->id,
                    'warehouse_id' => $request->warehouse_id,
                    'sauda_id' => $request->sauda_id[$index] ?? null,
                    'group' => $request->group[$index] ?? null,
                    'item_id' => $item_id,
                    'size_id' => $request->size_id[$index] ?? null,

                    // Quantity fields
                    'length' => $request->length[$index] ?? 0,
                    'sauda_quantity' => $request->sauda_quantity[$index] ?? 0,
                    'sauda_item_quantity' => $request->sauda_item_quantity[$index] ?? 0,
                    'dis_quantity' => $request->dis_quantity[$index] ?? 0,


                    // Pricing fields
                    'sauda_negotiate_price' => $request->sauda_negotiate_price[$index] ?? 0,
                    'loading_charge' => $request->loading_charge[$index] ?? 0,
                    'insurance' => $request->insurance[$index] ?? 0,
                    'commission' => $request->commission[$index] ?? 0,
                    'over_billing' => $request->over_billing[$index] ?? 0,
                    'other_charges' => $request->other_charges[$index] ?? 0,

                    'final_price' => $request->final_price[$index] ?? 0,
                    'total_price' => $request->total_price[$index] ?? 0,


                    // Payment Term
                    'payment_type' => $request->payment_type[$index] ?? null,
                    'other_payment_type' => $request->other_payment_type[$index] ?? null,

                    // Remarks
                    'remark_item' => $request->remark_item[$index] ?? null,
                ]);
            }

            // ✅ Save attachments
            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $index => $file) {
                    if ($file) {
                        $originalName = $file->getClientOriginalName();
                        $filePath = $file->storeAs('uploads/dispatch_attachments', $originalName, 'public');

                        DispatchAttachment::create([
                            'dispatch_id' => $dispatch->id,
                            'file_path' => $filePath,
                            'file_name' => $originalName,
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
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $dispatch = Dispatch::with([
            'creator',
            'party',
            'customer' => function ($query) {
                $query->withTrashed(); // Include soft-deleted customers
            },
            'warehouse',
            'consignee'
        ])->findOrFail($id);


        $customer = Customer::withTrashed()->findOrFail($dispatch->customer_id);

        $selected_items = DispatchItem::with([
            'sauda',
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ])
            ->where('dispatch_id', $id)
            ->get();
        foreach ($selected_items as $item) {
            $stk_data = Stock::where('item_id', $item->item_id)
                ->where('size_id', $item->size_id)
                ->where('length', $item->length)
                ->first();
            $sauda_data__ = Sauda::where('id', $item->sauda_id)->first();

            $column = $dispatch->warehouse_id == 1 ? 'sunil_sponge' : 'sunil_steel';

            $item->remaining = $sauda_data__->remaining ?? 0;

            $item->stc_qty = $stk_data?->$column ?? 0;
        }
        $sauda_groups = Sauda::with('groups')->whereIn('id', $selected_items->pluck('sauda_id')->unique())->get();

        $selected_images = DispatchAttachment::where('dispatch_id', $id)->get();


        return view('dispatch.show', compact(
            'sauda_groups',
            'dispatch',
            'customer',
            'selected_items',
            'selected_images'
        ));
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
        $dispatch = Dispatch::with(['creator'])->findOrFail($id);

        // dd($dispatch);

        $customer = Customer::withTrashed()->findOrFail($dispatch->customer_id);
        $warehouse = Warehouse::where('id', $dispatch->warehouse_id)->first();
        $saudas = Sauda::whereIn('id', $dispatch->sauda_id)->get();



        $selected_items = DispatchItem::with([
            'item',
            'size'
        ])
            ->where('dispatch_id', $id)
            ->get();

        foreach ($selected_items as $item) {
            $item->available_sizes = ItemSize::where('item_name_id', $item->item_id)
                ->get();

            $stk_data = Stock::where('item_id', $item->item_id)
                ->where('size_id', $item->size_id)
                ->where('length', $item->length)
                ->first();

            $sauda_data__ = Sauda::where('id', $item->sauda_id)->first();

            $column = $dispatch->warehouse_id == 1 ? 'sunil_sponge' : 'sunil_steel';

            $item->remaining = $sauda_data__->remaining ?? 0;
            $item->stc_qty = $stk_data?->$column ?? 0;
        }

        // Fetch selected items based on sauda_id from the request
        $selected_dis_items = DispatchItem::with([
            'sauda',
            'item',
            'size'
        ])
            ->whereIn('sauda_id', $selected_items->pluck('sauda_id')->unique())
            ->where('status', ' Dispatched')
            ->get();

        $sauda_groups = Sauda::with('groups')->whereIn('id', $selected_items->pluck('sauda_id')->unique())->get();


        // dd($selected_items);
        // dd($dispatch, $gstsetting);
        $selected_images = DispatchAttachment::where('dispatch_id', $id)->get();

        $users = User::where('user_type', 'web')->get();
        $company_setting = CompanySetting::first();

        $parties = Customer::whereNot('id', $dispatch->customer_id)->latest('updated_at')->get();
        $customers = Customer::latest('updated_at')->get();


        return view('dispatch.edit', compact(
            'sauda_groups',
            'dispatch',
            'customer',
            'customers',
            'warehouse',
            'saudas',
            'itemNames',
            'itemSizes',
            'users',
            'gstsetting',
            'selected_dis_items',
            'selected_items',
            'company_setting',
            'parties',
            'selected_images'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request);

        $dispatch = Dispatch::findOrFail($id);
        // Update Dispatch header


        if ($dispatch->date !== $request->date) {
            // ✅ Use request date (not now)
            $inputDate = Carbon::parse($request->date);
            $today     = $inputDate->format('Y-m-d'); // Example: 2025-08-10
            $day       = $inputDate->format('d');     // 10
            $month     = $inputDate->format('M');     // Aug
            $year      = $inputDate->format('Y');     // 2025

            // 🔹 Last sauda for that input date
            $last = Dispatch::whereDate('date', $today)
                ->latest('id')
                ->first();
            $customer = Customer::where('id',  $request->customer_id,)
                ->first();

            $name = $customer->name;

            // Split string into words by space
            $words = explode(' ', $name);

            // Take first letter of each word
            $abbr = '';
            foreach ($words as $word) {
                $abbr .= strtoupper(substr($word, 0, 1));
            }

            // dd($abbr);
            // 🔹 Serial number increment
            $next_serial = $last
                ? str_pad(((int) substr($last->dispatch_number, -3)) + 1, 3, '0', STR_PAD_LEFT)
                : '001';

            // Final number format
            $dis_number = $abbr . "_{$day}{$month}{$year}_{$next_serial}";

            $dispatch->dispatch_number = $dis_number;
        }


        $dispatch->update([
            'created_by' => $request->created_by,
            'party_id' => $request->party_id,

            'vehicle' => $request->vehicle,
            // 'time' => $request->time,
            'date' => $request->date,
            'dispatch_for' => $request->dispatch_for,

            'remark' => $request->remark,
            'bill_to' => $request->bill_to ?? null,
            'bill_status' => null,
            'gst_type' => $request->gst_type,
            'broker' => $request->broker ?? null,
            'transporter_name' => $request->transporter_name ?? null,
            'driver_name' => $request->driver_name ?? null,
            'eway_bill' => $request->eway_bill ?? null,
            'transport_remark' => $request->transport_remark ?? null,

            'invoice_name' => $request->invoice_name ?? null,
            'invoice_address' => $request->invoice_address ?? null,
            'invoice_state' => $request->invoice_state ?? null,
            'invoice_city' => $request->invoice_city ?? null,

            'invoice_pincode' => $request->invoice_pincode ?? null,
            'delivery_name' => $request->delivery_name ?? null,
            'delivery_address' => $request->delivery_address ?? null,
            'delivery_state' => $request->delivery_state ?? null,
            'delivery_city' => $request->delivery_city ?? null,
            'delivery_pincode' => $request->delivery_pincode ?? null,
            'terms_conditions' => $request->terms_conditions,

            'total__dis_quantity' => $request->total__dis_quantity ?? 0,
            'total_amount' => $request->total_amount ?? 0,

            'insurance_on_sale' => $request->insurance_on_sale ?? 0,
            'round_total_amount' => $request->round_total_amount__input ?? 0,

            'gst_type' => $request->gst_type ?? null,
            'percent' => $request->percent ?? null,
            'i_gst' => $request->i_gst ?? 0,
            's_gst' => $request->s_gst ?? 0,
            'c_gst' => $request->c_gst ?? 0,
            'grand_total_amount' => $request->grand_total_amount ?? 0,
        ]);


        // dd($dispatch);

        // Delete old enquiry items and re-insert
        DispatchItem::where('dispatch_id', $id)->delete();

        foreach ($request->size_id as $index => $size_id) {
            DispatchItem::create([
                'dispatch_id' => $dispatch->id,
                'warehouse_id' => $request->warehouse_id,
                'sauda_id' => $request->sauda_id[$index] ?? null,
                'group' => $request->group[$index] ?? null,
                'item_id' => $request->item_id[$index] ?? null,
                'size_id' => $request->size_id[$index] ?? null,

                // Quantity fields
                'length' => $request->length[$index] ?? 0,
                'sauda_quantity' => $request->sauda_quantity[$index] ?? 0,
                'sauda_item_quantity' => $request->sauda_item_quantity[$index] ?? 0,
                'dis_quantity' => $request->dis_quantity[$index] ?? 0,


                // Pricing fields
                'sauda_negotiate_price' => $request->sauda_negotiate_price[$index] ?? 0,
                'loading_charge' => $request->loading_charge[$index] ?? 0,
                'insurance' => $request->insurance[$index] ?? 0,
                'commission' => $request->commission[$index] ?? 0,
                'over_billing' => $request->over_billing[$index] ?? 0,
                'other_charges' => $request->other_charges[$index] ?? 0,

                'final_price' => $request->final_price[$index] ?? 0,
                'total_price' => $request->total_price[$index] ?? 0,


                // Payment Term
                'payment_type' => $request->payment_type[$index] ?? null,
                'other_payment_type' => $request->other_payment_type[$index] ?? null,

                // Remarks
                'remark_item' => $request->remark_item[$index] ?? null,
            ]);
        }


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



        return redirect()->route('dispatch.index')
            ->with('success', 'Dispatch updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        try {
            $dispatch = Dispatch::find($id);
            // dd($dispatch);

            if ($dispatch) {
                // Delete related DispatchGroup records
                Dispatch::where('id', $id)->delete();

                // Delete related DispatchItem records
                DispatchItem::where('dispatch_id', $id)->delete();

                // Delete related Dispatch Attachment records
                DispatchAttachment::where('dispatch_id', $id)->delete();

                return redirect()->route('dispatch.index')->with('success', 'Dispatch deleted successfully.');
            } else {
                return redirect()->route('dispatch.index')->with('error', 'Dispatch not found.');
            }
        } catch (\Exception $e) {
            Log::error('Dispatch Delete Error: ' . $e->getMessage());
            return redirect()->route('dispatch.index')->with('error', 'Failed to delete Dispatch.');
        }
    }


    /**
     * Approve the specified resource from storage.
     */


    public function approve($id)
    {
        try {
            // 1. Find Dispatch or fail
            $dispatch = Dispatch::findOrFail($id);

            // 2. Check if grand total amount is zero
            if (empty($dispatch->grand_total_amount) || $dispatch->grand_total_amount == 0) {
                return redirect()->back()->with('error', 'Dispatch amount cannot be 0');
            }


            // dd($dispatch);
            // 1. Get related dispatch items
            $items = DispatchItem::with('item')->where('dispatch_id', $id)->get();

            // 2. Validate stock availability first
            foreach ($items as $item) {
                $sauda = Sauda::where('id', $item->sauda_id)->first();
                // dd($sauda);
                $stock = Stock::where('item_id', $item->item_id)
                    ->where('size_id', $item->size_id)
                    ->where('length', $item->length)
                    ->first();

                if (!$stock) {
                    return back()->with('error', 'Stock record not found.');
                }

                $availableQty = $item->warehouse_id == 1 ? $stock->sunil_sponge : $stock->sunil_steel;

                if ($item->dis_quantity > $availableQty) {
                    return back()->with('error', 'Dispatch quantity exceeds available stock quantity.');
                }
                if ($sauda->status == 'Completed' || $sauda->status == 'Closed With Condition') {
                    return back()->with('error', 'This Sauda is already ' . $sauda->status . '. You cannot dispatch more items, but you can delete this dispatch.');
                }
            }

            // 3. Perform stock update
            foreach ($items as $item) {
                $totalDispatched = DispatchItem::where('sauda_id', $item->sauda_id)
                    ->sum('dis_quantity');
                // dd($totalDispatched);

                $stock = Stock::where('item_id', $item->item_id)
                    ->where('size_id', $item->size_id)
                    ->where('length', $item->length)
                    ->first();

                if (!$stock) {
                    continue; // safety fallback
                }

                $total_dis_qty = DispatchItem::where('sauda_id', $item->sauda_id)
                    ->where('item_id', $item->item_id)
                    ->where('size_id', $item->size_id)
                    ->where('length', $item->length)
                    ->sum('dis_quantity');

                // dd($total_dis_qty);

                $sauda_items = SaudaItem::where('sauda_id', $item->sauda_id)
                    ->where('item_id', $item->item_id)
                    ->where('size_id', $item->size_id)
                    ->where('length', $item->length)
                    ->orderBy('id', 'desc')
                    ->get();

                $currentSaudaItem = $sauda_items->first();
                $previousSaudaItem = $sauda_items->count() > 1 ? $sauda_items->skip(1)->first() : null;

                $sauda = Sauda::find($item->sauda_id);

                Log::info('sauda remaining qty', ['sauda no' => $sauda->sauda_number, 'remaining' => $sauda->remaining, "-" => $item->dis_quantity]);

                // Update SaudaItem status
                if ($currentSaudaItem) {
                    if ($total_dis_qty >= $item->sauda_item_quantity) {
                        $currentSaudaItem->status = 'Completed';
                    } else {
                        $currentSaudaItem->status = 'Partial Dispatched';
                        $currentSaudaItem->partial_dispatch = 'Yes';
                    }
                    // $currentSaudaItem->save();
                }

                // Update Sauda status
                if ($sauda) {
                    // if ($totalDispatched >= $item->sauda_quantity) {
                    //     $sauda->status = 'Completed';
                    // } else {
                    $sauda->status = 'Partial Dispatched';
                    // }

                    $remaining_qty = number_format(floatval($sauda->remaining) - floatval($item->dis_quantity), 3, '.', '');
                    // dd($items, $remaining_qty, $sauda->remaining, $sauda->sauda_number, $item->dis_quantity);
                    $sauda->remaining =  $remaining_qty;
                    $sauda->save();
                }

                // Update stock quantities
                if ($item->warehouse_id == 1) {
                    $stock->sunil_sponge -= $item->dis_quantity;
                } else {
                    $stock->sunil_steel -= $item->dis_quantity;
                }

                // Reserved qty update
                if ($currentSaudaItem) {
                    if ($item->dis_quantity == $currentSaudaItem->remaining) {
                        // Case 1: Equal
                        $stock->reserved_qty -= $item->dis_quantity;
                        $currentSaudaItem->remaining -= $item->dis_quantity;
                    } elseif ($item->dis_quantity > $currentSaudaItem->remaining) {
                        // Case 2: Dispatch more than remaining
                        if ($previousSaudaItem) {
                            $stock->reserved_qty -= $previousSaudaItem->remaining;
                        } else {
                            $stock->reserved_qty -= $currentSaudaItem->remaining;
                        }
                        $newRemaining = $currentSaudaItem->remaining - $item->dis_quantity;
                        $currentSaudaItem->remaining = max(0, $newRemaining); // never negative
                    } else {
                        // Case 3: Dispatch less than remaining
                        $stock->reserved_qty -= $item->dis_quantity;
                        $currentSaudaItem->remaining -= $item->dis_quantity;
                    }
                    $currentSaudaItem->save();
                }
                $stock->save();

                // if all qty is done then 0 remaining qty of stock that item is not selected in dispatch time
                if ($sauda) {


                    if ($totalDispatched >= $item->sauda_quantity) {
                        // 1️⃣ — Get all related SaudaItem records with partial dispatch and remaining quantity
                        $item_saudas = SaudaItem::where('sauda_id', $item->sauda_id)
                            ->whereIn('status', ['Approved', 'Partial Dispatched'])
                            ->where('partial_dispatch', 'Yes')
                            ->where('remaining', '!=', 0)
                            ->get();

                        // dd($item_saudas);

                        // 2️⃣ — First, reduce the reserved quantity for matching SaudaItem records
                        foreach ($item_saudas as $saudaItem) {

                            $item_stock = Stock::where('item_id', $saudaItem->item_id)
                                ->where('size_id', $saudaItem->size_id)
                                ->where('length', $saudaItem->length)
                                ->first();
                            // dd($item_stock);

                            if ($item_stock) {
                                // Prevent negative reserved_qty using max(0, …)
                                $item_stock->reserved_qty =   $item_stock->reserved_qty - $saudaItem->remaining;
                                // dd($item_stock);
                                $item_stock->save();
                            }
                        }
                    }



                    $saudasItems_details = SaudaItem::where('sauda_id', $item->sauda_id)
                        ->whereIn('status', ['Approved', 'Partial Dispatched']) // ✅ fix typo
                        ->where('remaining', '!=', 0)
                        ->get();
                    // dd($saudasItems_details);

                    foreach ($saudasItems_details as $details) {
                        if ($totalDispatched >= $item->sauda_quantity) {
                            $details->status = 'Completed';
                        } else {
                            $details->status = 'Partial Dispatched';
                        }
                        $details->save();
                    }
                }

                // Update SaudaItem status
                // if ($currentSaudaItem) {
                //     $currentSaudaItem->partial_dispatch = 'No';
                //     $currentSaudaItem->save();
                // }



                $item->status = 'Dispatched';
                $item->save();

                // ✅ Record stock transaction
                StockTransactionService::record([
                    'user_id'      => $dispatch->created_by,
                    'warehouse_id' => $dispatch->warehouse_id,
                    'customer_id'  => $dispatch->customer_id,
                    'refrence_id'  => $dispatch->id,
                    'item_id'      => $item->item_id ?? null,
                    'size_id'      => $item->size_id ?? null,
                    'length'       => $item->length ?? null,
                    'quantity'     => $item->dis_quantity ?? null,
                    'remark'       => $item->remark_item,
                    'type'         => 'Dispatched',
                    'operation'    => 'Subtraction',
                ]);
            }

            $dispatch->status = 'Approved';
            $dispatch->save();

            return redirect()->route('dispatch.index')
                ->with('success', 'Dispatch approved successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error approving dispatch: ' . $e->getMessage());
        }
    }



    public function approve_all_dispatches()
    {
        try {
            // 1. Find Dispatch or fail
            $dispatches = Dispatch::where('status', 'Pending')->get();


            if ($dispatches->isEmpty()) {
                return redirect()
                    ->route('dispatch.index')
                    ->with('info', 'No Pending Dispatches To Approve.');
            }


            foreach ($dispatches as $dispatch) {
                // 2. Check if grand total amount is zero
                if (empty($dispatch->grand_total_amount) || $dispatch->grand_total_amount == 0) {
                    return redirect()->back()->with('error', 'Dispatch amount cannot be 0');
                }
                // dd($dispatch);
                // 1. Get related dispatch items
                $items = DispatchItem::with('item')->where('dispatch_id', $dispatch->id)->get();

                // 2. Validate stock availability first
                foreach ($items as $item) {
                    $sauda = Sauda::where('id', $item->sauda_id)->first();
                    // dd($sauda);
                    $stock = Stock::where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->first();

                    if (!$stock) {
                        return back()->with('error', 'Stock record not found.');
                    }

                    $availableQty = $item->warehouse_id == 1 ? $stock->sunil_sponge : $stock->sunil_steel;

                    if ($item->dis_quantity > $availableQty) {
                        return back()->with('error', 'Dispatch quantity exceeds available stock quantity.');
                    }
                    if ($sauda->status == 'Completed' || $sauda->status == 'Closed With Condition') {
                        return back()->with('error', 'This Sauda is already ' . $sauda->status . '. You cannot dispatch more items, but you can delete this dispatch.');
                    }
                }

                // 3. Perform stock update
                foreach ($items as $item) {
                    $totalDispatched = DispatchItem::where('sauda_id', $item->sauda_id)
                        ->sum('dis_quantity');
                    // dd($totalDispatched);

                    $stock = Stock::where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->first();

                    if (!$stock) {
                        continue; // safety fallback
                    }

                    $total_dis_qty = DispatchItem::where('sauda_id', $item->sauda_id)
                        ->where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->sum('dis_quantity');

                    // dd($total_dis_qty);

                    $sauda_items = SaudaItem::where('sauda_id', $item->sauda_id)
                        ->where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->orderBy('id', 'desc')
                        ->get();

                    $currentSaudaItem = $sauda_items->first();
                    $previousSaudaItem = $sauda_items->count() > 1 ? $sauda_items->skip(1)->first() : null;

                    $sauda = Sauda::find($item->sauda_id);

                    Log::info('sauda remaining qty', ['sauda no' => $sauda->sauda_number, 'remaining' => $sauda->remaining, "-" => $item->dis_quantity]);

                    // Update SaudaItem status
                    if ($currentSaudaItem) {
                        if ($total_dis_qty >= $item->sauda_item_quantity) {
                            $currentSaudaItem->status = 'Completed';
                        } else {
                            $currentSaudaItem->status = 'Partial Dispatched';
                            $currentSaudaItem->partial_dispatch = 'Yes';
                        }
                        // $currentSaudaItem->save();
                    }

                    // Update Sauda status
                    if ($sauda) {
                        // if ($totalDispatched >= $item->sauda_quantity) {
                        //     $sauda->status = 'Completed';
                        // } else {
                        $sauda->status = 'Partial Dispatched';
                        // }

                        $remaining_qty = number_format(floatval($sauda->remaining) - floatval($item->dis_quantity), 3, '.', '');
                        // dd($items, $remaining_qty, $sauda->remaining, $sauda->sauda_number, $item->dis_quantity);
                        $sauda->remaining =  $remaining_qty;
                        $sauda->save();
                    }

                    // Update stock quantities
                    if ($item->warehouse_id == 1) {
                        $stock->sunil_sponge -= $item->dis_quantity;
                    } else {
                        $stock->sunil_steel -= $item->dis_quantity;
                    }

                    // Reserved qty update
                    if ($currentSaudaItem) {
                        if ($item->dis_quantity == $currentSaudaItem->remaining) {
                            // Case 1: Equal
                            $stock->reserved_qty -= $item->dis_quantity;
                            $currentSaudaItem->remaining -= $item->dis_quantity;
                        } elseif ($item->dis_quantity > $currentSaudaItem->remaining) {
                            // Case 2: Dispatch more than remaining
                            if ($previousSaudaItem) {
                                $stock->reserved_qty -= $previousSaudaItem->remaining;
                            } else {
                                $stock->reserved_qty -= $currentSaudaItem->remaining;
                            }
                            $newRemaining = $currentSaudaItem->remaining - $item->dis_quantity;
                            $currentSaudaItem->remaining = max(0, $newRemaining); // never negative
                        } else {
                            // Case 3: Dispatch less than remaining
                            $stock->reserved_qty -= $item->dis_quantity;
                            $currentSaudaItem->remaining -= $item->dis_quantity;
                        }
                        $currentSaudaItem->save();
                        // ---- LOG: after update ----
                        Log::info('SaudaItem Remaining Qty AFTER Dispatch', [
                            'sauda_item_id' => $currentSaudaItem->id,
                            'remaining_after' => $currentSaudaItem->remaining,
                            'reserved_qty_after' => $stock->reserved_qty
                        ]);
                    }
                    $stock->save();

                    // if all qty is done then 0 remaining qty of stock that item is not selected in dispatch time
                    if ($sauda) {


                        if ($totalDispatched >= $item->sauda_quantity) {
                            // 1️⃣ — Get all related SaudaItem records with partial dispatch and remaining quantity
                            $item_saudas = SaudaItem::where('sauda_id', $item->sauda_id)
                                ->whereIn('status', ['Approved', 'Partial Dispatched'])
                                ->where('partial_dispatch', 'Yes')
                                ->where('remaining', '!=', 0)
                                ->get();

                            // dd($item_saudas);

                            // 2️⃣ — First, reduce the reserved quantity for matching SaudaItem records
                            foreach ($item_saudas as $saudaItem) {

                                $item_stock = Stock::where('item_id', $saudaItem->item_id)
                                    ->where('size_id', $saudaItem->size_id)
                                    ->where('length', $saudaItem->length)
                                    ->first();
                                // dd($item_stock);

                                if ($item_stock) {
                                    // Prevent negative reserved_qty using max(0, …)
                                    $item_stock->reserved_qty =   $item_stock->reserved_qty - $saudaItem->remaining;
                                    // dd($item_stock);
                                    $item_stock->save();
                                }
                            }
                        }



                        $saudasItems_details = SaudaItem::where('sauda_id', $item->sauda_id)
                            ->whereIn('status', ['Approved', 'Partial Dispatched']) // ✅ fix typo
                            ->where('remaining', '!=', 0)
                            ->get();
                        // dd($saudasItems_details);

                        foreach ($saudasItems_details as $details) {
                            if ($totalDispatched >= $item->sauda_quantity) {
                                $details->status = 'Completed';
                            } else {
                                $details->status = 'Partial Dispatched';
                            }
                            $details->save();
                        }
                    }

                    // Update SaudaItem status
                    // if ($currentSaudaItem) {
                    //     $currentSaudaItem->partial_dispatch = 'No';
                    //     $currentSaudaItem->save();
                    // }



                    $item->status = 'Dispatched';
                    $item->save();

                    // ✅ Record stock transaction
                    StockTransactionService::record([
                        'user_id'      => $dispatch->created_by,
                        'warehouse_id' => $dispatch->warehouse_id,
                        'customer_id'  => $dispatch->customer_id,
                        'refrence_id'  => $dispatch->id,
                        'item_id'      => $item->item_id ?? null,
                        'size_id'      => $item->size_id ?? null,
                        'length'       => $item->length ?? null,
                        'quantity'     => $item->dis_quantity ?? null,
                        'remark'       => $item->remark_item,
                        'type'         => 'Dispatched',
                        'operation'    => 'Subtraction',
                    ]);
                }

                $dispatch->status = 'Approved';
                $dispatch->save();
            }

            return redirect()->route('dispatch.index')
                ->with('success', 'Dispatches approved successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error approving dispatch: ' . $e->getMessage());
        }
    }




    public function size_details(Request $request)
    {
        $id = $request->item_id;
        $size_id = $request->size_id;
        $war_id = $request->war_id;

        $section_data = ItemSize::where('id', $size_id)->first();

        $stk_data = Stock::where('warehouse_id', $war_id)
            ->where('item_name_id', $id)
            ->where('size_id', $size_id)
            ->first();

        $data = [
            'stk_data' => $stk_data,
            'size_data' => $section_data,
        ];

        // dd($data);
        return response($data);
    }


    public function group_data(Request $request)
    {
        $id = $request->item_id;

        $item_name = ItemName::where('id', $id)->first();

        $data = [
            'group' => $item_name->item_group,
        ];
        // dd($data);

        return response($data);
    }
    public function sauda_data(Request $request)
    {
        $id = $request->sauda_id;

        $sauda = Sauda::where('id', $id)->first();

        $data = [
            'payment_type' => $sauda->payment_type,
            'other_payment_type' => $sauda->other_payment_type,
            'quantity' => $sauda->sauda_quantity,
            'remaining' => $sauda->remaining,
        ];
        // dd($data);

        return response($data);
    }
    public function item_data(Request $request)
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


    public function item_size(Request $request)
    {
        $sauda_id = $request->sauda_id;
        $item_id = $request->item_id;
        $size_id = $request->size_id;
        $group = $request->group;

        $section_data = null;
        $item_status = 'not_matched';

        // 1️⃣ First — Check in SaudaItem
        $item_data = SaudaItem::with(['sauda', 'item', 'size'])
            ->where('sauda_id', $sauda_id)
            ->where('item_id', $item_id)
            ->where('size_id', $size_id)
            ->first();

        if ($item_data) {
            $section_data = $item_data;
            $item_status = 'matched';
        } else {
            // 2️⃣ Second — Check in SaudaGroup
            $group_data = SaudaGroup::where('sauda_id', $sauda_id)
                ->where('sauda_group', $group)
                ->first();

            if ($group_data) {
                $section_data = $group_data;
                // Group match  
                $item_status = 'group_matched';
            } else {
                // 3️⃣ Third — Fallback to ItemName basic details
                $item_name = ItemName::where('id', $item_id)->first();
                if ($item_name) {
                    $section_data = $item_name;
                    $item_status = 'item_found';
                } else {
                    $section_data = null;
                    $item_status = 'not_found';
                }
            }
        }

        $data = [
            'size_data' => $section_data,
            'item_status' => $item_status,
        ];

        return response()->json($data);
    }



    public function stock_data(Request $req)
    {
        $war_id = $req->war_id;
        $sauda_id = $req->sauda_id;
        $groupKey = $req->group;
        $item_id = $req->item_id;
        $size_id = $req->size_id;
        $length = $req->length;

        // dd($sauda_id, $groupKey, $item_id, $size_id, $length);

        // Sauda group fetch
        $group = SaudaGroup::where('sauda_id', $sauda_id)
            ->where('sauda_group', $groupKey)
            ->first();


        // Stock fetch
        $stk_data = Stock::where('item_id', $item_id)
            ->where('size_id', $size_id)
            ->where('length', $length)
            ->first();

        // Decide warehouse column
        $column = $war_id == 1 ? 'sunil_sponge' : 'sunil_steel';

        $stock_qty = $stk_data?->$column ?? 0.00;

        // Item and Size fetch
        $item_data = ItemName::find($item_id);

        $size = ItemSize::where('item_name_id', $item_id)
            ->where('id', $size_id)
            ->first();

        $g_price = $group->agreed_basic_price
            ?? $group->sauda_basic_price
            ?? null;

        // Negotiate price
        if ($g_price !== null) {
            if ($groupKey === 'FSR') {
                if ($length == '18' || $length == '20' || $length == '22') {
                    $negotiate_price = 300 + $g_price + ($size->price ?? 0);
                } else {
                    $negotiate_price = $g_price + ($size->price ?? 0);
                }
            } else {
                $negotiate_price = $g_price + ($size->price ?? 0);
            }
        } elseif ($item_data && $size) {
            $negotiate_price = ($item_data->price ?? 0) + ($size->price ?? 0);
        } else {
            $negotiate_price = 0;
        }

        // dd($sauda_id, $size->price, $negotiate_price);

        $sauda_ = SaudaItem::where('sauda_id', $sauda_id)->first();
        $sauda_item = SaudaItem::where('sauda_id', $sauda_id)
            ->where('item_id', $item_id)
            ->where('size_id', $size_id)
            ->where('length', $length)
            ->first();

        // dd($sauda_item);
        if ($sauda_item) {
            $sauda_item_qty = $sauda_item->quantity;
        } else {
            $sauda_item_qty = 0;
        }
        return response()->json([
            'sauda_item_qty' => $sauda_item_qty,
            'remaining' => $sauda_->remaining ?? 0,
            'stock_qty' => $stock_qty,
            'negotiate_price' => $negotiate_price,
        ]);
    }
    public function getSaudasByDispatch($dispatchId)
    {
        $saudas = DispatchItem::with('sauda')
            ->where('dispatch_id', $dispatchId)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->sauda->id ?? null,
                    'sauda_number' => $item->sauda->sauda_number ?? null,
                ];
            })
            ->filter(fn($item) => $item['id'] !== null) // remove nulls
            ->unique('id') // avoid duplicates
            ->values();

        // Log all results
        Log::info('getSaudasByDispatch ' . $dispatchId, [
            'saudas' => $saudas->toArray()
        ]);
        return response()->json($saudas);
    }

    public function getDispatchBySauda($saudaId)
    {
        $dispatches = DispatchItem::with('dispatch')
            ->where('sauda_id', $saudaId)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->dispatch->id ?? null,
                    'dispatch_number' => $item->dispatch->dispatch_number ?? null,
                ];
            })
            ->filter(fn($item) => $item['id'] !== null) // remove null entries
            ->unique('id') // avoid duplicates
            ->values(); // reindex array

        // Log all results
        Log::info('getDispatchBySauda ' . $saudaId, [
            'dispatches' => $dispatches->toArray()
        ]);

        return response()->json($dispatches);
    }

    public function downloadDispatchPDF($id)
    {
        $dispatch = Dispatch::with([
            'customer',
            'party',
            'warehouse',
            'creator',
            'items.item' => function ($q) {
                $q->withTrashed();
            },
            'items.size' => function ($q) {
                $q->withTrashed();
            }
        ])
            ->find($id);

        if (!$dispatch) {
            return redirect()
                ->route('dispatch.index')
                ->with('error', 'Dispatch data not found.');
        }
        $amountWords = NumberHelper::amountInWords($dispatch->grand_total_amount ?? 0);

        $pdf = Pdf::loadView('pdf.dispatch', compact('dispatch', 'amountWords'))
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => true,
            ])->setPaper('a4', 'portrait')->setWarnings(false);

        // return $pdf->stream('dispatch.pdf');

        return $pdf->download('dispatch.pdf');
    }


    public function getPartyDetails($id)
    {
        try {
            $party = Customer::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $party
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Party not found'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error fetching party details: ' . $e->getMessage(), [
                'party_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong'
            ], 500);
        }
    }

    public function getSelfCustomer($id, $disp_id = null)
    {
        try {
            if ($disp_id) {
                // Agar dispatch ID mile to Dispatch fetch karo
                $customer = Customer::findOrFail($id);
            } else {
                // Create page me hamesha ye path chalega
                $customer = Customer::findOrFail($id);
            }

            if ($customer) {
                return response()->json($customer);
            } else {
                return response()->json(null);
            }
        } catch (\Exception $e) {
            Log::error('Error fetching customer: ' . $e->getMessage());
            return response()->json(['error' => 'Server error'], 500);
        }
    }


    public function get_party_dispatch(Request $request)
    {
        $parties = Dispatch::with('party')
            ->where('customer_id', $request->customer_id)
            ->where('status', 'Approved')
            ->get()
            ->unique('party_id')   // 👈 unique party_id only
            ->values();            // 👈 reindex after filtering

        return response()->json($parties);
    }


    public function get_dispatch_by_customer_party(Request $request)
    {
        $customerId = $request->input('customer_id');
        $partyId = $request->input('party_id');

        $dispatches = Dispatch::where('customer_id', $customerId)
            ->where('party_id', $partyId)
            ->where('status', 'Approved')
            ->get(['id', 'dispatch_number']); // only required columns

        return response()->json($dispatches);
    }

    public function getDispatchByCustomer(Request $request)
    {
        $dispatches = Dispatch::where('customer_id', $request->customer_id)
            ->where('status', 'Approved')
            ->where('party_id', null)
            ->select('id', 'dispatch_number')
            ->get();

        return response()->json($dispatches);
    }



    public function create_approve_individual_dispatch()
    {
        $dispatches = Dispatch::with([
            'creator',
            'customer' => function ($query) {
                $query->withTrashed(); // Include soft-deleted customers
            },
            'warehouse',
            'party',
        ])
            ->orderBy('id', 'desc')
            ->latest('updated_at')
            ->where('status', 'Pending')
            ->get();


        if ($dispatches->isEmpty()) {
            return redirect()
                ->route('sales-order.index')
                ->with('info', 'No Pending Sales Orders To Approve.');
        }
        return view('dispatch.approve_individual_dis', compact('dispatches'));
    }


    public function store_approve_dispatch(Request $request)
    {
        try {

            // ----------------------------------------------------
            // 1️⃣ Validate Selected IDs
            // ----------------------------------------------------
            if (empty($request->selected_ids)) {
                return back()->with('error', 'Please select at least one dispatch To Approve.');
            }

            $dispatchIds = $request->selected_ids;

            // ----------------------------------------------------
            // 2️⃣ Fetch selected dispatches only
            // ----------------------------------------------------
            $dispatches = Dispatch::whereIn('id', $dispatchIds)
                ->where('status', 'Pending')
                ->get();

            if ($dispatches->isEmpty()) {
                return back()->with('info', 'No valid pending dispatches found.');
            }

            // ----------------------------------------------------
            // 3️⃣ Process each dispatch
            // ----------------------------------------------------
            foreach ($dispatches as $dispatch) {

                if (empty($dispatch->grand_total_amount) || $dispatch->grand_total_amount == 0) {
                    return back()->with('error', "Dispatch No: $dispatch->dispatch_number amount cannot be 0");
                }

                $items = DispatchItem::with('item')
                    ->where('dispatch_id', $dispatch->id)
                    ->get();

                // ----------------------------------------------------
                // Check Stock First
                // ----------------------------------------------------
                foreach ($items as $item) {
                    $sauda = Sauda::where('id', $item->sauda_id)->first();
                    // dd($sauda);
                    $stock = Stock::where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->first();

                    if (!$stock) {
                        return back()->with('error', 'Stock record not found.');
                    }

                    $availableQty = $item->warehouse_id == 1 ? $stock->sunil_sponge : $stock->sunil_steel;

                    if ($item->dis_quantity > $availableQty) {
                        return back()->with('error', 'Dispatch quantity exceeds available stock quantity.');
                    }
                    if ($sauda->status == 'Completed' || $sauda->status == 'Closed With Condition') {
                        return back()->with('error', 'This Sauda is already ' . $sauda->status . '. You cannot dispatch more items, but you can delete this dispatch.');
                    }
                }

                // ----------------------------------------------------
                // 4️⃣ Process Final Updates
                // ----------------------------------------------------
                foreach ($items as $item) {
                    $totalDispatched = DispatchItem::where('sauda_id', $item->sauda_id)
                        ->sum('dis_quantity');
                    // dd($totalDispatched);

                    $stock = Stock::where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->first();

                    if (!$stock) {
                        continue; // safety fallback
                    }

                    $total_dis_qty = DispatchItem::where('sauda_id', $item->sauda_id)
                        ->where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->sum('dis_quantity');

                    // dd($total_dis_qty);

                    $sauda_items = SaudaItem::where('sauda_id', $item->sauda_id)
                        ->where('item_id', $item->item_id)
                        ->where('size_id', $item->size_id)
                        ->where('length', $item->length)
                        ->orderBy('id', 'desc')
                        ->get();

                    $currentSaudaItem = $sauda_items->first();
                    $previousSaudaItem = $sauda_items->count() > 1 ? $sauda_items->skip(1)->first() : null;

                    $sauda = Sauda::find($item->sauda_id);

                    Log::info('sauda remaining qty', ['sauda no' => $sauda->sauda_number, 'remaining' => $sauda->remaining, "-" => $item->dis_quantity]);

                    // Update SaudaItem status
                    if ($currentSaudaItem) {
                        if ($total_dis_qty >= $item->sauda_item_quantity) {
                            $currentSaudaItem->status = 'Completed';
                        } else {
                            $currentSaudaItem->status = 'Partial Dispatched';
                            $currentSaudaItem->partial_dispatch = 'Yes';
                        }
                        // $currentSaudaItem->save();
                    }

                    // Update Sauda status
                    if ($sauda) {
                        // if ($totalDispatched >= $item->sauda_quantity) {
                        //     $sauda->status = 'Completed';
                        // } else {
                        $sauda->status = 'Partial Dispatched';
                        // }

                        $remaining_qty = number_format(floatval($sauda->remaining) - floatval($item->dis_quantity), 3, '.', '');
                        // dd($items, $remaining_qty, $sauda->remaining, $sauda->sauda_number, $item->dis_quantity);
                        $sauda->remaining =  $remaining_qty;
                        $sauda->save();
                    }

                    // Update stock quantities
                    if ($item->warehouse_id == 1) {
                        $stock->sunil_sponge -= $item->dis_quantity;
                    } else {
                        $stock->sunil_steel -= $item->dis_quantity;
                    }

                    // Reserved qty update
                    if ($currentSaudaItem) {
                        if ($item->dis_quantity == $currentSaudaItem->remaining) {
                            // Case 1: Equal
                            $stock->reserved_qty -= $item->dis_quantity;
                            $currentSaudaItem->remaining -= $item->dis_quantity;
                        } elseif ($item->dis_quantity > $currentSaudaItem->remaining) {
                            // Case 2: Dispatch more than remaining
                            if ($previousSaudaItem) {
                                $stock->reserved_qty -= $previousSaudaItem->remaining;
                            } else {
                                $stock->reserved_qty -= $currentSaudaItem->remaining;
                            }
                            $newRemaining = $currentSaudaItem->remaining - $item->dis_quantity;
                            $currentSaudaItem->remaining = max(0, $newRemaining); // never negative
                        } else {
                            // Case 3: Dispatch less than remaining
                            $stock->reserved_qty -= $item->dis_quantity;
                            $currentSaudaItem->remaining -= $item->dis_quantity;
                        }
                        $currentSaudaItem->save();
                        // ---- LOG: after update ----
                        Log::info('SaudaItem Remaining Qty AFTER Dispatch', [
                            'sauda_item_id' => $currentSaudaItem->id,
                            'remaining_after' => $currentSaudaItem->remaining,
                            'reserved_qty_after' => $stock->reserved_qty
                        ]);
                    }
                    $stock->save();

                    // if all qty is done then 0 remaining qty of stock that item is not selected in dispatch time
                    if ($sauda) {


                        if ($totalDispatched >= $item->sauda_quantity) {
                            // 1️⃣ — Get all related SaudaItem records with partial dispatch and remaining quantity
                            $item_saudas = SaudaItem::where('sauda_id', $item->sauda_id)
                                ->whereIn('status', ['Approved', 'Partial Dispatched'])
                                ->where('partial_dispatch', 'Yes')
                                ->where('remaining', '!=', 0)
                                ->get();

                            // dd($item_saudas);

                            // 2️⃣ — First, reduce the reserved quantity for matching SaudaItem records
                            foreach ($item_saudas as $saudaItem) {

                                $item_stock = Stock::where('item_id', $saudaItem->item_id)
                                    ->where('size_id', $saudaItem->size_id)
                                    ->where('length', $saudaItem->length)
                                    ->first();
                                // dd($item_stock);

                                if ($item_stock) {
                                    // Prevent negative reserved_qty using max(0, …)
                                    $item_stock->reserved_qty =   $item_stock->reserved_qty - $saudaItem->remaining;
                                    // dd($item_stock);
                                    $item_stock->save();
                                }
                            }
                        }



                        $saudasItems_details = SaudaItem::where('sauda_id', $item->sauda_id)
                            ->whereIn('status', ['Approved', 'Partial Dispatched']) // ✅ fix typo
                            ->where('remaining', '!=', 0)
                            ->get();
                        // dd($saudasItems_details);

                        foreach ($saudasItems_details as $details) {
                            if ($totalDispatched >= $item->sauda_quantity) {
                                $details->status = 'Completed';
                            } else {
                                $details->status = 'Partial Dispatched';
                            }
                            $details->save();
                        }
                    }

                    // Update SaudaItem status
                    // if ($currentSaudaItem) {
                    //     $currentSaudaItem->partial_dispatch = 'No';
                    //     $currentSaudaItem->save();
                    // }



                    $item->status = 'Dispatched';
                    $item->save();

                    // ✅ Record stock transaction
                    StockTransactionService::record([
                        'user_id'      => $dispatch->created_by,
                        'warehouse_id' => $dispatch->warehouse_id,
                        'customer_id'  => $dispatch->customer_id,
                        'refrence_id'  => $dispatch->id,
                        'item_id'      => $item->item_id ?? null,
                        'size_id'      => $item->size_id ?? null,
                        'length'       => $item->length ?? null,
                        'quantity'     => $item->dis_quantity ?? null,
                        'remark'       => $item->remark_item,
                        'type'         => 'Dispatched',
                        'operation'    => 'Subtraction',
                    ]);
                }

                // Final dispatch approval
                $dispatch->status = 'Approved';
                $dispatch->save();
            }

            return redirect()
                ->route('dispatch.index')
                ->with('success', 'Selected dispatches approved successfully.');
        } catch (\Exception $e) {

            // Log Full Error Detail
            Log::error('Error while approving dispatch', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
                'trace'   => $e->getTraceAsString()
            ]);


            return redirect()
                ->back()
                ->with('error', 'Something went wrong while approving inovice.');
        }
    }
}

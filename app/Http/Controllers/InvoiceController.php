<?php

namespace App\Http\Controllers;

use App\Helpers\NumberHelper;
use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\DispatchItem;
use App\Models\Invoice;
use App\Models\InvoiceAttachment;
use App\Models\Sauda;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InvoiceController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Invoice-Index', ['only' => ['index']]);
        $this->middleware('permission:Invoice-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Invoice-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Invoice-Delete', ['only' => ['destroy']]);
        $this->middleware('permission:Invoice-View', ['only' => ['show']]);
        $this->middleware('permission:Invoice-Approve', ['only' => ['approve']]);
        $this->middleware('permission:Invoice-Change-Status', ['only' => ['updateInvoiceStatus']]);
        $this->middleware('permission:Invoice-Approve-All', ['only' => ['approve_all_invoices']]);
    }

    public function index()
    {
        try {
            $invoices = Invoice::latest('updated_at')->get();

            // Get all invoice dispatch IDs
            $invoiceDispatchIds = Invoice::pluck('dispatch_id')->toArray();

            // Load customers with only those dispatch records
            // which are approved and not present in invoice
            $customers = Customer::latest('updated_at')
                ->with(['dispatch' => function ($q) use ($invoiceDispatchIds) {
                    $q->where('status', 'Approved')
                        ->whereNotIn('id', $invoiceDispatchIds);
                }])
                ->get();


            // dd($customers);

            return view('invoices.index', compact('invoices', 'customers'));
        } catch (\Exception $e) {
            Log::error('Invoice Index Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to load invoices.');
        }
    }


    public function create(Request $req)
    {
        // dd($req->all());

        try {
            // dd($req->all());
            // ✅ Step 1: Validate required params
            if (!$req->filled('dispatch_id') || !$req->filled('customer_id')) {
                return back()->with('error', 'Missing required parameters: Dispatch or Customer.');
            }

            // ✅ Step 2: Fetch Dispatch (with warehouse)
            $dispatch = Dispatch::with('warehouse', 'party', 'consignee', 'customer')->find($req->dispatch_id);
            if (!$dispatch) {
                return back()->with('error', 'Dispatch record not found.');
            }

            $invoice = Invoice::where('dispatch_id', $req->dispatch_id)->first();

            if ($invoice) {
                return back()->with('error', 'Invoice already exists for this dispatch.');
            }


            // ✅ Step 3: Fetch dispatch items
            $dispatch_items = DispatchItem::where('dispatch_id', $dispatch->id)
                ->pluck('sauda_id')
                ->toArray();

            if (empty($dispatch_items)) {
                return back()->with('error', 'No items found for this dispatch.');
            }

            // ✅ Step 4: Fetch related Sauda numbers
            $sauda = Sauda::where('id', $dispatch_items[0])
                ->first();
            // dd($sauda);

            $saudas = Sauda::whereIn('id', $dispatch->sauda_id)
                ->pluck('sauda_number')
                ->toArray();


            // ✅ Step 5: Fetch customer (including soft deleted)
            $customer = Customer::withTrashed()->find($req->customer_id);

            if (!$customer) {
                return back()->with('error', 'Customer record not found.');
            }

            // ✅ Step 6: Return the view
            return view('invoices.create', compact('dispatch', 'customer', 'sauda', 'saudas'));
        } catch (\Exception $e) {
            Log::error('Invoice Create Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Something went wrong while opening the create form.');
        }
    }


    public function store(Request $request)
    {
        // 🔹 Validation alag rakha hai (Laravel khud error handle karega)
        $request->validate([
            'invoice_number'     => 'required|unique:invoices,invoice_number',
            'date'               => 'required|date',
            'quantity'           => 'required|numeric',
            'amount'             => 'required|numeric',
            'due_date'           => 'required|date',
            'payment_type'       => 'nullable|in:Next Day,Advanced,Loading Payment,Other',
            'other_payment_type' => 'nullable|string|max:255',
            'remark'             => 'nullable|string',
            'invoice_name'       => 'nullable|string|max:255',
            'invoice_address'    => 'nullable|string',
            'invoice_state'      => 'nullable|string|max:255',
            'invoice_city'       => 'nullable|string|max:255',
            'invoice_pincode'    => 'nullable|string|max:20',
            'party_name'         => 'nullable|string|max:255',
            'broker'             => 'nullable|string|max:10',
            'broker_name'        => 'nullable|string|max:255',
        ]);

        try {
            // ✅ Save Invoice
            $invoice = Invoice::create([
                'customer_id'        => $request->customer_id,
                'dispatch_id'        => $request->dispatch_id,

                'invoice_number'     => $request->invoice_number,
                'date'               => $request->date,
                'quantity'           => $request->quantity,
                'amount'             => $request->amount,
                'balance'            => $request->amount,
                'due_date'           => $request->due_date,
                'payment_type'       => $request->payment_type,
                'other_payment_type' => $request->other_payment_type,
                'term_day'           => $request->term_day,
                'remark'             => $request->remark,

                'invoice_name'       => $request->invoice_name,
                'invoice_address'    => $request->invoice_address,
                'invoice_state'      => $request->invoice_state,
                'invoice_city'       => $request->invoice_city,
                'invoice_pincode'    => $request->invoice_pincode,

                'party_name'         => $request->party_name,
                'broker'             => $request->broker,
                'broker_name'        => $request->broker_name,
            ]);

            // ✅ Save Attachments
            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $index => $file) {
                    if ($file) {
                        $originalName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('uploads/invoice_attachments', $originalName, 'public');

                        InvoiceAttachment::create([
                            'invoice_id'   => $invoice->id,
                            'file_path'    => $filePath,
                            'file_name'    => $originalName,
                            'atch_remarks' => $request->atch_remarks[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('invoice.index')
                ->with('success', 'Invoice created successfully.');
        } catch (\Exception $e) {
            Log::error('Invoice Store Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to create invoice.')->withInput();
        }
    }



    public function show($id)
    {
        try {
            $invoice = Invoice::with(['customer', 'dispatch.warehouse'])->findOrFail($id);

            $selected_images = InvoiceAttachment::where('invoice_id', $id)->get();

            // dispatch & sauda relations
            $dispatch = Dispatch::with('warehouse')->findOrFail($invoice->dispatch_id);

            $dispatch_items = DispatchItem::where('dispatch_id', $dispatch->id)
                ->pluck('sauda_id')
                ->toArray();

            $sauda_numbers = Sauda::whereIn('id', $dispatch_items)
                ->pluck('sauda_number')
                ->toArray();

            $customer = Customer::withTrashed()->findOrFail($invoice->customer_id);

            return view('invoices.show', compact(
                'invoice',
                'selected_images',
                'dispatch',
                'sauda_numbers',
                'customer'
            ));
        } catch (\Exception $e) {
            Log::error('Invoice Show Error: ' . $e->getMessage());
            return back()->with('error', 'Invoice not found.');
        }
    }


    public function edit($id)
    {
        try {
            $invoice = Invoice::findOrFail($id);
            $selected_images = InvoiceAttachment::where('invoice_id', $id)->get();

            $dispatch = Dispatch::with('warehouse')->findOrFail($invoice->dispatch_id);

            $dispatch_items = DispatchItem::where('dispatch_id', $dispatch->id)
                ->pluck('sauda_id')
                ->toArray();

            $sauda_numbers = Sauda::whereIn('id', $dispatch_items)
                ->pluck('sauda_number')
                ->toArray();

            $saudas = Sauda::whereIn('id', $dispatch->sauda_id)
                ->pluck('sauda_number')
                ->toArray();

            $customer = Customer::withTrashed()->findOrFail($invoice->customer_id);

            return view('invoices.edit', compact(
                'invoice',
                'dispatch',
                'customer',
                'sauda_numbers',
                'saudas',
                'selected_images'
            ));
        } catch (\Exception $e) {
            Log::error('Invoice Edit Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to open edit form.');
        }
    }

    public function update(Request $request, $id)
    {
        // dd($request);
        // 🔹 Step 1: Validation outside try–catch
        $validated = $request->validate([
            'invoice_number'     => 'required|unique:invoices,invoice_number,' . $id,
            'date'               => 'required|date',
            'quantity'           => 'required|numeric',
            'amount'             => 'required|numeric',
            'due_date'           => 'required|date',
            'payment_type'       => 'nullable|in:Next Day,Advanced,Loading Payment,Other',
            'other_payment_type' => 'nullable|string|max:255',
            'term_day'           => 'nullable|string|max:255',
            'remark'             => 'nullable|string',
            'invoice_name'       => 'nullable|string|max:255',
            'invoice_address'    => 'nullable|string',
            'invoice_state'      => 'nullable|string|max:255',
            'invoice_city'       => 'nullable|string|max:255',
            'invoice_pincode'    => 'nullable|string|max:20',
            'party_name'         => 'nullable|string|max:255',
            'broker'             => 'nullable|string|max:255',
            'broker_name'        => 'nullable|string|max:255',
        ]);

        try {
            $invoice = Invoice::findOrFail($id);
            $invoice['balance'] =  $request->amount;

            // ✅ Update Invoice

            $invoice->update($validated);

            $attachment_data = InvoiceAttachment::where('invoice_id', $id)->get();

            // Extract IDs from the database attachments
            $AttachmentIds = [];
            foreach ($attachment_data as $Attachment_d) {
                $AttachmentIds[] = $Attachment_d->id;
            }
            // dd($AttachmentIds);
            // Extract the requested attachment IDs from the request
            if ($request->invoice_id != null) {
                // dd('hii1111');
                $req_AttachmentIds = [];
                foreach ($request->invoice_id as $key => $Attachment_id) {
                    $req_AttachmentIds[] = $Attachment_id;
                }

                // Find the IDs that are in the database but NOT in the request
                $idsToDelete = array_diff($AttachmentIds, $req_AttachmentIds);
                // dd($idsToDelete);
                // Delete the unmatched IDs from the database
                if (!empty($idsToDelete)) {
                    InvoiceAttachment::where('invoice_id', $id)
                        ->whereIn('id', $idsToDelete)
                        ->delete();
                }
            } else {
                // dd('hii222');
                if (!empty($AttachmentIds)) {
                    InvoiceAttachment::where('invoice_id', $id)
                        ->whereIn('id', $AttachmentIds)
                        ->delete();
                }
            }
            // dd($request->enq_file_attachment, $request->attachment);


            if ($request->hasFile('attachment')) {
                // Get the IDs of attachments that should NOT be deleted
                $excludeAttachmentIds = [];
                if (isset($request->invoice_id)) {
                    // Create an array to store the IDs to exclude from deletion
                    $excludeAttachmentIds = [];

                    foreach ($request->attachment as $key => $fileAttachment) {
                        // Check if the attachment ID exists at this index to avoid undefined index error
                        if (isset($request->invoice_id[$key]) && $fileAttachment === null) {
                            // If file attachment is null, add the corresponding attachment ID to exclude
                            $excludeAttachmentIds[] = $request->invoice_id[$key];
                        }
                    }

                    // Delete previous attachments for the enquiry, except the ones that are excluded
                    if (!empty($excludeAttachmentIds)) {
                        InvoiceAttachment::where('invoice_id', $id)
                            ->whereNotIn('id', $excludeAttachmentIds) // Exclude these IDs from deletion
                            ->delete();
                    }
                } else {
                    // If no invoice_id is present and $AttachmentIds is not empty, delete the attachments
                    if (!empty($AttachmentIds)) {
                        InvoiceAttachment::where('invoice_id', $id)
                            ->whereIn('id', $AttachmentIds)
                            ->delete();
                    }
                }

                // Loop through each file and save individually 

                foreach ($request->file('attachment') as $key => $file) {

                    // Generate unique file name
                    $fileName = $file->getClientOriginalName();
                    // Move file to the desired location
                    $filePath = $file->storeAs('uploads/invoice_attachments', $fileName, 'public');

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
                    $Attachment = new InvoiceAttachment();
                    $Attachment->invoice_id = $id;

                    // Check if the file attachment array has this key
                    $Attachment->file_path = $filePath; // Save new file path


                    // Ensure the remarks array has the corresponding key
                    if (isset($request->atch_remarks[$key])) {
                        $Attachment->atch_remarks = $request->atch_remarks[$key];
                    } else {
                        $Attachment->atch_remarks = ''; // Or handle the missing remark case appropriately
                    }
                    $Attachment->file_name = $finalName[$key]; // Or handle the missing remark case appropriately

                    $Attachment->save();
                }
            }
            return redirect()->route('invoice.index')
                ->with('success', 'Invoice updated successfully.');
        } catch (\Exception $e) {
            Log::error('Invoice Update Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to update invoice.')->withInput();
        }
    }

    public function destroy($id)
    {
        try {
            $invoice = Invoice::findOrFail($id);

            // Delete all attachments linked with this invoice
            InvoiceAttachment::where('invoice_id', $invoice->id)->delete();

            // Delete invoice
            $invoice->delete();

            return redirect()->route('invoice.index')
                ->with('success', 'Invoice deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Invoice Delete Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to delete invoice.');
        }
    }

    public function downloadInvoicePDF($id)
    {
        $invoice = Invoice::with('customer', 'dispatch')
            ->find($id);

        if (!$invoice) {
            return redirect()
                ->route('invoice.index')
                ->with('error', 'Invoice data not found.');
        }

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
            ->find($invoice->dispatch_id);

        if (!$dispatch) {
            return redirect()
                ->route('invoice.index')
                ->with('error', 'Dispatch data not found.');
        }
        $amountWords = NumberHelper::amountInWords($dispatch->grand_total_amount ?? 0);
        // $amountWords = NumberHelper::amountInWords($invoice->grand_total_amount ?? 0);

        $pdf = Pdf::loadView('pdf.invoice', compact('invoice', 'dispatch', 'amountWords'))
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => true,
            ])->setPaper('a4', 'portrait')->setWarnings(false);

        return $pdf->stream('invoice.pdf');

        // return $pdf->download('invoice.pdf');
    }

    public function approve($id)
    {
        try {
            DB::transaction(function () use ($id) {

                $item = Invoice::findOrFail($id);

                // Approve main invoice
                $item->update(['status' => 'Approved']);
            });

            return redirect()
                ->route('invoice.index')
                ->with('success', 'Invoice approved successfully.');
        } catch (\Exception $e) {
            // Log Full Error Detail
            Log::error('Error while approving dispatch', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
                'trace'   => $e->getTraceAsString()
            ]);

            // User Friendly Message
            return redirect()
                ->back()
                ->with('error', 'Something went wrong while approving inovice.');
        }
    }
    public function approve_all_invoices()
    {
        try {

            $invoices = Invoice::where('status', 'Pending')->get();

            if ($invoices->isEmpty()) {
                return redirect()
                    ->route('invoice.index')
                    ->with('info', 'No Pending Invoices To Approve.');
            }

            foreach ($invoices as $invoice) {
                // Approve each invoice
                $invoice->update(['status' => 'Approved']);
            }

            return redirect()
                ->route('invoice.index')
                ->with('success', 'Invoices approved successfully.');
        } catch (\Exception $e) {

            // Log Full Error Detail
            Log::error('Error while approving inovice', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
                'trace'   => $e->getTraceAsString()
            ]);

            // User Friendly Message
            return redirect()
                ->back()
                ->with('error', 'Something went wrong while approving inovice.');
        }
    }

    public function updateInvoiceStatus(Request $request, $id)
    {
        // dd($id);
        $request->validate([
            'status' => 'required|string',
            'status_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($id);

        $invoice->status = $request->status;
        $invoice->status_changed_date = $request->status_date;
        $invoice->status_changed_remark = $request->remarks;
        $invoice->save();

        return redirect()->route('invoice.index')
            ->with('success', 'Invoice status updated successfully.');
    }



    public function create_approve()
    {
        $invoices = Invoice::latest('updated_at')->where('status', 'Pending')->get();

        if ($invoices->isEmpty()) {
            return redirect()
                ->route('invoice.index')
                ->with('info', 'No Pending Invocies To Approve.');
        }

        return view('invoices.approve_individual_invoice', compact('invoices'));
    }

    public function store_approve_invoice(Request $request)
    {
        try {

            // ----------------------------
            // 1️⃣ Validate Selected IDs
            // ----------------------------
            if (empty($request->selected_ids)) {
                return redirect()
                    ->back()
                    ->with('error', 'Please select at least one invoice To Approve.');
            }

            $invoiceIds = $request->selected_ids;

            // ----------------------------
            // 2️⃣ Fetch selected invoices only
            // ----------------------------
            $invoices = Invoice::whereIn('id', $invoiceIds)
                ->where('status', 'Pending')
                ->get();

            if ($invoices->isEmpty()) {
                return redirect()
                    ->route('invoice.index')
                    ->with('info', 'No pending invoices found for approval.');
            }

            // ----------------------------
            // 3️⃣ Approve all selected invoices
            // ----------------------------
            foreach ($invoices as $invoice) {
                $invoice->update(['status' => 'Approved']);
            }

            return redirect()
                ->route('invoice.index')
                ->with('success', 'Selected invoices approved successfully.');
        } catch (\Exception $e) {

            // Save error in logs
            Log::error('Error while approving invoice', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile()
            ]);

            // User friendly message
            return redirect()
                ->back()
                ->with('error', 'Something went wrong while approving invoice.');
        }
    }
}

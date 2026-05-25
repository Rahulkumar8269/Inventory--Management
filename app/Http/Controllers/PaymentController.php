<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\DispatchItem;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAttachment;
use App\Models\Sauda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Payment-Index', ['only' => ['index']]);
        $this->middleware('permission:Payment-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Payment-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Payment-Delete', ['only' => ['destroy']]);
        $this->middleware('permission:Payment-View', ['only' => ['show']]);
        $this->middleware('permission:Payment-Approve', ['only' => ['approve']]);
        $this->middleware('permission:Payment-Approve-All', ['only' => ['approve_all_payments']]);
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            $payments = Payment::with('invoice.dispatch')->latest('updated_at')->get();

            // Load invoices with (Approved only)
            $invoices = Invoice::where('balance', '<>', 0)
                ->whereIn('status', ['Approved', 'Partial Received'])
                ->latest('updated_at')
                ->get();

            // dd($payments);
            return view('payments.index', compact('payments', 'invoices'));
        } catch (\Exception $e) {
            Log::error('Invoice Index Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to load invoices.');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $req)
    {

        try {
            $invoice = Invoice::findOrFail($req->invoice_id);
            // dd($invoice);
            $dispatch = Dispatch::with('warehouse')->findOrFail($invoice->dispatch_id);

            $dispatch_items = DispatchItem::where('dispatch_id', $dispatch->id)
                ->pluck('sauda_id')
                ->toArray();

            $sauda_numbers = Sauda::whereIn('id', $dispatch_items)
                ->pluck('sauda_number')
                ->toArray();

            $customer = Customer::withTrashed()->findOrFail($invoice->customer_id);

            return view('payments.create', compact(
                'invoice',
                'dispatch',
                'sauda_numbers',
                'customer'
            ));
        } catch (\Exception $e) {
            Log::error('Payment  Create Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to open create form.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        // ✅ Validation
        $validated = $request->validate([
            'invoice_id'    => 'required|exists:invoices,id',
            'date'          => 'required|date',
            'amount'        => 'required|numeric|min:0',
            'payment_mode'  => 'required|in:Cash,UPI,Cheque,RTGS,NEFT,Other',
            'ref_no'        => 'nullable|string|max:255',
            'remark'        => 'nullable|string|max:500',
        ]);

        try {
            if (empty($validated['amount']) || $validated['amount'] == 0) {
                return back()
                    ->withInput()
                    ->with('error', 'Payment amount cannot be zero. Please enter a valid amount.');
            }

            // 🔹 Fetch Invoice
            $invoice = Invoice::findOrFail($validated['invoice_id']);
            // dd($invoice);
            // 🔹 Check if payment > balance
            if ($validated['amount'] > $invoice->balance) {
                return back()->with('error', 'Payment amount cannot exceed balance amount.')
                    ->withInput();
            }



            // ✅ Generate Unique Payment Number (Date Based)

            // ✅ Use request date (not now)
            $inputDate = Carbon::parse($validated['date']);
            $today     = $inputDate->format('Y-m-d'); // Example: 2025-08-10
            $day       = $inputDate->format('d');     // 10
            $month     = $inputDate->format('M');     // Aug
            $year      = $inputDate->format('Y');     // 2025

            // 🔹 Last payment for that input date
            $last = Payment::whereDate('date', $today)   // 👈 payment table me "date" column use karo
                ->latest('id')
                ->first();

            // 🔹 Serial number increment
            $next_serial = $last
                ? str_pad(((int) substr($last->payment_number, -3)) + 1, 3, '0', STR_PAD_LEFT)
                : '001';

            // Final number format
            $payment_number = "PAY_{$day}{$month}{$year}_{$next_serial}";
            // dd($payment_number);

            // dd($payment_number);
            // 🔹 Save Payment
            $payment = Payment::create([
                'payment_number' => $payment_number,
                'invoice_id'   => $invoice->id,
                'date'         => $validated['date'],
                'amount'       => $validated['amount'],
                'payment_mode' => $validated['payment_mode'],
                'ref_no'       => $validated['ref_no'] ?? null,
                'remark'       => $validated['remark'] ?? null,
            ]);

            // ✅ Save Attachments
            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $index => $file) {
                    if ($file) {
                        $originalName = time() . '_' . $file->getClientOriginalName();
                        $filePath = $file->storeAs('uploads/payment_attachments', $originalName, 'public');

                        PaymentAttachment::create([
                            'payment_id'   => $payment->id,
                            'file_path'    => $filePath,
                            'file_name'    => $originalName,
                            'atch_remarks' => $request->atch_remarks[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('payment.index')
                ->with('success', 'Payment added successfully.');
        } catch (\Exception $e) {
            Log::error('Payment Store Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to save payment.')->withInput();
        }
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // dd($id);
        try {
            $payment = Payment::with(['invoice'])->findOrFail($id);

            $selected_images = PaymentAttachment::where('payment_id', $payment->id)->get();
            // dd($selected_images);

            // dispatch & sauda relations
            $dispatch = Dispatch::with('warehouse')->findOrFail($payment->invoice->dispatch_id);

            $dispatch_items = DispatchItem::where('dispatch_id', $dispatch->id)
                ->pluck('sauda_id')
                ->toArray();

            $sauda_numbers = Sauda::whereIn('id', $dispatch_items)
                ->pluck('sauda_number')
                ->toArray();

            $customer = Customer::withTrashed()->findOrFail($payment->invoice->customer_id);
            // dd($customer);

            return view('payments.show', compact(
                'payment',
                'selected_images',
                // 'dispatch',
                'sauda_numbers',
                'customer'
            ));
        } catch (\Exception $e) {
            Log::error('Invoice Show Error: ' . $e->getMessage());
            return back()->with('error', 'Invoice not found.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            // 🔹 Fetch Payment
            $payment = Payment::findOrFail($id);

            // 🔹 Fetch Invoice
            $invoice = Invoice::findOrFail($payment->invoice_id);

            // 🔹 Fetch Dispatch with Warehouse
            $dispatch = Dispatch::with('warehouse')->findOrFail($invoice->dispatch_id);

            // 🔹 Fetch Customer (even if soft deleted)
            $customer = Customer::withTrashed()->findOrFail($invoice->customer_id);

            $dispatch_items = DispatchItem::where('dispatch_id', $dispatch->id)
                ->pluck('sauda_id')
                ->toArray();
            // 🔹 Fetch Attachments
            $selected_images = PaymentAttachment::where('payment_id', $id)->get();

            $sauda_numbers = Sauda::whereIn('id', $dispatch_items)
                ->pluck('sauda_number')
                ->toArray();

            return view('payments.edit', compact(
                'payment',          // <-- Added for form binding
                'invoice',
                'dispatch',
                'sauda_numbers',
                'customer',
                'selected_images'
            ));
        } catch (\Exception $e) {
            Log::error('Payment Edit Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to open edit form.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // dd($request);
        // ✅ Validation
        $validated = $request->validate([
            'date'          => 'required|date',
            'amount'        => 'required|numeric|min:0',
            'payment_mode'  => 'required|in:Cash,UPI,Cheque,RTGS,NEFT,Other',
            'ref_no'        => 'nullable|string|max:255',
            'remark'        => 'nullable|string|max:500',
        ]);

        try {
            if (empty($validated['amount']) || $validated['amount'] == 0) {
                return back()
                    ->withInput()
                    ->with('error', 'Payment amount cannot be zero. Please enter a valid amount.');
            }
            // 🔹 Fetch Invoice
            $invoice = Invoice::findOrFail($request->input('invoice_id'));
            // dd($invoice);
            // 🔹 Check if payment > balance
            if ($validated['amount'] > $invoice->balance) {
                return back()->with('error', 'Payment amount cannot exceed balance amount.')
                    ->withInput();
            }

            // 🔹 Fetch Payment
            $payment = Payment::findOrFail($id);

            // 🔹 Update Payment
            $payment->update([
                'date'         => $validated['date'],
                'amount'       => $validated['amount'],
                'payment_mode' => $validated['payment_mode'],
                'ref_no'       => $validated['ref_no'] ?? null,
                'remark'       => $validated['remark'] ?? null,
            ]);


            $attachment_data = PaymentAttachment::where('payment_id', $id)->get();

            // Extract IDs from the database attachments
            $AttachmentIds = [];
            foreach ($attachment_data as $Attachment_d) {
                $AttachmentIds[] = $Attachment_d->id;
            }
            // dd($AttachmentIds);
            // Extract the requested attachment IDs from the request
            if ($request->payment_id != null) {
                // dd('hii1111');
                $req_AttachmentIds = [];
                foreach ($request->payment_id as $key => $Attachment_id) {
                    $req_AttachmentIds[] = $Attachment_id;
                }

                // Find the IDs that are in the database but NOT in the request
                $idsToDelete = array_diff($AttachmentIds, $req_AttachmentIds);
                // dd($idsToDelete);
                // Delete the unmatched IDs from the database
                if (!empty($idsToDelete)) {
                    PaymentAttachment::where('payment_id', $id)
                        ->whereIn('id', $idsToDelete)
                        ->delete();
                }
            } else {
                // dd('hii222');
                if (!empty($AttachmentIds)) {
                    PaymentAttachment::where('payment_id', $id)
                        ->whereIn('id', $AttachmentIds)
                        ->delete();
                }
            }
            // dd($request->enq_file_attachment, $request->attachment);


            if ($request->hasFile('attachment')) {
                // Get the IDs of attachments that should NOT be deleted
                $excludeAttachmentIds = [];
                if (isset($request->payment_id)) {
                    // Create an array to store the IDs to exclude from deletion
                    $excludeAttachmentIds = [];

                    foreach ($request->attachment as $key => $fileAttachment) {
                        // Check if the attachment ID exists at this index to avoid undefined index error
                        if (isset($request->payment_id[$key]) && $fileAttachment === null) {
                            // If file attachment is null, add the corresponding attachment ID to exclude
                            $excludeAttachmentIds[] = $request->payment_id[$key];
                        }
                    }

                    // Delete previous attachments for the enquiry, except the ones that are excluded
                    if (!empty($excludeAttachmentIds)) {
                        PaymentAttachment::where('payment_id', $id)
                            ->whereNotIn('id', $excludeAttachmentIds) // Exclude these IDs from deletion
                            ->delete();
                    }
                } else {
                    // If no payment_id is present and $AttachmentIds is not empty, delete the attachments
                    if (!empty($AttachmentIds)) {
                        PaymentAttachment::where('payment_id', $id)
                            ->whereIn('id', $AttachmentIds)
                            ->delete();
                    }
                }

                // Loop through each file and save individually 

                foreach ($request->file('attachment') as $key => $file) {

                    // Generate unique file name
                    $fileName = $file->getClientOriginalName();
                    // Move file to the desired location
                    $filePath = $file->storeAs('uploads/payment_attachments', $fileName, 'public');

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
                    $Attachment = new PaymentAttachment();
                    $Attachment->payment_id = $id;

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


            return redirect()->route('payment.index')
                ->with('success', 'Payment updated successfully.');
        } catch (\Exception $e) {
            Log::error('Payment Update Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to update payment.')->withInput();
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            // 🔹 Find Payment
            $payment = Payment::findOrFail($id);

            // 🔹 Delete Attachments (DB + Files)
            PaymentAttachment::where('payment_id', $id)->delete();

            // 🔹 Delete Payment
            $payment->delete();

            return redirect()->route('payment.index')
                ->with('success', 'Payment deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Payment Delete Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to delete payment.');
        }
    }

    public function approve($id)
    {
        try {
            $payment = Payment::findOrFail($id);

            if ($payment->amount === "0.00") {
                return back()->with('error', 'Cannot approve a payment with amount 0.00.');
            }

            // DB::transaction(function () use ($payment) {

            $invoiceId = $payment->invoice_id;

            $invoice = Invoice::findOrFail($invoiceId);

            if ($invoice->status === "Dispute" || $invoice->status === "Closed") {
                return back()->with('error', 'This payment cannot be approved because Invoice is ' . $invoice->status . '.');
            }

            // dd($invoice);
            $invoiceBalancedAmt = $invoice->balance;

            if ($invoiceBalancedAmt < $payment->amount) {
                throw new \Exception('Payment amount exceeds invoice balance.');
            }

            $balanceAmt = $invoiceBalancedAmt - $payment->amount;


            $invoice->update(['balance' => $balanceAmt]);
            $payment->update(['status' => 'Approved']);
            // });

            return redirect()
                ->route('payment.index')
                ->with('success', 'Payment approved successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error approving item: ' . $e->getMessage());
        }
    }

    public function approve_all_payments()
    {
        try {
            $payments = Payment::where('status', 'Pending')->get();

            if ($payments->isEmpty()) {
                return redirect()
                    ->route('payment.index')
                    ->with('info', 'No Pending Payments To Approve.');
            }

            $errors = [];

            foreach ($payments as $payment) {

                $invoice = Invoice::find($payment->invoice_id);

                if (!$invoice) {
                    $errors[] = "Invoice ID {$payment->invoice_id} not found.";
                    continue;
                }

                if ($invoice->status === "Dispute" || $invoice->status === "Closed") {
                    $errors[] = "Invoice No: {$invoice->invoice_number} is {$invoice->status}.";
                    continue;
                }

                $totalPaidAmount = Payment::where('invoice_id', $invoice->id)
                    ->where('status', 'Pending')
                    ->sum('amount');

                if ($invoice->balance < $totalPaidAmount) {
                    $errors[] = "Invoice No: {$invoice->invoice_number} — Payment amount exceeds balance.";
                    continue;
                }
            }

            if (!empty($errors)) {
                return back()->with('errors_list', $errors);
            }

            // dd('hiii');

            foreach ($payments as $payment) {

                if ($payment->amount === "0.00") {
                    return back()->with('error', 'Cannot approve a payment with amount 0.00.');
                }

                // DB::transaction(function () use ($payment) {

                $invoiceId = $payment->invoice_id;

                $invoice = Invoice::findOrFail($invoiceId);

                // dd($invoice);
                $invoiceBalancedAmt = $invoice->balance;

                $balanceAmt = $invoiceBalancedAmt - $payment->amount;


                $invoice->update(['balance' => $balanceAmt]);
                $payment->update(['status' => 'Approved']);
            }

            return redirect()
                ->route('payment.index')
                ->with('success', 'Payments approved successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error approving item: ' . $e->getMessage());
        }
    }

    public function create_approve()
    {
        $payments = Payment::with('invoice.dispatch')->where('status', 'Pending')->latest('updated_at')->get();

        if ($payments->isEmpty()) {
            return redirect()
                ->route('payment.index')
                ->with('info', 'No Pending Payment To Approve.');
        }

        return view('payments.approve_individual_payment', compact('payments'));
    }

    public function store_approve_payments(Request $request)
    {
        try {

            // 1️⃣ Validate Selected IDs
            if (empty($request->selected_ids)) {
                return back()->with('error', 'Please select at least one payment To Approve.');
            }

            $paymentIds = $request->selected_ids;

            // 2️⃣ Fetch Selected Pending Payments
            $payments = Payment::whereIn('id', $paymentIds)
                ->where('status', 'Pending')
                ->get();

            if ($payments->isEmpty()) {
                return redirect()->route('payment.index')
                    ->with('info', 'No pending payments found for approval.');
            }

            $errors = [];

            // 3️⃣ Validate Each Payment
            foreach ($payments as $payment) {

                $invoice = Invoice::find($payment->invoice_id);

                if (!$invoice) {
                    $errors[] = "Invoice ID {$payment->invoice_id} not found.";
                    continue;
                }

                if (in_array($invoice->status, ["Dispute", "Closed"])) {
                    $errors[] = "Invoice No: {$invoice->invoice_number} is {$invoice->status}.";
                    continue;
                }

                // Check pending payments sum
                $totalPendingPayment = Payment::where('invoice_id', $invoice->id)
                    ->where('status', 'Pending')
                    ->sum('amount');

                if ($invoice->balance < $totalPendingPayment) {
                    $errors[] = "Invoice No: {$invoice->invoice_number} — Payment amount exceeds balance.";
                    continue;
                }
            }

            if (!empty($errors)) {
                return back()->with('errors_list', $errors);
            }

            // 4️⃣ Approve All Selected Payments
            foreach ($payments as $payment) {

                if ($payment->amount == 0) {
                    return back()->with('error', 'Cannot approve a payment with amount 0.00.');
                }

                $invoice = Invoice::find($payment->invoice_id);

                $newBalance = $invoice->balance - $payment->amount;

                $invoice->update(['balance' => $newBalance]);
                $payment->update(['status' => 'Approved']);
            }

            return redirect()->route('payment.index')
                ->with('success', 'Payments approved successfully.');
        } catch (\Exception $e) {

            Log::error("Error approving payment", [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with('error', 'Something went wrong while approving payments.');
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Helpers\NumberHelper;
use App\Models\CompanySetting;
use App\Models\Sauda;
use App\Models\Customer;
use App\Models\Dispatch;
use App\Models\DispatchItem;
use App\Models\ItemName;
use App\Models\ItemSize;
use App\Models\SaudaAttachment;
use App\Models\SaudaGroup;
use App\Models\SaudaItem;
use App\Models\SaudaUpdatedReason;
use App\Models\Stock;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SaudaController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Sales-Order-Index', ['only' => ['index']]);
        $this->middleware('permission:Sales-Order-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Sales-Order-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Sales-Order-Delete', ['only' => ['destroy']]);
        $this->middleware('permission:Sales-Order-View', ['only' => ['show']]);
        $this->middleware('permission:Sales-Order-Approve', ['only' => ['approve']]);
        $this->middleware('permission:Sales-Order-Apporve-All', ['only' => ['approved_all_so']]);
        $this->middleware('permission:Sales-Order-Change-Status', ['only' => ['change_status']]);
    }

    public function index()
    {
        $saudas = Sauda::with([
            'groups',
            'items',
            'creator',
            'customer' => function ($query) {
                $query->withTrashed(); // Include soft-deleted customers
            },
            'dispatch_item' => function ($q) {
                $q->where('status', 'dispatched');
            },
        ])
            ->withSum(['dispatch_item as total_dispatched_qty' => function ($q) {
                $q->where('status', 'dispatched');
            }], 'dis_quantity')
            ->latest('updated_at')
            ->whereIn('status', ['Pending', 'Approved', 'Partial Dispatched'])
            ->get();
        $customers = Customer::latest('updated_at')->get();
        $users = User::where('user_type', 'web')->latest('updated_at')->get();
        // dd($saudas );

        return view('sauda.index', compact('saudas', 'customers', 'users'));
    }

    public function create(Request $req)
    {
        $users = User::where('user_type', 'web')->latest('updated_at')->get();

        $customer = Customer::withTrashed()->where('id', $req->customer_id)->first();

        $itemNames = ItemName::all();
        $company_setting = CompanySetting::first();
        return view('sauda.create', compact('users', 'customer', 'itemNames', 'company_setting'));
    }

    public function store(Request $request)
    {
        try {
            // ✅ Validate input including address details
            $validated = $request->validate([
                'created_by'        => 'required|exists:users,id',
                'customer_id'       => 'required|exists:customers,id',
                'date'              => 'required|date',
                'remark'            => 'nullable|string',

                // Billing Address
                'invoice_name'     => 'nullable|string|max:255',
                'invoice_address'  => 'nullable|string',
                'invoice_state'    => 'nullable|string|max:255',
                'invoice_city'     => 'nullable|string|max:255',
                'invoice_pincode'  => 'nullable|string|max:20',

                // Delivery Address
                'delivery_name'    => 'nullable|string|max:255',
                'delivery_address' => 'nullable|string',
                'delivery_state'   => 'nullable|string|max:255',
                'delivery_city'    => 'nullable|string|max:255',
                'delivery_pincode' => 'nullable|string|max:20',
            ]);

            // ✅ Use request date (not now)
            $inputDate = Carbon::parse($validated['date']);
            $today     = $inputDate->format('Y-m-d'); // Example: 2025-08-10
            $day       = $inputDate->format('d');     // 10
            $month     = $inputDate->format('M');     // Aug
            $year      = $inputDate->format('Y');     // 2025

            // 🔹 Step 1: Get max serial number for that date
            $last =  Sauda::whereDate('date', $today)
                ->selectRaw('MAX(CAST(SUBSTRING_INDEX(sauda_number, "_", -1) AS UNSIGNED)) as max_serial')
                ->first()
                ->max_serial;
            // dd($last);

            // 🔹 Serial number increment
            // 🔹 Increment serial
            $next_serial = $last ? str_pad($last + 1, 3, '0', STR_PAD_LEFT) : '001';

            // 🔹 Final sauda number
            $sauda_number = "SO_{$day}{$month}{$year}_{$next_serial}";
            // dd($last);

            $validated['sauda_number'] = $sauda_number;
            $validated['sauda_quantity'] = $request->sauda_quantity ?? 0;
            $validated['remaining'] = $request->sauda_quantity ?? 0;
            $validated['total_quantity'] = $request->total_quantity ?? 0;
            $validated['payment_type'] = $request->payment_type ?? 0;
            $validated['other_payment_type'] = $request->other_payment_type  ?? null;
            $validated['contact_person'] = $request->contact_person  ?? null;

            $validated['total_basic_price'] = $request->total_basic_price ?? 0;
            $validated['total_rate'] = $request->total_rate ?? 0;
            $validated['total_price_mt'] = $request->total_price_mt ?? 0;
            $validated['grand_total_amount'] = $request->grand_total_amount ?? 0;

            // ✅ Create Main Sauda
            $sauda = Sauda::create($validated);

            // ✅ Create Sauda Groups (if any)
            if ($request->sauda_group) {
                foreach ($request->sauda_group as $index => $groupName) {
                    SaudaGroup::create([
                        'sauda_id'                => $sauda->id,
                        'sauda_group'            => $groupName,
                        'sauda_basic_price'      => $request->sauda_basic_price[$index] ?? null,
                        'agreed_basic_price'      => $request->agreed_basic_price[$index] ?? null,
                        'sauda_remark'           => $request->sauda_remark[$index] ?? null,
                    ]);
                }
            }

            // ✅ Create Sauda Items (if any)
            if ($request->item_id) {
                foreach ($request->item_id as $index => $size_id) {
                    SaudaItem::create([
                        'sauda_id'     => $sauda->id,
                        'item_id'      => $request->item_id[$index] ?? null,
                        'size_id'      => $request->size_id[$index] ?? null,
                        'group'      => $request->group[$index] ?? null,
                        'quantity'     => $request->quantity[$index] ?? 0,
                        'remaining'     => $request->quantity[$index] ?? 0,
                        'length'       => $request->length[$index] ?? null,
                        'basic_price'  => $request->basic_price[$index] ?? 0,

                        // Pricing fields
                        'loading_charge' => $request->loading_charge[$index] ?? 0,
                        'insurance' => $request->insurance[$index] ?? 0,
                        'commission' => $request->commission[$index] ?? 0,
                        'over_billing' => $request->over_billing[$index] ?? 0,
                        'other_charges' => $request->other_charges[$index] ?? 0,

                        'sauda_item_payment_type'  => $request->sauda_item_payment_type[$index] ?? null,
                        'sauda_item_other_payment_type'  => $request->sauda_item_other_payment_type[$index] ?? null,
                        'rate'         => $request->rate[$index] ?? 0,
                        'price_mt'     => $request->price_mt[$index] ?? 0,
                        'negotiated_price'  => $request->negotiated_price[$index] ?? 0,
                        'final_price'  => $request->final_price[$index] ?? 0,
                        'total_price'  => $request->total_price[$index] ?? 0,
                        'remark_item'  => $request->remark_item[$index] ?? null,
                    ]);
                }
            }


            $sauda->total_quantity = SaudaItem::where('sauda_id', $sauda->id)->sum('quantity') ?? 0;
            $sauda->save();

            // ✅ Save attachments
            if ($request->hasFile('attachment')) {
                foreach ($request->file('attachment') as $index => $file) {
                    if ($file) {
                        $originalName = $file->getClientOriginalName();
                        $filePath = $file->storeAs('uploads/sauda_attachments', $originalName, 'public');

                        SaudaAttachment::create([
                            'sauda_id'     => $sauda->id,
                            'file_path'    => $filePath,
                            'file_name'    => $originalName,
                            'atch_remarks' => $request->atch_remarks[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('sales-order.index')->with('success', 'Sales order created successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            Log::error('Sales order Create Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to create Sales order. ' . $e->getMessage())->withInput();
        }
    }

    public function show(string $id)
    {
        $sauda = Sauda::with(['creator', 'customer' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }])->findOrFail($id);


        $reasons = SaudaUpdatedReason::with('user')->where('sauda_id', $id)->get();
        $selected_groups = SaudaGroup::where('sauda_id', $id)->get();
        $selected_items = SaudaItem::with([
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ])->where('sauda_id', $id)->get();


        $dispatched_items = DispatchItem::with([
            'sauda',
            'dispatch',
            'item' => function ($q) {
                $q->withTrashed();
            },
            'size' => function ($q) {
                $q->withTrashed();
            }
        ])
            ->where('sauda_id', $id)
            ->where('status', '!=', 'Pending')
            ->get();

        $totalDisQty = $dispatched_items->sum('dis_quantity') ?? 0;

        $totalDisQty = number_format((float) $totalDisQty, 2, '.', '');

        foreach ($dispatched_items as $dis_item) {
            $stk_data = Stock::where('item_id', $dis_item->item_id)
                ->where('size_id', $dis_item->size_id)
                ->where('length', $dis_item->length)
                ->first();
            $sauda_data__ = Sauda::where('id', $dis_item->sauda_id)->first();

            $column = $dis_item->warehouse_id == 1 ? 'sunil_sponge' : 'sunil_steel';

            $dis_item->remaining = $sauda_data__->remaining ?? 0;

            $dis_item->stc_qty = $stk_data?->$column ?? 0;
        }

        $dispatchId = $dispatched_items->pluck('dispatch_id')->unique()->values()->toArray();
        $dispatch = collect(); // default empty collection

        if (!empty($dispatchId)) {
            $dispatch = Dispatch::whereIn('id', $dispatchId)->get();
        }

        $totalAmt = $dispatch->sum('total_amount'); // ab kabhi error nahi aayega

        // 2 decimal ke liye
        $totalAmt = number_format((float) $totalAmt, 2, '.', '');



        // dd($dispatched_items);
        $selected_images = SaudaAttachment::where('sauda_id', $id)->get();


        return view('sauda.show', compact(
            'sauda',
            'reasons',
            'selected_items',
            'selected_groups',
            'selected_images',
            'dispatched_items',
            'totalDisQty',
            'totalAmt',
        ));
    }

    public function edit(string $id)
    {

        $sauda = Sauda::with(['creator', 'customer' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }])->findOrFail($id);


        $selected_groups = SaudaGroup::where('sauda_id', $id)->get();
        $selected_items = SaudaItem::with([
            'item',
            'size'
        ])->where('sauda_id', $id)->get();


        foreach ($selected_items as $item) {
            $item->available_sizes = ItemSize::where('item_name_id', $item->item_id) // item_id is foreign key to ItemName
                ->get();
        }
        $selected_images = SaudaAttachment::where('sauda_id', $id)->get();


        // dd($selected_images);
        $itemNames = ItemName::all();

        $users = User::where('user_type', 'web')->get();
        $customer = Customer::withTrashed()->where('id', $sauda->customer_id)->first();

        $udated = null;
        $reason_remark = null;

        return view('sauda.edit', compact(
            'sauda',
            'users',
            'customer',
            'itemNames',
            'selected_items',
            'selected_images',
            'selected_groups',
            'udated',
            'reason_remark',
        ));
    }

    public function edit_reason(Request $req,  $id)
    {
        $sauda = Sauda::with(['creator', 'customer' => function ($query) {
            $query->withTrashed(); // Include soft-deleted customers
        }])->findOrFail($id);

        $selected_groups = SaudaGroup::where('sauda_id', $id)->get();
        $selected_items = SaudaItem::with([
            'item' => function ($query) {
                $query->withTrashed();
            },
            'size' => function ($query) {
                $query->withTrashed();
            }
        ])->where('sauda_id', $id)->get();


        foreach ($selected_items as $item) {
            $item->available_sizes = ItemSize::withTrashed()
                ->where('item_name_id', $item->item_id) // item_id is foreign key to ItemName
                ->get();
        }
        $selected_images = SaudaAttachment::where('sauda_id', $id)->get();


        // dd($sauda);
        $itemNames = ItemName::all();


        $users = User::where('user_type', 'web')->get();
        $customer = Customer::withTrashed()->where('id', $sauda->customer_id)->first();

        $updated = 'reason';
        $reason_remark = $req->reason_remark;

        return view('sauda.edit', compact(
            'sauda',
            'users',
            'customer',
            'itemNames',
            'selected_items',
            'selected_images',
            'selected_groups',
            'updated',
            'reason_remark',
        ));
    }

    public function update(Request $request, string $id)
    {
        try {
            $sauda = Sauda::findOrFail($id);

            $validated = $request->validate([
                'created_by'       => 'required|exists:users,id',
                'date'             => 'required|date',
                'delivery_date'    => 'nullable|date',
                'remark'           => 'nullable|string',

                // Billing Address
                'invoice_name'     => 'nullable|string|max:255',
                'invoice_address'  => 'nullable|string',
                'invoice_state'    => 'nullable|string|max:255',
                'invoice_city'     => 'nullable|string|max:255',
                'invoice_pincode'  => 'nullable|string|max:20',

                // Delivery Address
                'delivery_name'    => 'nullable|string|max:255',
                'delivery_address' => 'nullable|string',
                'delivery_state'   => 'nullable|string|max:255',
                'delivery_city'    => 'nullable|string|max:255',
                'delivery_pincode' => 'nullable|string|max:20',
            ]);

            // dd($sauda);

            if ($sauda->date !== $validated['date']) {
                // ✅ Use request date (not now)
                $inputDate = Carbon::parse($validated['date']);
                $today     = $inputDate->format('Y-m-d'); // Example: 2025-08-10
                $day       = $inputDate->format('d');     // 10
                $month     = $inputDate->format('M');     // Aug
                $year      = $inputDate->format('Y');     // 2025

                // 🔹 Last sauda for that input date
                $last =  Sauda::whereDate('date', $today)
                    ->selectRaw('MAX(CAST(SUBSTRING_INDEX(sauda_number, "_", -1) AS UNSIGNED)) as max_serial')
                    ->first()
                    ->max_serial;
                // dd($last);

                // 🔹 Serial number increment
                // 🔹 Increment serial
                $next_serial = $last ? str_pad($last + 1, 3, '0', STR_PAD_LEFT) : '001';

                // 🔹 Final sauda number
                $sauda_number = "SO_{$day}{$month}{$year}_{$next_serial}";
                // dd($sauda_number);
                $sauda->sauda_number = $sauda_number;
            }

            $validated['sauda_quantity'] = $request->sauda_quantity ?? 0;
            $validated['remaining'] = $request->sauda_quantity ?? 0;
            $validated['total_quantity'] = $request->total_quantity ?? 0;
            $validated['payment_type'] = $request->payment_type ?? null;
            $validated['other_payment_type'] = $request->other_payment_type ?? null;
            $validated['contact_person'] = $request->contact_person ?? null;

            $validated['total_basic_price'] = $request->total_basic_price ?? 0;
            $validated['total_rate'] = $request->total_rate ?? 0;
            $validated['total_price_mt'] = $request->total_price_mt ?? 0;
            $validated['grand_total_amount'] = $request->grand_total_amount ?? 0;


            // dd($sauda);
            $sauda->update($validated);

            if ($request->updated_type === 'reason') {
                SaudaUpdatedReason::create([
                    'sauda_id'     => $sauda->id,
                    'user_id'     =>  Auth::id(),
                    'date'  => now(),
                    'reason_remark'  => $request->reason_remark ?? null,
                ]);
            }

            // Step 1: Get old items before deletion
            $oldItems = SaudaItem::where('sauda_id', $sauda->id)
                ->get()
                ->groupBy(function ($item) {
                    return $item->item_id . '-' . $item->size_id . '-' . $item->length;
                });

            // Delete old Sauda Group  and re-insert
            SaudaGroup::where('sauda_id', $sauda->id)->delete();

            // ✅ Create Sauda Groups (if any)
            if ($request->sauda_group) {
                foreach ($request->sauda_group as $index => $groupName) {
                    SaudaGroup::create([
                        'sauda_id'                => $sauda->id,
                        'sauda_group'            => $groupName,
                        'sauda_basic_price'      => $request->sauda_basic_price[$index] ?? null,
                        'agreed_basic_price'      => $request->agreed_basic_price[$index] ?? null,
                        'sauda_remark'           => $request->sauda_remark[$index] ?? null,
                    ]);
                }
            }




            // For storing reserved qty in stock after approval again edit 
            if ($request->updated_type === 'reason') {
                // dd($request->updated_type);




                if ($request->item_id) {
                    $errors = []; // collect all validation errors

                    foreach ($request->item_id as $index => $val) {
                        $row = $index + 1; // for user-friendly display (1-based index)

                        if (empty($request->item_id[$index])) {
                            $errors[] = "Row {$row}: Item is missing.";
                        }

                        if (empty($request->size_id[$index])) {
                            $errors[] = "Row {$row}: Size is missing.";
                        }

                        if (empty($request->length[$index])) {
                            $errors[] = "Row {$row}: Length is missing.";
                        }

                        // if (empty($request->quantity[$index])) {
                        //     $errors[] = "Row {$row}: Quantity is missing.";
                        // }
                    }

                    if (!empty($errors)) {
                        // Combine multiple errors into one formatted message
                        return back()->with('error', implode(" ", $errors));
                    }

                    // dd('hii');

                    // Delete old Sauda Item  and re-insert
                    SaudaItem::where('sauda_id', $sauda->id)->delete();

                    // ✅ Create Sauda Items (if any)
                    if ($request->item_id && $request->size_id && $request->length && $request->quantity) {
                        foreach ($request->item_id as $index => $size_id) {
                            SaudaItem::create([
                                'sauda_id'     => $sauda->id,
                                'item_id'      => $request->item_id[$index] ?? null,
                                'size_id'      => $request->size_id[$index] ?? null,
                                'group'      => $request->group[$index] ?? null,
                                'quantity'     => $request->quantity[$index] ?? 0,
                                'remaining'     => $request->quantity[$index] ?? 0,
                                'length'       => $request->length[$index] ?? null,
                                'basic_price'  => $request->basic_price[$index] ?? 0,

                                // Pricing fields
                                'loading_charge' => $request->loading_charge[$index] ?? 0,
                                'insurance' => $request->insurance[$index] ?? 0,
                                'commission' => $request->commission[$index] ?? 0,
                                'over_billing' => $request->over_billing[$index] ?? 0,
                                'other_charges' => $request->other_charges[$index] ?? 0,

                                'sauda_item_payment_type'  => $request->sauda_item_payment_type[$index] ?? null,
                                'sauda_item_other_payment_type'  => $request->sauda_item_other_payment_type[$index] ?? null,
                                'rate'         => $request->rate[$index] ?? 0,
                                'price_mt'     => $request->price_mt[$index] ?? 0,
                                'negotiated_price'  => $request->negotiated_price[$index] ?? 0,
                                'final_price'  => $request->final_price[$index] ?? 0,
                                'total_price'  => $request->total_price[$index] ?? 0,
                                'remark_item'  => $request->remark_item[$index] ?? null,
                            ]);
                        }
                    }

                    $sauda->total_quantity = SaudaItem::where('sauda_id', $sauda->id)->sum('quantity') ?? 0;
                    $sauda->save();


                    // Step 2: After inserting, get the new items
                    $newItems = SaudaItem::where('sauda_id', $sauda->id)
                        ->get()
                        ->groupBy(function ($item) {
                            return $item->item_id . '-' . $item->size_id . '-' . $item->length;
                        });



                    // Step 3: Compare and update stock
                    foreach ($newItems as $key => $newGroup) {
                        $newQty = $newGroup->sum('quantity');
                        $firstNew = $newGroup->first();

                        // Approve all items in this group
                        foreach ($newGroup as $sauda_item) {
                            $sauda_item->update(['status' => 'Approved']);
                        }

                        $stockQuery = Stock::where('item_id', $firstNew->item_id)
                            ->where('size_id', $firstNew->size_id)
                            ->where('length', $firstNew->length);

                        if (isset($oldItems[$key])) {
                            // Case 1: Item exists in both old and new -> adjust by difference
                            $oldQty = $oldItems[$key]->sum('quantity');
                            $diff = $newQty - $oldQty;

                            if ($diff != 0) {
                                $stock = $stockQuery->first();

                                if ($stock) {
                                    // Increase or decrease reserved quantity by the difference
                                    $stock->increment('reserved_qty', $diff);
                                } elseif ($diff > 0) {
                                    // If stock record does not exist and diff is positive, create a new one
                                    Stock::create([
                                        'item_id'       => $firstNew->item_id,
                                        'size_id'       => $firstNew->size_id,
                                        'length'        => $firstNew->length,
                                        'reserved_qty'  => $diff,
                                    ]);
                                }
                            }
                        } else {
                            // Case 2: New item (not in old list) -> add full new quantity
                            $stock = $stockQuery->first();

                            if ($stock) {
                                $stock->increment('reserved_qty', $newQty);
                            } else {
                                // Create a new stock record if it doesn’t exist
                                Stock::create([
                                    'item_id'       => $firstNew->item_id,
                                    'size_id'       => $firstNew->size_id,
                                    'length'        => $firstNew->length,
                                    'reserved_qty'  => $newQty,
                                ]);
                            }
                        }
                    }

                    // Case 3: Handle items that were removed (present in old, not in new)
                    foreach ($oldItems as $key => $oldGroup) {
                        if (!$newItems->has($key)) {
                            $oldQty = $oldGroup->sum('quantity');
                            $firstOld = $oldGroup->first();
                            $stock = Stock::where('item_id', $firstOld->item_id)
                                ->where('size_id', $firstOld->size_id)
                                ->where('length', $firstOld->length)
                                ->first();

                            if ($stock) {
                                // Decrease reserved quantity for removed items
                                $stock->decrement('reserved_qty', $oldQty);

                                // Safety check: reserved_qty should never go below 0
                                if ($stock->reserved_qty < 0) {
                                    $stock->reserved_qty = 0;
                                    $stock->save();
                                }
                            }
                        }
                    }
                } else {
                    // dd('hii22');

                    // Delete old Sauda Item  and re-insert
                    SaudaItem::where('sauda_id', $sauda->id)->delete();
                    // Case 3: Handle items that were removed (present in old, not in new)
                    foreach ($oldItems as $key => $oldGroup) {
                        // if (!$newItems->has($key)) {
                        $oldQty = $oldGroup->sum('quantity');
                        $firstOld = $oldGroup->first();
                        $stock = Stock::where('item_id', $firstOld->item_id)
                            ->where('size_id', $firstOld->size_id)
                            ->where('length', $firstOld->length)
                            ->first();

                        if ($stock) {
                            // Decrease reserved quantity for removed items
                            $stock->decrement('reserved_qty', $oldQty);

                            // Safety check: reserved_qty should never go below 0
                            if ($stock->reserved_qty < 0) {
                                $stock->reserved_qty = 0;
                                $stock->save();
                            }
                        }
                        // }
                    }
                }
            } else {
                // Delete old Sauda Item  and re-insert
                SaudaItem::where('sauda_id', $sauda->id)->delete();

                // ✅ Create Sauda Items (if any)
                if ($request->item_id) {
                    foreach ($request->item_id as $index => $size_id) {
                        SaudaItem::create([
                            'sauda_id'     => $sauda->id,
                            'item_id'      => $request->item_id[$index] ?? null,
                            'size_id'      => $request->size_id[$index] ?? null,
                            'group'      => $request->group[$index] ?? null,
                            'quantity'     => $request->quantity[$index] ?? 0,
                            'remaining'     => $request->quantity[$index] ?? 0,
                            'length'       => $request->length[$index] ?? null,
                            'basic_price'  => $request->basic_price[$index] ?? 0,

                            // Pricing fields
                            'loading_charge' => $request->loading_charge[$index] ?? 0,
                            'insurance' => $request->insurance[$index] ?? 0,
                            'commission' => $request->commission[$index] ?? 0,
                            'over_billing' => $request->over_billing[$index] ?? 0,
                            'other_charges' => $request->other_charges[$index] ?? 0,

                            'sauda_item_payment_type'  => $request->sauda_item_payment_type[$index] ?? null,
                            'sauda_item_other_payment_type'  => $request->sauda_item_other_payment_type[$index] ?? null,
                            'rate'         => $request->rate[$index] ?? 0,
                            'price_mt'     => $request->price_mt[$index] ?? 0,
                            'negotiated_price'  => $request->negotiated_price[$index] ?? 0,
                            'final_price'  => $request->final_price[$index] ?? 0,
                            'total_price'  => $request->total_price[$index] ?? 0,
                            'remark_item'  => $request->remark_item[$index] ?? null,
                        ]);
                    }
                }

                $sauda->total_quantity = SaudaItem::where('sauda_id', $sauda->id)->sum('quantity') ?? 0;
                $sauda->save();
            }

            $attachment_data = SaudaAttachment::where('sauda_id', $id)->get();

            // Extract IDs from the database attachments
            $AttachmentIds = [];
            foreach ($attachment_data as $Attachment_d) {
                $AttachmentIds[] = $Attachment_d->id;
            }
            // dd($AttachmentIds);
            // Extract the requested attachment IDs from the request
            if ($request->sauda_id != null) {
                // dd('hii1111');
                $req_AttachmentIds = [];
                foreach ($request->sauda_id as $key => $Attachment_id) {
                    $req_AttachmentIds[] = $Attachment_id;
                }

                // Find the IDs that are in the database but NOT in the request
                $idsToDelete = array_diff($AttachmentIds, $req_AttachmentIds);
                // dd($idsToDelete);
                // Delete the unmatched IDs from the database
                if (!empty($idsToDelete)) {
                    SaudaAttachment::where('sauda_id', $id)
                        ->whereIn('id', $idsToDelete)
                        ->delete();
                }
            } else {
                // dd('hii222');
                if (!empty($AttachmentIds)) {
                    SaudaAttachment::where('sauda_id', $id)
                        ->whereIn('id', $AttachmentIds)
                        ->delete();
                }
            }
            // dd($request->enq_file_attachment, $request->attachment);


            if ($request->hasFile('attachment')) {
                // Get the IDs of attachments that should NOT be deleted
                $excludeAttachmentIds = [];
                if (isset($request->sauda_id)) {
                    // Create an array to store the IDs to exclude from deletion
                    $excludeAttachmentIds = [];

                    foreach ($request->attachment as $key => $fileAttachment) {
                        // Check if the attachment ID exists at this index to avoid undefined index error
                        if (isset($request->sauda_id[$key]) && $fileAttachment === null) {
                            // If file attachment is null, add the corresponding attachment ID to exclude
                            $excludeAttachmentIds[] = $request->sauda_id[$key];
                        }
                    }

                    // Delete previous attachments for the enquiry, except the ones that are excluded
                    if (!empty($excludeAttachmentIds)) {
                        SaudaAttachment::where('sauda_id', $id)
                            ->whereNotIn('id', $excludeAttachmentIds) // Exclude these IDs from deletion
                            ->delete();
                    }
                } else {
                    // If no sauda_id is present and $AttachmentIds is not empty, delete the attachments
                    if (!empty($AttachmentIds)) {
                        SaudaAttachment::where('sauda_id', $id)
                            ->whereIn('id', $AttachmentIds)
                            ->delete();
                    }
                }

                // Loop through each file and save individually

                foreach ($request->file('attachment') as $key => $file) {

                    // Generate unique file name
                    $fileName = $file->getClientOriginalName();
                    // Move file to the desired location
                    $filePath = $file->storeAs('uploads/sauda_attachments', $fileName, 'public');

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
                    $Attachment = new SaudaAttachment();
                    $Attachment->sauda_id = $id;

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

            return redirect()->route('sales-order.index')->with('success', 'Sales order updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            Log::error('Sales order Update Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to update Sales order: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(string $id)
    {
        try {
            $sauda = Sauda::find($id);

            if ($sauda) {
                // Delete related SaudaGroup records
                SaudaGroup::where('sauda_id', $id)->delete();

                // Delete related SaudaItem records
                SaudaItem::where('sauda_id', $id)->delete();

                // Delete related Sauda Attachment records
                SaudaAttachment::where('sauda_id', $id)->delete();

                // Delete related Sauda Sauda Updated Reason records
                SaudaUpdatedReason::where('sauda_id', $id)->delete();

                // Delete main Sauda
                $sauda->delete();

                return redirect()->route('sales-order.index')->with('success', 'Sales order deleted successfully.');
            } else {
                return redirect()->route('sales-order.index')->with('error', 'Sales order not found.');
            }
        } catch (\Exception $e) {
            Log::error('Sauda Delete Error: ' . $e->getMessage());
            return redirect()->route('sales-order.index')->with('error', 'Failed to delete Sales order.');
        }
    }



    public function approve($id)
    {
        try {
            $item = Sauda::findOrFail($id);

            // Sauda ke sare items lao
            $sauda_items = SaudaItem::where('sauda_id', $id)->get();

            // Check agar koi bhi size_id null hai
            if ($sauda_items->contains(fn($row) => is_null($row->item_id))) {
                return redirect()
                    ->back()
                    ->with('error', 'Please select Item for all items before approving this Sales order.');
            }

            // Check agar koi bhi size_id null hai
            if ($sauda_items->contains(fn($row) => is_null($row->size_id))) {
                return redirect()
                    ->back()
                    ->with('error', 'Please select Size for all items before approving this Sales order.');
            }

            // Check agar koi bhi length null hai
            if ($sauda_items->contains(fn($row) => is_null($row->length))) {
                return redirect()
                    ->back()
                    ->with('error', 'Please enter Length for all items before approving this Sales order.');
            }



            DB::transaction(function () use ($id, $sauda_items, $item) {

                // Approve main sauda
                $item->update(['status' => 'Approved']);

                $groupedItems = $sauda_items->groupBy(function ($item) {
                    return $item->item_id . '-' . $item->size_id . '-' . $item->length;
                });

                foreach ($groupedItems as $group) {
                    $totalQty = $group->sum('quantity');
                    $first = $group->first();

                    // Approve all items in this group
                    foreach ($group as $sauda_item) {
                        $sauda_item->update(['status' => 'Approved']);
                    }

                    // Check if stock exists
                    $stock = Stock::where('item_id', $first->item_id)
                        ->where('size_id', $first->size_id)
                        ->where('length', $first->length)
                        ->first();

                    if ($stock) {
                        // Sirf naye quantity ka addition
                        $stock->reserved_qty = $stock->reserved_qty + $totalQty;
                        $stock->save();
                    } else {
                        // Naya stock create karo
                        Stock::create([
                            'item_id'       => $first->item_id,
                            'size_id'       => $first->size_id,
                            'length'        => $first->length,
                            'reserved_qty'  => $totalQty,
                        ]);
                    }
                }
            });

            return redirect()
                ->route('sales-order.index')
                ->with('success', 'Sales order approved successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error approving item: ' . $e->getMessage());
        }
    }

    public function approved_all_so()
    {
        try {
            $salesOrders = Sauda::where('status', 'Pending')->get();


            if ($salesOrders->isEmpty()) {
                return redirect()
                    ->route('sales-order.index')
                    ->with('info', 'No Pending Sales Orders To Approve.');
            }

            $missingItemSO = [];
            $missingSizeSO = [];
            $missingLengthSO = [];

            foreach ($salesOrders as $so) {

                $id = $so->id;
                $so_number = $so->sauda_number;

                $sauda_items = SaudaItem::where('sauda_id', $id)->get();

                // ITEM Missing
                if ($sauda_items->contains(fn($row) => is_null($row->item_id))) {
                    $missingItemSO[] = $so_number;
                }

                // SIZE Missing
                if ($sauda_items->contains(fn($row) => is_null($row->size_id))) {
                    $missingSizeSO[] = $so_number;
                }

                // LENGTH Missing
                if ($sauda_items->contains(fn($row) => is_null($row->length))) {
                    $missingLengthSO[] = $so_number;
                }
            }

            // ---- Now show errors ----
            if (!empty($missingItemSO)) {
                return back()->with('error', 'SO No: ' . implode(', ', $missingItemSO) . ' — Please select Item for all items before approving.');
            }

            if (!empty($missingSizeSO)) {
                return back()->with('error', 'SO No: ' . implode(', ', $missingSizeSO) . ' — Please select Size for all items before approving.');
            }

            if (!empty($missingLengthSO)) {
                return back()->with('error', 'SO No: ' . implode(', ', $missingLengthSO) . ' — Please enter Length for all items before approving.');
            }


            foreach ($salesOrders as $so) {

                $id = $so->id;

                $sauda_items = SaudaItem::where('sauda_id', $id)->get();

                // ---- PROCESS EACH SO ----
                DB::transaction(function () use ($so, $sauda_items) {

                    // Approve main SO
                    $so->update(['status' => 'Approved']);

                    // Grouping to combine same item/size/length
                    $groups = $sauda_items->groupBy(
                        fn($item) =>
                        $item->item_id . '-' . $item->size_id . '-' . $item->length
                    );

                    foreach ($groups as $group) {

                        $totalQty = $group->sum('quantity');
                        $first = $group->first();

                        // Approve all grouped items
                        foreach ($group as $si) {
                            $si->update(['status' => 'Approved']);
                        }

                        // STOCK update
                        $stock = Stock::where('item_id', $first->item_id)
                            ->where('size_id', $first->size_id)
                            ->where('length', $first->length)
                            ->first();

                        if ($stock) {
                            $stock->reserved_qty += $totalQty;
                            $stock->save();
                        } else {
                            Stock::create([
                                'item_id'      => $first->item_id,
                                'size_id'      => $first->size_id,
                                'length'       => $first->length,
                                'reserved_qty' => $totalQty,
                            ]);
                        }
                    }
                });
            }

            return redirect()
                ->route('sales-order.index')
                ->with('success', 'All Sales Orders Approved Successfully.');
        } catch (\Exception $e) {

            Log::error('Error approving SO', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Error approving SO: ' . $e->getMessage());
        }
    }


    public function basic_price(Request $request)
    {
        $item_type = $request->item_type;

        $item_data = ItemName::where('item_group', $item_type)->first();

        $data = [
            'item_data' => $item_data,
        ];

        // dd($data);
        return response($data);
    }


    public function change_status(Request $req)
    {
        try {
            $item = Sauda::where('id', $req->sauda_id)->first();

            if ($item) {
                // Approve only if not already approved
                $item->update([
                    'status' => $req->status,
                    'status_changed_date' => $req->date,
                    'status_changed_remark' => $req->remark,
                ]);
                // SaudaItemsStatus::create([
                //     'user_id' => Auth::id(),
                //     'sauda_id' => $item->sauda_id,
                //     'sauda_itm_id' => $item->id,
                //     'status' => $item->status,
                //     'remark' => $item->remark,
                // ]);
                // 1. Get related dispatch items
                // $items = DispatchItem::with('item')->where('sauda_id', $req->sauda_id)->get();


                // // 3. Perform stock update
                // foreach ($items as $item) {

                //     $stock = Stock::where('item_id', $item->item_id)
                //         ->where('size_id', $item->size_id)
                //         ->where('length', $item->length)
                //         ->first();

                //     if (!$stock) {
                //         continue; // safety fallback
                //     }

                //     $sauda_items = SaudaItem::where('sauda_id', $item->sauda_id)
                //         ->where('item_id', $item->item_id)
                //         ->where('size_id', $item->size_id)
                //         ->where('length', $item->length)
                //         ->orderBy('id', 'desc')
                //         ->get();

                //     $currentSaudaItem = $sauda_items->first();
                //     $previousSaudaItem = $sauda_items->count() > 1 ? $sauda_items->skip(1)->first() : null;


                //     // Reserved qty update
                //     if ($currentSaudaItem) {
                //         if ($item->dis_quantity == $currentSaudaItem->remaining) {
                //             // Case 1: Equal
                //             $stock->reserved_qty -= $item->dis_quantity;
                //         } elseif ($item->dis_quantity > $currentSaudaItem->remaining) {
                //             // Case 2: Dispatch more than remaining
                //             if ($previousSaudaItem) {
                //                 $stock->reserved_qty -= $previousSaudaItem->remaining;
                //             } else {
                //                 $stock->reserved_qty -= $currentSaudaItem->remaining;
                //             }
                //         } else {
                //             // Case 3: Dispatch less than remaining
                //             $stock->reserved_qty -= $item->dis_quantity;
                //         }
                //         $currentSaudaItem->save();
                //     }
                // }
            } else {
                return redirect()
                    ->route('sales-order.index')
                    ->with('error', 'Sales order data not found.');
            }

            return redirect()
                ->route('sales-order.index')
                ->with('success', 'Sales order status change successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error status change item: ' . $e->getMessage());
        }
    }

    public function downloadSaudaPDF($id)
    {
        $sauda = Sauda::with([
            'customer',
            'creator',
            'groups',
            'items.item' => function ($q) {
                $q->withTrashed();
            },
            'items.size' => function ($q) {
                $q->withTrashed();
            }
        ])->findOrFail($id);

        // dd($sauda);

        if (!$sauda) {
            return redirect()
                ->route('sales-order.index')
                ->with('error', 'Sales order data not found.');
        }

        $amountWords = NumberHelper::amountInWords($sauda->grand_total_amount ?? 0);

        $pdf = Pdf::loadView('pdf.sauda', compact('sauda', 'amountWords'))
            ->setOptions([
                'defaultFont' => 'DejaVu Sans',
                'isRemoteEnabled' => true,
            ])->setPaper('a4', 'portrait')->setWarnings(false);

        // dd($pdf);
        // return $pdf->stream('sauda.pdf');

        return $pdf->download('sauda.pdf');
    }

    public function updateSaudaStatus(Request $request, $id)
    {
        // dd($id);
        $request->validate([
            'status' => 'required|string',
            'status_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        try {
            $sauda = Sauda::findOrFail($id);
            $status = $request->status;

            DB::transaction(function () use ($sauda, $status) {
                $saudaItems = SaudaItem::where('sauda_id', $sauda->id)->get();

                foreach ($saudaItems as $saudaitem) {
                    // Update item status
                    $saudaitem->status = $status;
                    $saudaitem->save();

                    $stock = Stock::where('item_id', $saudaitem->item_id)
                        ->where('size_id', $saudaitem->size_id)
                        ->where('length', $saudaitem->length)
                        ->lockForUpdate()
                        ->first();

                    if ($stock) {
                        // ensure no negative qty
                        $stock->reserved_qty = $stock->reserved_qty - $saudaitem->remaining;
                        $stock->save();
                    }
                }
            });

            // Update Sauda status
            $sauda->status = $request->status;
            $sauda->status_changed_date = $request->status_date;
            $sauda->status_changed_remark = $request->remarks;
            $sauda->save();

            Log::info("Sales order status updated successfully", [
                'sauda_id' => $sauda->id,
                'status' => $request->status,
            ]);

            return redirect()->route('sales-order.index')
                ->with('success', 'Sales order status updated successfully.');
        } catch (\Exception $e) {
            Log::error("Failed to update Sales order status", [
                'sauda_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('sales-order.index')
                ->with('error', 'Something went wrong while updating Sales order status.');
        }
    }


    public function create_approved()
    {
        $saudas = Sauda::with([
            'groups',
            'items',
            'creator',
            'customer' => function ($query) {
                $query->withTrashed(); // Include soft-deleted customers
            },
            'dispatch_item' => function ($q) {
                $q->where('status', 'dispatched');
            },
        ])
            ->withSum(['dispatch_item as total_dispatched_qty' => function ($q) {
                $q->where('status', 'dispatched');
            }], 'dis_quantity')
            ->where('status', 'Pending')
            ->latest('updated_at')
            ->get();


        if ($saudas->isEmpty()) {
            return redirect()
                ->route('sales-order.index')
                ->with('info', 'No Pending Sales Orders To Approve.');
        }
        return view('sauda.approve_individual_so', compact('saudas'));
    }



    public function store_approved(Request $request)
    {
        try {

            // Checkbox selected IDs
            $ids = $request->selected_ids;

            // dd($ids);
            if (empty($ids)) {
                return back()->with('error', 'Please select at least one Sales Order.');
            }

            $salesOrders = Sauda::whereIn('id', $ids)->get();

            if ($salesOrders->isEmpty()) {
                return back()->with('error', 'No valid Sales Orders found.');
            }

            $missingItem = [];
            $missingSize = [];
            $missingLength = [];

            foreach ($salesOrders as $so) {

                $items = SaudaItem::where('sauda_id', $so->id)->get();

                if ($items->contains(fn($r) => is_null($r->item_id))) {
                    $missingItem[] = $so->sauda_number;
                }

                if ($items->contains(fn($r) => is_null($r->size_id))) {
                    $missingSize[] = $so->sauda_number;
                }

                if ($items->contains(fn($r) => is_null($r->length))) {
                    $missingLength[] = $so->sauda_number;
                }
            }

            if (!empty($missingItem)) {
                return back()->with('error', 'SO No: ' . implode(', ', $missingItem) . ' — Please select Item.');
            }

            if (!empty($missingSize)) {
                return back()->with('error', 'SO No: ' . implode(', ', $missingSize) . ' — Please select Size.');
            }

            if (!empty($missingLength)) {
                return back()->with('error', 'SO No: ' . implode(', ', $missingLength) . ' — Please enter Length.');
            }

            // --- APPROVE SELECTED ---

            foreach ($salesOrders as $so) {

                DB::transaction(function () use ($so) {

                    $items = SaudaItem::where('sauda_id', $so->id)->get();

                    $so->update(['status' => 'Approved']);

                    $groups = $items->groupBy(fn($i) => $i->item_id . '-' . $i->size_id . '-' . $i->length);

                    foreach ($groups as $group) {

                        $totalQty = $group->sum('quantity');
                        $first = $group->first();

                        foreach ($group as $gi) {
                            $gi->update(['status' => 'Approved']);
                        }

                        $stock = Stock::where('item_id', $first->item_id)
                            ->where('size_id', $first->size_id)
                            ->where('length', $first->length)
                            ->first();

                        if ($stock) {
                            $stock->increment('reserved_qty', $totalQty);
                        } else {
                            Stock::create([
                                'item_id' => $first->item_id,
                                'size_id' => $first->size_id,
                                'length' => $first->length,
                                'reserved_qty' => $totalQty,
                            ]);
                        }
                    }
                });
            }

            return redirect()->route('sales-order.index')
                ->with('success', 'Selected Sales Orders approved successfully.');
        } catch (\Exception $e) {

            Log::error('Error approving individual SO', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return back()->with('error', 'Something went wrong while approving. Please try again.');
        }
    }




    public function change_status_individual()
    {
        $saudas = Sauda::with([
            'groups',
            'items',
            'creator',
            'customer' => function ($query) {
                $query->withTrashed();
            },
            'dispatch_item' => function ($q) {
                $q->where('status', 'dispatched');
            },
        ])
            ->withSum(['dispatch_item as total_dispatched_qty' => function ($q) {
                $q->where('status', 'dispatched');
            }], 'dis_quantity')
            ->where('status', 'Partial Dispatched')
            ->where('remaining', '<', 1)
            ->latest('updated_at')
            ->get();


        // dd($saudas);

        if ($saudas->isEmpty()) {
            return redirect()
                ->route('sales-order.index')
                ->with('info', 'No Sales Orders found to changes status.');
        }
        return view('sauda.change_status', compact('saudas'));
    }


    public function store_sales_order_status(Request $request)
    {
        // 1️⃣ Check if user selected any IDs
        if (!$request->has('selected_ids') || empty($request->selected_ids)) {
            return redirect()->back()->with('error', 'Please select at least one Sales Order.');
        }

        $selectedIds = $request->selected_ids;

        try {
            DB::transaction(function () use ($selectedIds) {

                foreach ($selectedIds as $saudaId) {

                    $sauda = Sauda::find($saudaId);

                    if (!$sauda) {
                        continue; // अगर ID invalid है तो skip कर दो
                    }

                    // 2️⃣ Fetch all items of this Sauda
                    $saudaItems = SaudaItem::where('sauda_id', $sauda->id)->get();

                    foreach ($saudaItems as $item) {

                        $item->status = "Completed";
                        $item->save();
                        // Lock related stock row
                        $stock = Stock::where('item_id', $item->item_id)
                            ->where('size_id', $item->size_id)
                            ->where('length', $item->length)
                            ->lockForUpdate()
                            ->first();

                        if ($stock) {

                            // 3️⃣ Reserved qty reduce 
                            $stock->reserved_qty = $stock->reserved_qty - $item->remaining;
                            $stock->save();
                        }
                    }

                    // 4️⃣ Update Sauda status
                    $sauda->status = "Completed";
                    $sauda->save();
                }
            });

            Log::info("Bulk Sales order status updated", [
                'selected_ids' => $selectedIds
            ]);

            return redirect()->route('sales-order.index')
                ->with('success', 'Selected Sales Orders have been updated successfully.');
        } catch (\Exception $e) {

            Log::error("Bulk Sales order status failed", [
                'selected_ids' => $selectedIds,
                'error' => $e->getMessage()
            ]);

            return redirect()->route('sales-order.index')
                ->with('error', 'Something went wrong while updating Sales Order status.');
        }
    }
}

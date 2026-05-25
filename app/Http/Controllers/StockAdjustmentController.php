<?php

namespace App\Http\Controllers;

use App\Models\ItemName;
use App\Models\ItemSize;
use App\Models\LengthMaster;
use App\Models\Stock;
use App\Models\StockAdjustment;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\StockTransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StockAdjustmentController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:StockAdjustment-Index', ['only' => ['index']]);
        $this->middleware('permission:StockAdjustment-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:StockAdjustment-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:StockAdjustment-Delete', ['only' => ['destroy']]);
        $this->middleware('permission:StockAdjustment-View', ['only' => ['show']]);
        $this->middleware('permission:StockAdjustment-Approve', ['only' => ['approve']]);
        $this->middleware('permission:StockAdjustment-Approve-All', ['only' => ['approve_all_stocks_adjustment']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stocks = StockAdjustment::with([
            'itemName' => function ($q) {
                $q->withTrashed();
            },
            'size' => function ($q) {
                $q->withTrashed();
            },
            'warehouse'
        ])->latest('updated_at')->get();
        return view('stocks_adjustment.index', compact('stocks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $req)
    {
        $itemNames = ItemName::select('id', 'name')->distinct()->get();
        $warehouses = Warehouse::select('id', 'prefix')->get();
        $users = User::where('user_type', 'web')->select('id', 'name', 'last_name')->get();
        $lengths = LengthMaster::select('id', 'length')->get();

        return view('stocks_adjustment.create', compact('itemNames', 'warehouses', 'users', 'lengths'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'item_name_id' => 'required|exists:item_names,id',
            'size_id' => 'required|exists:item_sizes,id',
            'length' => 'required|string',
            'quantity' => 'required|numeric|min:0.01',
            'type' => 'required|in:addition,subtraction',
            'remark' => 'nullable|string|max:255',
        ]);
        $existing = StockAdjustment::where('warehouse_id', $validated['warehouse_id'])
            ->where('item_name_id', $validated['item_name_id'])
            ->where('size_id', $validated['size_id'])
            ->where('length', $validated['length'])
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return redirect()->route('stocks-adjustment.index')->with('error', 'Another adjustment is still pending. Please approve it before creating a new one.');
        }
        try {
            $stock = new StockAdjustment();
            $stock->user_id = $validated['user_id'];
            $stock->warehouse_id = $validated['warehouse_id'];
            $stock->item_name_id = $validated['item_name_id'];
            $stock->size_id = $validated['size_id'];
            $stock->length = $validated['length'];
            $stock->quantity = $validated['quantity'];
            $stock->type = $validated['type'];
            $stock->remark = $validated['remark'] ?? null;
            $stock->date = now(); // Optional: if you want to store current date
            $stock->save();

            return redirect()->route('stocks-adjustment.index')
                ->with('success', 'Stock adjustment created successfully.');
        } catch (\Exception $e) {
            Log::error('Stock Adjustment Store Error: ' . $e->getMessage());

            return back()->withInput()
                ->with('error', 'Something went wrong while saving stock adjustment.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $stock = StockAdjustment::findOrFail($id);

        $users = User::all();
        $warehouses = Warehouse::all();
        $itemNames = ItemName::all();
        $sizes = ItemSize::where('item_name_id', $stock->item_name_id)->get();

        $lengths = LengthMaster::select('id', 'length')->get();

        return view('stocks_adjustment.edit', compact('stock', 'users', 'warehouses', 'itemNames', 'sizes', 'lengths'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req, $id)
    {
        $req->validate([
            'user_id' => 'required|exists:users,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'item_name_id' => 'required|exists:item_names,id',
            'size_id' => 'required|exists:item_sizes,id',
            'length' => 'required|string',
            'quantity' => 'required|numeric|min:0.01',
            'type' => 'required|in:addition,subtraction',
        ]);

        try {

            $adjustment = StockAdjustment::findOrFail($id);
            $adjustment->update([
                'user_id' => $req->user_id,
                'warehouse_id' => $req->warehouse_id,
                'item_name_id' => $req->item_name_id,
                'size_id' => $req->size_id,
                'length' => $req->length,
                'quantity' => $req->quantity,
                'type' => $req->type,
                'remark' => $req->remark,
            ]);

            return redirect()->route('stocks-adjustment.index')->with('success', 'Stock Adjustment updated successfully!');
        } catch (\Exception $e) {
            Log::error('Stock Adjustment Update Error: ' . $e->getMessage());

            return back()->withInput()->with('error', 'Something went wrong while updating stock adjustment.');
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $stock = StockAdjustment::findOrFail($id);
        $stock->delete();
        return redirect()->route('stocks-adjustment.index')->with('delete', 'Stock adjustment deleted successfully.');
    }



    public function qty(Request $request)
    {
        if ($request->war_id == 1) {
            $stock = Stock::where('item_id', $request->item_id)
                ->where('size_id', $request->size_id)
                ->where(function ($query) use ($request) {
                    $query->where('length', $request->length)
                        ->orWhereRaw('CAST(length AS CHAR) = ?', [(string)$request->length]);
                })
                ->select('sunil_sponge')
                ->first();

            $avl_qty = $stock ? (float) $stock->sunil_sponge : 0;
        } else {
            $stock = Stock::where('item_id', $request->item_id)
                ->where('size_id', $request->size_id)
                ->where(function ($query) use ($request) {
                    $query->where('length', $request->length)
                        ->orWhereRaw('CAST(length AS CHAR) = ?', [(string)$request->length]);
                })
                ->select('sunil_steel')
                ->first();

            $avl_qty = $stock ? (float) $stock->sunil_steel : 0;
        }


        return response()->json([
            'success'   => $stock ? true : false,
            'avl_qty'   => $avl_qty,
            'message'   => $stock ? 'Stock available' : 'No stock found for the selected item',
            'raw_data'  => $stock // Debug purpose
        ]);
    }


    public function approve($id)
    {
        try {
            $adjustment = StockAdjustment::findOrFail($id);
            // dd($adjustment);
            $stock = Stock::where('item_id', $adjustment->item_name_id)
                ->where('size_id', $adjustment->size_id)
                ->whereRaw('CAST(length AS CHAR) = ?', [$adjustment->length])
                ->first();

            if (!$stock) {
                return redirect()->route('stocks-adjustment.index')->with('error', 'Stock record not found for adjustment.');
            }



            if ($adjustment->warehouse_id == 1) {
                // Check if subtraction would cause negative stock
                if ($adjustment->type === 'subtraction' && $adjustment->quantity > $stock->sunil_sponge) {
                    return redirect()->route('stocks-adjustment.index')->with('error', 'Subtraction quantity exceeds available stock.');
                }
                // Perform stock adjustment
                if ($adjustment->type === 'addition') {
                    $stock->sunil_sponge += $adjustment->quantity;
                    $operation = 'Addition';
                } else {
                    $stock->sunil_sponge -= $adjustment->quantity;
                    $operation = 'Subtraction';
                }
            } else {
                // Check if subtraction would cause negative stock
                if ($adjustment->type === 'subtraction' && $adjustment->quantity > $stock->sunil_steel) {
                    return redirect()->route('stocks-adjustment.index')->with('error', 'Subtraction quantity exceeds available stock.');
                }
                // Perform stock adjustment
                if ($adjustment->type === 'addition') {
                    $stock->sunil_steel += $adjustment->quantity;
                    $operation = 'Addition';
                } else {
                    $stock->sunil_steel -= $adjustment->quantity;
                    $operation = 'Subtraction';
                }
            }



            $stock->save();

            // Mark adjustment as approved
            $adjustment->update(['status' => 'approved']);

            StockTransactionService::record([
                'user_id' => $adjustment->user_id,
                'warehouse_id' => $adjustment->warehouse_id,
                'customer_id' =>  null,
                'refrence_id' =>  null,
                'item_id' => $adjustment->item_name_id,
                'size_id' => $adjustment->size_id,
                'length' =>  $adjustment->length,
                'quantity' => $adjustment->quantity,
                'type' => 'Stock Adjustment',
                'operation' => $operation,
                'remark' => $adjustment->remark,
            ]);

            return redirect()->route('stocks-adjustment.index')->with('success', 'Stock Adjustment approved successfully!');
        } catch (\Exception $e) {
            Log::error('Stock Adjustment Error: ' . $e->getMessage());

            return redirect()->route('stocks-adjustment.index')->with('error', 'Something went wrong while approving stock adjustment.');
        }
    }

    public function approve_all_stocks_adjustment()
    {
        try {
            $adjustments = StockAdjustment::where('status', 'Pending')->get();

            if ($adjustments->isEmpty()) {
                return redirect()
                    ->route('stocks-adjustment.index')
                    ->with('info', 'No Pending Stock Adjustment To Approve.');
            }

            foreach ($adjustments as $adjustment) {
                $stock = Stock::where('item_id', $adjustment->item_name_id)
                    ->where('size_id', $adjustment->size_id)
                    ->whereRaw('CAST(length AS CHAR) = ?', [$adjustment->length])
                    ->first();

                if (!$stock) {
                    return redirect()->route('stocks-adjustment.index')->with('error', 'Stock record not found for adjustment.');
                }

                if ($adjustment->warehouse_id == 1) {
                    // Check if subtraction would cause negative stock
                    if ($adjustment->type === 'subtraction' && $adjustment->quantity > $stock->sunil_sponge) {
                        return redirect()->route('stocks-adjustment.index')->with('error', 'Subtraction quantity exceeds available stock.');
                    }
                } else {
                    // Check if subtraction would cause negative stock
                    if ($adjustment->type === 'subtraction' && $adjustment->quantity > $stock->sunil_steel) {
                        return redirect()->route('stocks-adjustment.index')->with('error', 'Subtraction quantity exceeds available stock.');
                    }
                }
            }

            foreach ($adjustments as $adjustment) {
                // dd($adjustment);
                $stock = Stock::where('item_id', $adjustment->item_name_id)
                    ->where('size_id', $adjustment->size_id)
                    ->whereRaw('CAST(length AS CHAR) = ?', [$adjustment->length])
                    ->first();


                if ($adjustment->warehouse_id == 1) {
                    // Perform stock adjustment
                    if ($adjustment->type === 'addition') {
                        $stock->sunil_sponge += $adjustment->quantity;
                        $operation = 'Addition';
                    } else {
                        $stock->sunil_sponge -= $adjustment->quantity;
                        $operation = 'Subtraction';
                    }
                } else {

                    // Perform stock adjustment
                    if ($adjustment->type === 'addition') {
                        $stock->sunil_steel += $adjustment->quantity;
                        $operation = 'Addition';
                    } else {
                        $stock->sunil_steel -= $adjustment->quantity;
                        $operation = 'Subtraction';
                    }
                }

                $stock->save();

                // Mark adjustment as approved
                $adjustment->update(['status' => 'approved']);

                StockTransactionService::record([
                    'user_id' => $adjustment->user_id,
                    'warehouse_id' => $adjustment->warehouse_id,
                    'customer_id' =>  null,
                    'refrence_id' =>  null,
                    'item_id' => $adjustment->item_name_id,
                    'size_id' => $adjustment->size_id,
                    'length' =>  $adjustment->length,
                    'quantity' => $adjustment->quantity,
                    'type' => 'Stock Adjustment',
                    'operation' => $operation,
                    'remark' => $adjustment->remark,
                ]);
            }


            return redirect()->route('stocks-adjustment.index')->with('success', 'Stock Adjustment approved successfully!');
        } catch (\Exception $e) {
            Log::error('Stock Adjustment Error: ' . $e->getMessage());

            return redirect()->route('stocks-adjustment.index')->with('error', 'Something went wrong while approving stock adjustment.');
        }
    }


    public function create_approve()
    {
        $stocks = StockAdjustment::with([
            'itemName' => function ($q) {
                $q->withTrashed();
            },
            'size' => function ($q) {
                $q->withTrashed();
            },
            'warehouse'
        ])
            ->where('status', 'Pending')
            ->latest('updated_at')
            ->get();

        if ($stocks->isEmpty()) {
            return redirect()
                ->route('stocks-adjustment.index')
                ->with('info', 'No Pending Stock Adjusment To Approve.');
        }

        return view('stocks_adjustment.approve_individual_stock_adj', compact('stocks'));
    }


    public function store_approve_stock_adj(Request $request)
    {
        try {

            // 1️⃣ Validate Selected IDs
            if (empty($request->selected_ids)) {
                return back()->with('error', 'Please select at least one adjustment to approve.');
            }

            $adjustmentIds = $request->selected_ids;

            // 2️⃣ Fetch Only Selected Pending Adjustments
            $adjustments = StockAdjustment::whereIn('id', $adjustmentIds)
                ->where('status', 'Pending')
                ->get();

            if ($adjustments->isEmpty()) {
                return redirect()->route('stocks-adjustment.index')
                    ->with('info', 'No pending stock adjustments selected.');
            }

            $errors = [];

            // 3️⃣ Pre-Validation (Negative stock check)
            foreach ($adjustments as $adj) {

                $stock = Stock::where('item_id', $adj->item_name_id)
                    ->where('size_id', $adj->size_id)
                    ->whereRaw('CAST(length AS CHAR) = ?', [$adj->length])
                    ->first();

                if (!$stock) {
                    $errors[] = "Stock not found for item {$adj->item_name_id}, size {$adj->size_id}, length {$adj->length}.";
                    continue;
                }

                // Check negative subtraction
                if ($adj->type == 'subtraction') {

                    if ($adj->warehouse_id == 1) {
                        if ($adj->quantity > $stock->sunil_sponge) {
                            $errors[] = "Subtraction exceeds available Inventory Management stock.";
                        }
                    } else {
                        if ($adj->quantity > $stock->sunil_steel) {
                            $errors[] = "Subtraction exceeds available Inventory Management stock.";
                        }
                    }
                }
            }

            if (!empty($errors)) {
                return back()->with('errors_list', $errors);
            }

            // 4️⃣ Perform Actual Adjustment
            foreach ($adjustments as $adj) {

                $stock = Stock::where('item_id', $adj->item_name_id)
                    ->where('size_id', $adj->size_id)
                    ->whereRaw('CAST(length AS CHAR) = ?', [$adj->length])
                    ->first();

                // Update stock
                if ($adj->warehouse_id == 1) {
                    if ($adj->type == 'addition') {
                        $stock->sunil_sponge += $adj->quantity;
                        $op = "Addition";
                    } else {
                        $stock->sunil_sponge -= $adj->quantity;
                        $op = "Subtraction";
                    }
                } else {
                    if ($adj->type == 'addition') {
                        $stock->sunil_steel += $adj->quantity;
                        $op = "Addition";
                    } else {
                        $stock->sunil_steel -= $adj->quantity;
                        $op = "Subtraction";
                    }
                }

                $stock->save();

                // Mark as approved
                $adj->update(['status' => 'Approved']);

                // Record Transaction
                StockTransactionService::record([
                    'user_id'       => $adj->user_id,
                    'warehouse_id'  => $adj->warehouse_id,
                    'customer_id'   => null,
                    'refrence_id'   => null,
                    'item_id'       => $adj->item_name_id,
                    'size_id'       => $adj->size_id,
                    'length'        => $adj->length,
                    'quantity'      => $adj->quantity,
                    'type'          => 'Stock Adjustment',
                    'operation'     => $op,
                    'remark'        => $adj->remark,
                ]);
            }

            return redirect()->route('stocks-adjustment.index')
                ->with('success', 'Stock adjustments approved successfully!');
        } catch (\Exception $e) {

            Log::error("Stock Adjustment Approve Error", [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return back()->with('error', 'Something went wrong while approving stock adjustments.');
        }
    }
}

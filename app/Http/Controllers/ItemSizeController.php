<?php

namespace App\Http\Controllers;

use App\Exports\ItemSizeExport;
use App\Models\DispatchItem;
use App\Models\ItemGroup;
use App\Models\ItemSize;
use App\Models\ItemName;
use App\Models\RollingProgram;
use App\Models\RollingProgramItem;
use App\Models\SaudaItem;
use App\Models\Stock;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ItemSizeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ItemSize-Index', ['only' => ['index']]);
        $this->middleware('permission:ItemSize-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ItemSize-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:ItemSize-InActive', ['only' => ['destroy']]);
        $this->middleware('permission:ItemSize-Active', ['only' => ['activate']]);
        $this->middleware('permission:ItemSize-View', ['only' => ['show']]);
    }

    public function index()
    {
        $masters = ItemSize::with([
            'item_name' => function ($item) {
                $item->withTrashed();
            }
        ])->withTrashed()->latest('updated_at')->get();


        $groups = ItemGroup::pluck('item_master_id')->flatten()->toArray();

        return view('item_master.item_size.index', compact(
            'masters',
            'groups'
        ));
    }

    public function create()
    {
        $itemNames = ItemName::latest('id')->get();
        return view('item_master.item_size.create', compact('itemNames'));
    }

    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'item_name_id' => 'required|exists:item_names,id',
            'size' => 'required|string|max:100',
            'weight' => 'nullable|numeric',
            // 'price' => 'required|numeric',
            'remark' => 'nullable|string|max:255',
        ]);

        // Check if the item size already exists for the given item name
        $existingItemSize = ItemSize::where('item_name_id', $request->item_name_id)
            ->where('size', $request->size)
            // ->where('weight', $request->weight)
            ->withTrashed()
            ->first();

        if ($existingItemSize) {
            return redirect()->back()->with(['error' => 'Item size already exists for this item name.']);
        }


        ItemSize::create($request->only('item_name_id', 'size', 'weight', 'price', 'remark'));

        return redirect()->route('item-size.index')->with('success', 'Item size created successfully.');
    }

    public function show(string $id)
    {
        $item = ItemSize::with([
            'item_name' => function ($item) {
                $item->withTrashed();
            }
        ])->withTrashed()->findOrFail($id);
        return view('item_master.item_size.show', compact('item'));
    }

    public function edit(string $id)
    {
        $item = ItemSize::with([
            'item_name' => function ($item) {
                $item->withTrashed();
            }
        ])->findOrFail($id);
        $itemNames = ItemName::latest('id')->get();
        return view('item_master.item_size.edit', compact('item', 'itemNames'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'item_name_id' => 'required|exists:item_names,id',
            'size' => 'required|string|max:100',
            'weight' => 'nullable|numeric',
            'remark' => 'nullable|string|max:255',
        ]);

        // Check if the item size already exists for the given item name
        $existingItemSize = ItemSize::whereNot('id', $id)
            ->where('size', $request->size)
            ->where('item_name_id', $request->item_name_id)
            // ->where('weight', $request->weight)
            ->withTrashed()
            ->exists();

        if ($existingItemSize) {
            return redirect()->back()->with(['error' => 'Item size already exists for this item name.']);
        }

        $item = ItemSize::findOrFail($id);
        $item->update($request->only('item_name_id', 'size', 'weight', 'price', 'remark'));

        return redirect()->route('item-size.index')->with('success', 'Item size updated successfully.');
    }

    public function destroy(string $id)
    {
        $item = ItemSize::findOrFail($id);

        // check sauda items exists
        $hasSauda = SaudaItem::where('size_id', $id)->exists();
        $hasDispatchItem = DispatchItem::where('size_id', $id)->exists();

        // check stock exists
        $hasStock = Stock::where('size_id', $id)->exists();
        $hasStockAdjustment = StockAdjustment::where('size_id', $id)->exists();
        $hasRollingProgram = RollingProgramItem::where('size_id', $id)->exists();

        // if sauda exists then check qty
        if ($hasSauda) {
            $remaining_qty = SaudaItem::where('size_id', $id)->sum('remaining');
            if ($remaining_qty > 0) {
                return redirect()
                    ->route('item-size.index')
                    ->with('error', 'Cannot inactive this item size because it is being used in Sales Order records.');
            }
            $cehck_status_remaining_qty = SaudaItem::whereIn('status', ['Approved', 'Pending'])->where('size_id', $id)->sum('remaining');
            if ($cehck_status_remaining_qty == 0) {
                return redirect()
                    ->route('item-size.index')
                    ->with('error', 'Cannot inactive this item size because it is being used in Sales Order records.');
            }
        }

        // if DispatchItem exists then check qty
        if ($hasDispatchItem) {
            $Disp_remaining_qty = DispatchItem::where('status', "Pending")
                ->where('size_id', $id)
                ->sum('dis_quantity');
            if ($Disp_remaining_qty >= 0) {
                return redirect()
                    ->route('item-size.index')
                    ->with('error', 'Cannot inactive this item size because it is being used in Dispatch Item records.');
            }
        }

        // if stock exists then check qty
        if ($hasStock) {
            $sumSteel = Stock::where('size_id', $id)->sum('sunil_steel');
            $sumSponge = Stock::where('size_id', $id)->sum('sunil_sponge');

            $stk_remaining_qty = $sumSteel + $sumSponge;

            if ($stk_remaining_qty > 0) {
                return redirect()
                    ->route('item-size.index')
                    ->with('error', 'Cannot inactive this item size because it is being used in stock.');
            }
        }

        // if hasStockAdjustment exists then check qty
        if ($hasStockAdjustment) {
            $StockAdjustment_remaining_qty = StockAdjustment::where('status', 'Pending')->where('size_id', $id)->sum('quantity');

            if ($StockAdjustment_remaining_qty > 0) {
                return redirect()
                    ->route('item-size.index')
                    ->with('error', 'Cannot inactive this item size because it is being used in stock transaction.');
            }
        }
        // if hasStockAdjustment exists then check qty
        if ($hasRollingProgram) {
            $hasRollingProgram_remaining_qty = RollingProgramItem::where('status', 'Pending')->where('size_id', $id)->sum('quantity');

            if ($hasRollingProgram_remaining_qty > 0) {
                return redirect()
                    ->route('item-size.index')
                    ->with('error', 'Cannot inactive this item size because it is being used in rolling program.');
            }
        }

        // safe delete
        $item->delete();

        return redirect()
            ->route('item-size.index')
            ->with('success', 'Item size inactivated successfully.');
    }


    public function activate(string $id)
    {
        $item = ItemSize::withTrashed()->findOrFail($id);

        if ($item->trashed()) {
            $item->restore();
            return redirect()->route('item-size.index')->with('success', 'Item size activated successfully.');
        }

        return redirect()->route('item-size.index')->with('info', 'Item size is already active.');
    }

    public function export()
    {
        // dd('hii');
        return Excel::download(new ItemSizeExport, 'Item-Size.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        $import = new \App\Imports\ItemSizeImport;
        Excel::import($import, $request->file('file'));

        if (!empty($import->errors)) {
            return back()->with('import_errors', $import->errors);
        }

        return back()->with('success', 'File imported successfully.');
    }

    // Fetch sizes by item_name_id
    // Get all sizes for an item_name_id
    public function getSizesByItem($item_id)
    {
        $sizes = \App\Models\ItemSize::where('item_name_id', $item_id)->get(['id', 'size']);
        return response()->json(['sizes' => $sizes]);
    }

    // Get weight for selected size (by ID)
    public function getWeightByItem($size_id)
    {
        $size = \App\Models\ItemSize::find($size_id);
        return $size
            ? response()->json(['weight' => [$size]])
            : response()->json(['weight' => []]);
    }
    public function getSizesByItemName($itemName)
    {
        $sizes = ItemSize::whereHas('item_name', function ($query) use ($itemName) {
            $query->where('name', $itemName);
        })->pluck('size');

        return response()->json(['sizes' => $sizes]);
    }
}

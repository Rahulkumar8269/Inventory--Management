<?php

namespace App\Http\Controllers;

use App\Exports\ItemNameExport;
use App\Imports\ItemNameImport;
use App\Models\ItemBasicPrice;
use App\Models\ItemBasicPriceStatus;
use App\Models\ItemBsicPrice;
use App\Models\ItemGroup;
use App\Models\ItemName;
use App\Models\ItemSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Svg\Tag\Rect;

class ItemNameController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ItemName-Index', ['only' => ['index']]);
        $this->middleware('permission:ItemName-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ItemName-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:ItemName-InActive', ['only' => ['destroy']]);
        $this->middleware('permission:ItemName-Active', ['only' => ['activate']]);
        $this->middleware('permission:ItemName-View', ['only' => ['show']]);
        $this->middleware('permission:ItemName-Import/Export', ['only' => ['import', 'export']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $items = ItemName::withTrashed()->latest('updated_at')->get();
        $prices = ItemBasicPrice::with(['itemName' => function ($query) {
            $query->withTrashed(); // ✅ correct spelling
        }])
            ->where('status', 'pending')
            ->latest('updated_at')
            ->get();

        $itemNames = ItemName::all();

        // dd($request->input('active_tab'));
        // If 'active_tab' exists in request, flash it to session for one-time use
        if ($request->has('active_tab')) {
            return redirect()->route('item-name.index')->with('active_tab', $request->input('active_tab'));
        }
        return view('item_master.item_name.index', compact('items', 'prices', 'itemNames'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('item_master.item_name.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:item_names,name',
            'price' => 'required|numeric',
            'item_group' => 'required|in:FSR,Light Channel,Heavy Channel',
            'remark' => 'nullable|string',
        ]);

        $data = ItemName::create([
            'name' => $request['name'],
            'price' => $request['price'],
            'item_group' => $request['item_group'],
            'date' => $request['date'],
            'remark' => $request['remark'] ?? null,
        ]);


        // Create a new ItemBsicPrice record
        // ItemBasicPrice::create([
        //     'user_id' => auth()->id(),
        //     'item_name_id' => $id,
        //     'price' => $request['price'],
        //     'rate' => 0, // Assuming rate is 0 by default, adjust as necessary
        // ]);

        return redirect()->route('item-name.index')->with('success', 'Item name created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = ItemName::withTrashed()->findOrFail($id);

        $prices = ItemBasicPriceStatus::with('user', 'itemName')->where('status', 'approved')->where('item_name_id', $item->id)->latest('updated_at')->get();
        // $prices = ItemBasicPrice::with('user', 'itemName')->where('item_name_id', $item->id)->latest('updated_at')->get();

        // dd($item->itemBasicPrices);
        return view('item_master.item_name.show', compact('item', 'prices'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = ItemName::findOrFail($id);
        return view('item_master.item_name.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:item_names,name,' . $id,
            'price' => 'required|numeric',
            'remark' => 'nullable|string',
        ]);

        $item = ItemName::findOrFail($id);
        if ($item->price != $validated['price']) {
            $item_data = ItemBasicPrice::where('item_name_id', $id)
                ->where('status', 'pending')
                ->first();

            if ($item_data) {
                return redirect()->route('item-name.index')
                    ->with('error', 'Previous pending price update exists. Please approve it first.');
            }

            // Create a new ItemBsicPrice record
            $ItemBasicPrice = ItemBasicPrice::create([
                'user_id' => auth()->id(),
                'item_name_id' => $id,
                'group' => $item->item_group,
                'old_price' => $item->price, // Assuming rate is 0 by default, adjust as necessary
                'new_price' => $request->price,
                'remark' => $request->remark,
            ]);

            $items = ItemName::where('item_group', $item->item_group)->get();

            foreach ($items as $item) {
                ItemBasicPriceStatus::create([
                    'user_id' => Auth::id(),
                    'basic_price_id' => $ItemBasicPrice->id,
                    'item_name_id' => $item->id,
                    'old_price' => $item->price,
                    'new_price' => $request->price,
                    'remark' => $request->remark,
                ]);
            }

            return redirect()->route('item-name.index')->with('success', 'Item name updated successfully. Please approve it.');
        } else {
            $item->remark = $validated['remark'];
            $item->save();
            return redirect()->route('item-name.index')->with('success', 'Item name updated successfully.');
        }

        // dd($item->price, $validated['price']);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $item = ItemName::find($id);

            if (!$item) {
                return redirect()->route('item-name.index')
                    ->with('error', 'Item not found.');
            }

            // Check for pending price
            $item_data = ItemBasicPrice::where('item_name_id', $id)
                ->where('status', 'pending')
                ->first();

            if ($item_data) {
                return redirect()->route('item-name.index')
                    ->with('error', 'Previous pending price update exists. Please approve or delete it first.');
            }

            // Delete related data
            ItemSize::where('item_name_id', $id)->delete();
            ItemGroup::where('item_name_id', $id)->delete();

            // Now delete main item
            $item->delete();

            return redirect()->route('item-name.index')
                ->with('success', 'Item name InActive successfully.');
        } catch (\Exception $e) {
            Log::error('Item InActive Error: ' . $e->getMessage());

            return redirect()->route('item-name.index')
                ->with('error', 'Failed to InActive item. Please try again.');
        }
    }

    /**
     * Activate the specified resource.
     */
    public function activate(string $id)
    {
        try {
            // Find main item (including soft-deleted ones)
            $item = ItemName::withTrashed()->findOrFail($id);

            if (!$item->trashed()) {
                return redirect()->route('item-name.index')
                    ->with('info', 'Item name is already active.');
            }

            // Restore main item
            $item->restore();

            // Restore related ItemSize and ItemGroup
            ItemSize::withTrashed()
                ->where('item_name_id', $id)
                ->restore();

            ItemGroup::withTrashed()
                ->where('item_name_id', $id)
                ->restore();

            return redirect()->route('item-name.index')
                ->with('success', 'Item name and related records activated successfully.');
        } catch (\Exception $e) {
            Log::error('Item Activation Error: ' . $e->getMessage());

            return redirect()->route('item-name.index')
                ->with('error', 'Failed to activate item. Please try again.');
        }
    }

    public function export()
    {
        return Excel::download(new ItemNameExport, 'Item-Names.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv',
        ]);

        $import = new \App\Imports\ItemNameImport;
        Excel::import($import, $request->file('file'));

        if (!empty($import->errors)) {
            return back()->with('import_errors', $import->errors)->with('active_tab', 'item-price');
        }

        return back()
            ->with('success', 'File imported successfully.')
            ->with('active_tab', 'item-price');
    }


    public function basic_price(Request $request, $id)
    {

        $item = ItemName::findOrFail($id);

        if ($item->price != $request['price']) {
            // dd('hii');
            // Create a new ItemBsicPrice record
            ItemBasicPrice::create([
                'user_id' => auth()->id(),
                'item_name_id' => $id,
                'old_price' => $item->price, // Assuming rate is 0 by default, adjust as necessary
                'new_price' => $request['price'],
                'remark' => $request['remark'],
            ]);
        }
        $item->update($request->only('date', 'price', 'remark'));

        return redirect()->route('dashboard')->with('success', 'Item basic price updated successfully.');
    }


    // app/Http/Controllers/ItemController.php
    public function getGroupPrice(Request $req)
    {
        // Fetch first item with the given group_id
        $item = ItemName::where('item_group', $req->group_id)->first();
        if ($item) {
            // Return the price as JSON
            return response()->json([
                'price' => $item->price
            ]);
        }

        // If not found, return price as 0
        return response()->json([
            'price' => 0
        ]);
    }
}

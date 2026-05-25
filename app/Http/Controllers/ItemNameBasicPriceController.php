<?php

namespace App\Http\Controllers;

use App\Models\ItemBasicPrice;
use App\Models\ItemBasicPriceStatus;
use App\Models\ItemGroup;
use App\Models\ItemName;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ItemNameBasicPriceController extends Controller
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
        $item_name = ItemName::where('id', $req->item_name_id)->first();

        $check = ItemBasicPrice::where('item_name_id', $req->item_name_id)->where('status', 'pending')->first();

        if ($check) {
            return redirect()
                ->route('item-name.index')
                ->with('error',  $item_name->name . ' is still pending. Please approve it first.')
                ->with('active_tab', 'item-price');
        }

        return view('item_master.item_price.create', compact('item_name'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'price' => 'required|numeric',
            'remark' => 'nullable|string',
        ]);

        $item_name = ItemName::findOrFail($request->item_name_id);



        $ItemBasicPrice =  ItemBasicPrice::create([
            'user_id' => Auth::id(),
            'item_name_id' => $request->item_name_id,
            'group' => $item_name->item_group,
            'old_price' => $item_name->price,
            'new_price' => $request->price,
            'remark' => $request->remark,
        ]);

        $items = ItemName::where('item_group', $item_name->item_group)->get();

        foreach ($items as $item) {
            ItemBasicPriceStatus::create([
                'user_id' => Auth::id(),
                'basic_price_id' => $ItemBasicPrice->id,
                'item_name_id' => $item->id,
                'old_price' => $item_name->price,
                'new_price' => $request->price,
                'remark' => $request->remark,
            ]);
        }

        return redirect()->route('item-name.index')
            ->with('success', 'Item price created successfully.')
            ->with('active_tab', 'item-price');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $item = ItemBasicPrice::with([
            'itemName'
        ])->findOrFail($id);

        $prices = ItemBasicPrice::with([
            'user',
            'itemName'
        ])
            ->whereNot('id', $id)
            ->where('item_name_id', $item->item_name_id)
            ->get();
        // dd($item->itemBasicPrices);
        return view('item_master.item_price.show', compact('item', 'prices'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $item = ItemBasicPrice::with('itemName')->findOrFail($id);
        return view('item_master.item_price.edit', compact('item',));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'price' => 'required|numeric',        // New price
            'remark' => 'nullable|string',
        ]);

        // Create a new ItemBsicPrice record
        ItemBasicPrice::where('id', $id)->update([
            'new_price' => $request->price,
            'remark' => $request->remark,
        ]);

        $price_data = ItemBasicPrice::where('id', $id)->first();

        $item_basicPrice = ItemBasicPriceStatus::where('basic_price_id', $id);
        if ($item_basicPrice->exists()) {
            $item_basicPrice->delete();
        }


        $items = ItemName::where('item_group', $price_data->group)->get();

        foreach ($items as $item) {
            $item_name = ItemName::findOrFail($item->id);
            ItemBasicPriceStatus::create([
                'user_id' => Auth::id(),
                'basic_price_id' => $price_data->id,
                'item_name_id' => $item->id,
                'old_price' => $item_name->price,
                'new_price' => $request->price,
                'remark' => $request->remark,
            ]);
        }

        return redirect()->route('item-name.index')
            ->with('success', 'Item price updated successfully.')
            ->with('active_tab', 'item-price');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = ItemBasicPrice::findOrFail($id);
        $item->delete();

        $item_basicPrice = ItemBasicPriceStatus::where('basic_price_id', $id);
        if ($item_basicPrice->exists()) {
            $item_basicPrice->delete();
        }


        return redirect()->route('item-name.index')
            ->with('success', 'Item price delete successfully.')
            ->with('active_tab', 'item-price');
    }


    public function approve($id)
    {
        $item = ItemBasicPrice::findOrFail($id);
        // Get all entries for the same item_name_id, including itemName relation
        $all_items = ItemBasicPrice::with('itemName')
            ->whereNot('id', $id)
            ->where('item_name_id', $item->item_name_id)
            ->get();
        // dd($all_items);

        // Check if any item is still pending
        foreach ($all_items as $all_item) {
            if ($all_item->status !== 'approved') {
                return redirect()
                    ->route('item-name.index')
                    ->with('error', ' One more item of ' . $all_item->itemName->name . 'is still pending. Please approve it first.')
                    ->with('active_tab', 'item-price');
            }
        }

        $user_id = Auth::user()->id;

        $item->update([
            'user_id' => $user_id,
            'status'  => 'approved'
        ]);

        ItemBasicPriceStatus::where('basic_price_id', $id)->update([
            'status'  => 'approved'
        ]);

        $item_name = ItemName::where('id', $item->item_name_id)->first();
        $item_name->update(['remark' => $item->remark]);

        ItemName::where('item_group', $item_name->item_group)->update(['price' => $item->new_price, 'remark' => $item->remark]);

        return redirect()
            ->route('item-name.index')
            ->with('success', 'Item price approved successfully.')
            ->with('active_tab', 'item-price');
    }



    public function all_prices_approve(Request $request)
    {
        Log::info("🔍 Starting all_prices_approve process...");

        // ✅ ASCENDING order (oldest → latest)
        $grouped = ItemBasicPrice::with('itemName')
            ->where('status', 'pending')   // सिर्फ pending records
            ->orderBy('updated_at', 'asc') // ascending order
            ->get()
            ->groupBy('item_name_id');

        if ($grouped->isEmpty()) {
            Log::warning("⚠️ No pending item prices found for approval.");
            return redirect()
                ->route('item-name.index')
                ->with('error', 'No pending item prices found.')
                ->with('active_tab', 'item-price');
        }

        $approved = [];
        $skipped = [];

        foreach ($grouped as $item_name_id => $records) {
            Log::info("Processing item_name_id={$item_name_id}, total_records={$records->count()}");

            $pendingRecords = $records->where('status', 'pending');

            // ❌ Case: More than 1 pending → Skip group
            if ($pendingRecords->count() > 1) {
                $name = optional($records->first()->itemName)->name ?? 'Unknown';
                $skipped[] = $name;
                Log::warning("⏭️ Skipped item: {$name}, multiple pending records found.");
                continue;
            }



            // ✅ Case: Exactly one pending → Approve it
            if ($pendingRecords->count() === 1) {
                $latest = $pendingRecords->first();
                // dd($latest);

                $latest->update(['status' => 'approved']);

                ItemBasicPriceStatus::where('basic_price_id', $latest->id)->update([
                    'status'  => 'approved'
                ]);
                // पूरे item_name update करो
                ItemName::where('id', $item_name_id)->update([
                    'remark' => $latest->remark,
                ]);

                // ✅ पूरे group की prices update करो
                $item_name = ItemName::find($item_name_id);
                if ($item_name) {
                    ItemName::where('item_group', $item_name->item_group)
                        ->update(['price' => $latest->new_price, 'remark' => $latest->remark]);
                }

                $name = optional($latest->itemName)->name ?? 'Unknown';
                $approved[] = $name;

                Log::info("✅ Approved record for item: {$name}, new_price={$latest->new_price}");
                continue;
            }

            // ❌ Case: कोई pending नहीं मिला
            $name = optional($records->first()->itemName)->name ?? 'Unknown';
            Log::info("ℹ️ No pending records for item: {$name}, skipping...");
        }

        // 📢 Final message
        $msg = '';
        if ($approved) {
            $msg .= count($approved) . ' item(s) approved. ';
            Log::info("🎉 Approved items: " . implode(', ', $approved));
        }
        if ($skipped) {
            $msg .= 'Skipped (multiple pending): ' . implode(', ', $skipped);
            Log::warning("⚠️ Skipped items: " . implode(', ', $skipped));
        }
        if (!$approved && !$skipped) {
            $msg = 'No updates performed.';
            Log::info("ℹ️ No approvals or skips performed.");
        }

        Log::info("✅ all_prices_approve process completed.");

        return redirect()
            ->route('item-name.index')
            ->with($approved ? 'success' : 'error', $msg)
            ->with('active_tab', 'item-price');
    }
}

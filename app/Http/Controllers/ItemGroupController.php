<?php

namespace App\Http\Controllers;

use App\Models\ItemGroup;
use App\Models\ItemMaster;
use App\Models\ItemName;
use App\Models\ItemSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ItemGroupController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:ItemCategory-Index', ['only' => ['index']]);
        $this->middleware('permission:ItemCategory-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:ItemCategory-Delete', ['only' => ['destroy']]);
        // $this->middleware('permission:ItemCategory-Active', ['only' => ['activate']]);
        $this->middleware('permission:ItemCategory-View', ['only' => ['show']]);
    }

    public function index()
    {
        $groups = ItemGroup::with([
            'item_name' => function ($item) {
                $item->withTrashed();
            },
            // 'item_master' => function ($item) {
            //     $item->withTrashed();
            // },
        ])->latest()->get();

        // Add sizes for each item_group
        $groups->map(function ($item) {
            $item->size = ItemSize::whereIn('id', $item->item_master_id ?? [])->pluck('size')->toArray();
            return $item;
        });


        $itemNames = ItemName::all();
        return view('item_master.item_group.index', compact('groups', 'itemNames'));
    }

    public function create(Request $request)
    {
        // dd($request->all());
        // $group_name = $request->group_name;
        $item_name = ItemName::findOrFail($request->item_name_id);
        // Get all groups for selected item_name_id
        $groups = ItemGroup::where('item_name_id', $request->item_name_id)->get();

        // Flatten all item_master_id arrays into one array
        $old_item_ids = collect($groups)->flatMap(function ($group) {
            return $group->item_master_id ?? [];
        })->unique()->values()->all();

        // Now fetch ItemSize records that are NOT in $old_item_ids
        $itemNames = ItemSize::with('item_name')
            ->where('item_name_id', $request->item_name_id)
            ->whereNotIn('id', $old_item_ids)
            ->get();
        if ($itemNames->count() == 0) {
            return redirect()->route('item-group.index')->with('error', 'All sizes of this item are categorized.');
        }
        // dd($itemNames);


        return view('item_master.item_group.create', compact('itemNames', 'item_name'));
    }

    public function store(Request $request)
    {
        // dd($request);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:item_groups,name',
            'item_name_id' => 'required|exists:item_names,id',
            'item_master_id' => 'required|array',
            'item_master_id.*' => 'exists:item_sizes,id',
            'rate' => 'required|numeric',
            'remark' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Optional: update price on ItemSize if needed
            foreach ($validated['item_master_id'] as $id) {
                $item_size = ItemSize::find($id);

                if ($item_size) {
                    $item_size->price = $validated['rate'];
                    $item_size->remark = $validated['remark'];
                    $item_size->save(); // 🔒 Save is required
                }
            }

            $item = ItemName::where('id', $validated['item_name_id'])->first();

            // Create the item group (item_master_id is casted to array in model)
            ItemGroup::create([
                'item_name_id' => $validated['item_name_id'],
                'item_master_id' => $validated['item_master_id'],
                'name' => $validated['name'],
                'price' => $item->price,
                'rate' => $validated['rate'],
                'remark' => $validated['remark'] ?? null,
            ]);

            DB::commit();

            return redirect()->route('item-group.index')->with('success', 'Item group created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->withErrors(['error' => 'Something went wrong: ' . $e->getMessage()]);
        }
    }

    public function show(string $id)
    {
        $item = ItemGroup::with(['item_name' => function ($item) {
            $item->withTrashed();
        }])->withTrashed()->findOrFail($id);

        $sizes = ItemSize::whereIn('id', $item->item_master_id)->get();

        return view('item_master.item_group.show', compact('item', 'sizes'));
    }

    public function edit(string $id)
    {
        $item = ItemGroup::with(['item_name' => function ($item) {
            $item->withTrashed();
        }])->findOrFail($id);

        // Get all groups for selected item_name_id
        $groups = ItemGroup::where('item_name_id', $item->item_name_id)->get();

        // Flatten all item_master_id arrays into one array
        $old_item_ids = collect($groups)->flatMap(function ($group) {
            return $group->item_master_id ?? [];
        })->unique()->values()->all();


        $itemNames = ItemSize::with('item_name')->where('item_name_id', $item->item_name_id)->get();

        return view('item_master.item_group.edit', compact('item', 'itemNames', 'old_item_ids'));
    }



    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:item_groups,name,' .
                $id,
            'item_name_id' => 'required|exists:item_names,id',
            'item_master_id' => 'required|array',
            'item_master_id.*' => 'exists:item_sizes,id',
            'rate' => 'required|numeric',
            'remark' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $itemGroup = ItemGroup::findOrFail($id);

            // Update all selected item sizes with the new rate
            foreach ($validated['item_master_id'] as $sizeId) {
                $itemSize = ItemSize::find($sizeId);
                if ($itemSize) {
                    $itemSize->price = $validated['rate'];
                    $itemSize->save();
                }
            }

            $item = ItemName::where('id', $validated['item_name_id'])->first();


            // Update the item group
            $itemGroup->update([
                'name' => $validated['name'],
                'item_name_id' => $validated['item_name_id'],
                'item_master_id' => $validated['item_master_id'], // casted to JSON
                'price' => $item->price,
                'rate' => $validated['rate'],
                'remark' => $validated['remark'] ?? null,
            ]);

            $all_size_ids = ItemSize::where('item_name_id', $item->id)->pluck('id');
            $used_size_ids = ItemGroup::where('item_name_id', $item->id)->pluck('item_master_id')->flatten();
            // Ensure both are collections of integers
            $all_size_ids = $all_size_ids->values();
            $used_size_ids = $used_size_ids->values();

            // Get only unused sizes
            $unused_size_ids = $all_size_ids->diff($used_size_ids);

            // Update price = 0 for all unused sizes
            ItemSize::whereIn('id', $unused_size_ids)->update(['price' => 0]);


            DB::commit();

            return redirect()->route('item-group.index')->with('success', 'Item group updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with(['error' => 'Update failed: ' . $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        $item = ItemGroup::findOrFail($id);
        $item->forceDelete();

        return redirect()->route('item-group.index')->with('success', 'Item group inactivated successfully.');
    }

    public function activate(string $id)
    {
        $item = ItemGroup::withTrashed()->findOrFail($id);

        if ($item->trashed()) {
            $item->restore();
            return redirect()->route('item-group.index')->with('success', 'Item group activated successfully.');
        }

        return redirect()->route('item-group.index')->with('info', 'Item group is already active.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ItemSize;
use App\Models\ItemName;
use Illuminate\Http\Request;

class ItemMasterController extends Controller
{
     
    public function index()
    {
        $masters = ItemSize::with(['item_name' => function ($item) {
            $item->withTrashed();
        }])->withTrashed()->latest()->get();
        return view('item_master.item_master.index', compact('masters'));
    }

    public function create()
    {
        $itemNames = ItemName::all();
        return view('item_master.item_master.create', compact('itemNames'));
    }

    public function store(Request $request)
    {
        // Validate the request data
        $request->validate([
            'item_name_id' => 'required|exists:item_names,id',
            'size' => 'required|string|max:100',
            'weight' => 'required|numeric',
            'price' => 'required|numeric',
            'remark' => 'nullable|string|max:255',
        ]);

        ItemSize::create($request->only('item_name_id', 'size', 'weight', 'price', 'remark'));

        return redirect()->route('item-master.index')->with('success', 'Item master created successfully.');
    }

    public function show(string $id)
    {
        $item = ItemSize::with(['item_name' => function ($item) {
            $item->withTrashed();
        }])->withTrashed()->findOrFail($id);
        return view('item_master.item_master.show', compact('item'));
    }

    public function edit(string $id)
    {
        $item = ItemSize::with(['item_name' => function ($item) {
            $item->withTrashed();
        }])->findOrFail($id);
        $itemNames = ItemName::all();
        return view('item_master.item_master.edit', compact('item', 'itemNames'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'item_name_id' => 'required|exists:item_names,id',
            'size' => 'required|string|max:100',
            'weight' => 'required|numeric',
            'price' => 'required|numeric',
            'remark' => 'nullable|string|max:255',
        ]);

        $item = ItemSize::findOrFail($id);
        $item->update($request->only('item_name_id', 'size', 'weight', 'price', 'remark'));

        return redirect()->route('item-master.index')->with('success', 'Item master updated successfully.');
    }

    public function destroy(string $id)
    {
        $item = ItemSize::findOrFail($id);
        $item->delete();

        return redirect()->route('item-master.index')->with('success', 'Item master inactivated successfully.');
    }

    public function activate(string $id)
    {
        $item = ItemSize::withTrashed()->findOrFail($id);

        if ($item->trashed()) {
            $item->restore();
            return redirect()->route('item-master.index')->with('success', 'Item master activated successfully.');
        }

        return redirect()->route('item-master.index')->with('info', 'Item master is already active.');
    }
    
}



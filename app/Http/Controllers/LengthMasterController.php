<?php

namespace App\Http\Controllers;

use App\Models\LengthMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LengthMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lengths = LengthMaster::withTrashed()->latest('updated_at')->get();

        return view('length.index', compact('lengths'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request) {}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'length' => 'required|string|unique:length_masters,length',
            'date' => 'nullable|date',
            'remark' => 'nullable|string|max:255',
        ]);

        LengthMaster::create([
            'length' => $request->length,
            'date' => $request->date,
            'remark' => $request->remark,
        ]);

        return redirect()->route('length.index')->with('success', 'Length created successfully.');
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'length' => 'required|string|unique:length_masters,length,' . $id,
            'date' => 'nullable|date',
            'remark' => 'nullable|string|max:255',
        ]);

        $length = LengthMaster::findOrFail($id);

        $length->update([
            'length' => $request->length,
            'date' => $request->date,
            'remark' => $request->remark,
        ]);

        return redirect()->route('length.index')->with('success', 'Length updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $length = LengthMaster::find($id);

            if ($length) {
                // Delete main Sauda
                $length->delete();

                return redirect()->route('length.index')->with('success', 'Length InActive successfully.');
            } else {
                return redirect()->route('length.index')->with('error', 'Length not found.');
            }
        } catch (\Exception $e) {
            Log::error('Sauda Delete Error: ' . $e->getMessage());
            return redirect()->route('length.index')->with('error', 'Failed to InActive Length.');
        }
    }


    /**
     * Activate the specified resource.
     */
    public function activate(string $id)
    {
        try {
            // Find main item (including soft-deleted ones)
            $item = LengthMaster::withTrashed()->findOrFail($id);

            if (!$item->trashed()) {
                return redirect()->route('length.index')
                    ->with('info', 'Item name is already active.');
            }

            // Restore main item
            $item->restore();

            return redirect()->route('length.index')
                ->with('success', 'Length activated successfully.');
        } catch (\Exception $e) {
            Log::error('Item Activation Error: ' . $e->getMessage());

            return redirect()->route('length.index')
                ->with('error', 'Failed to activate item. Please try again.');
        }
    }
}

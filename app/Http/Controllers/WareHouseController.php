<?php

namespace App\Http\Controllers;

use App\Models\CityStateModel;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class WareHouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $warehouses = Warehouse::latest('updated_at')->get();
        return view('settings.warehouse.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $state_list = CityStateModel::select('state')
            ->distinct()
            ->get();
        // dd($state_list);    
        return view('settings.warehouse.create', compact('state_list'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $req)
    {
        $validated = $req->validate([
            'prefix'   => 'required|string|max:255|unique:warehouses,prefix',
            'name'     => 'required|string|max:255|unique:warehouses,name',
            'gst'      => 'required|string|size:15',
            'pan'      => 'required|string|size:10',
            'tan'      => 'nullable|string|size:10',
            'address'  => 'required|string|max:255',
            'pincode'  => 'required|string|size:6',
            'state'    => 'required|string|max:255',
            'city'     => 'required|string|max:255',
        ]);

        Warehouse::create($validated);

        return redirect()->route('warehouse.index')->with('success', 'Warehouse created successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $warehouse = Warehouse::findOrFail($id);
        return view('settings.warehouse.show', compact('warehouse'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $warehouse = Warehouse::findOrfail($id);
        $state_list = CityStateModel::select('state')
            ->distinct()
            ->get();

        $city_lists = CityStateModel::where('state', $warehouse->state)->select('city')
            ->distinct()
            ->get();

        $address =  $warehouse->address;
        $state =  $warehouse->state;
        $city =  $warehouse->city;

        return view('settings.warehouse.edit', compact(
            'warehouse',
            'state_list',
            'city_lists',
            'address',
            'state',
            'city',
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $req, string $id)
    {
        $warehouse = Warehouse::findOrFail($id);

        $req->validate([
            'prefix' => 'required|string|max:255|unique:warehouses,prefix,' . $id,
            'name' => 'required|string|max:255|unique:warehouses,name,' . $id,
            'gst' => 'required|string|max:15',
            'pan' => 'required|string|max:10',
            'tan' => 'nullable|string|size:10',
            'address' => 'required|string|max:255',
            'pincode' => 'required|string|max:6',
            'state' => 'required|string|max:255',
            'city' => 'required|string|max:255',
        ]);

        $warehouse->update([
            'prefix' => $req->prefix,
            'name' => $req->name,
            'gst' => $req->gst,
            'pan' => $req->pan,
            'tan' => $req->tan,
            'address' => $req->address,
            'pincode' => $req->pincode,
            'state' => $req->state,
            'city' => $req->city,
        ]);

        return redirect()->route('warehouse.index')->with('success', 'WareHouse updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $WareHouse = Warehouse::findOrFail($id);
        $WareHouse->delete();

        return redirect()->route('warehouse.index')->with('success', 'WareHouse deleted successfully.');
    }
}

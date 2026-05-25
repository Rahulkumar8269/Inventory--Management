<?php

namespace App\Http\Controllers;

use App\Models\CityStateModel;
use App\Models\Customer;
use App\Models\Party;
use App\Models\PartyContactPerson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class PartyController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Party-Index', ['only' => ['index']]);
        $this->middleware('permission:Party-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Party-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Party-View', ['only' => ['show']]);
    }


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $parties = Party::latest('updated_at')->get();

        return view('party.index', compact('parties'));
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
        return view('party.create', compact('state_list'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ✅ Validation Rules
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255|unique:parties,name',
            'phone'            => 'required|digits:10|unique:parties,phone',
            'email'            => 'nullable|email|unique:parties,email',
            'gst_no'           => 'nullable|string|max:30|unique:parties,gst_no',
            'pan_no'           => 'nullable|string|max:20|unique:parties,pan_no',
            'invoice_address'  => 'nullable|string|max:255',
            'invoice_city'     => 'nullable|string|max:100',
            'invoice_state'    => 'nullable|string|max:100',
            'invoice_pincode'  => 'nullable|digits:6',
        ]);

        // ❌ If validation fails
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // ✅ Save Data
            $party =  Party::create([
                'name'             => $request->name,
                'phone'            => $request->phone,
                'email'            => $request->email,
                'gst_no'           => $request->gst_no,
                'pan_no'           => $request->pan_no,
                'invoice_address'  => $request->invoice_address,
                'invoice_city'     => $request->invoice_city,
                'invoice_state'    => $request->invoice_state,
                'invoice_pincode'  => $request->invoice_pincode,
            ]);

            // ✅ Store Contact Persons
            if ($request->filled('contactname')) {
                foreach ($request->contactname as $index => $name) {
                    if (!empty($name)) {
                        PartyContactPerson::create([
                            'party_id'        => $party->id,
                            'contact_name'       => $name,
                            'contact_department' => $request->contactdepartment[$index] ?? null,
                            'contact_mobile'     => $request->contactmobile[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('party.index')
                ->with('success', 'Party created successfully!');
        } catch (\Exception $e) {
            // 📝 Log the actual error
            Log::error('Party store failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all(),
            ]);

            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            // ✅ Find Party record
            $party = Party::findOrFail($id);

            // ✅ Fetch related contact persons
            $persons = PartyContactPerson::where('party_id', $id)->get();

            return view('party.show', compact('party', 'persons'));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // 🚨 Party not found
            Log::warning('Party not found for show: ' . $e->getMessage(), [
                'party_id' => $id,
            ]);

            return redirect()->route('party.index')
                ->with('error', 'Party not found.');
        } catch (\Exception $e) {
            // 📝 Log any unexpected error
            Log::error('Error loading party show page: ' . $e->getMessage(), [
                'party_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('party.index')
                ->with('error', 'Something went wrong while loading party details.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            // ✅ Fetch Party record
            $party = Party::findOrFail($id);

            // ✅ State list
            $state_list = CityStateModel::select('state')
                ->distinct()
                ->get();

            // ✅ City list based on selected state
            $inv_city_list = CityStateModel::where('state', $party->invoice_state)
                ->select('city')
                ->distinct()
                ->get();

            // ✅ Invoice address info
            $invoice_address = $party->invoice_address;
            $invoice_state   = $party->invoice_state;
            $invoice_city    = $party->invoice_city;

            // ✅ Contact persons
            $persons = PartyContactPerson::where('party_id', $id)->get();

            return view('party.edit', compact(
                'party',
                'state_list',
                'inv_city_list',
                'invoice_address',
                'invoice_state',
                'invoice_city',
                'persons',
            ));
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // 🚨 Party not found
            Log::warning('Party not found for edit: ' . $e->getMessage(), [
                'party_id' => $id,
            ]);
            return redirect()->route('party.index')
                ->with('error', 'Party not found.');
        } catch (\Exception $e) {
            // 📝 Log any other unexpected error
            Log::error('Error loading party edit page: ' . $e->getMessage(), [
                'party_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('party.index')
                ->with('error', 'Something went wrong while loading the edit page.');
        }
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // ✅ Find the record first
        $party = Party::findOrFail($id);

        // ✅ Validation Rules (ignore current record for unique fields)
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255|unique:parties,name,' . $party->id,
            'phone'            => 'required|digits:10|unique:parties,phone,' . $party->id,
            'email'            => 'nullable|email|unique:parties,email,' . $party->id,
            'gst_no'           => 'nullable|string|max:30|unique:parties,gst_no,' . $party->id,
            'pan_no'           => 'nullable|string|max:20|unique:parties,pan_no,' . $party->id,
            'invoice_address'  => 'nullable|string|max:255',
            'invoice_city'     => 'nullable|string|max:100',
            'invoice_state'    => 'nullable|string|max:100',
            'invoice_pincode'  => 'nullable|digits:6',
        ]);

        // ❌ If validation fails
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // ✅ Update Data
            $party->update([
                'name'             => $request->name,
                'phone'            => $request->phone,
                'email'            => $request->email,
                'gst_no'           => $request->gst_no,
                'pan_no'           => $request->pan_no,
                'invoice_address'  => $request->invoice_address,
                'invoice_city'     => $request->invoice_city,
                'invoice_state'    => $request->invoice_state,
                'invoice_pincode'  => $request->invoice_pincode,
            ]);

            PartyContactPerson::where('party_id', $id)->delete();

            if ($request->filled('contactname')) {
                foreach ($request->contactname as $index => $name) {
                    if (!empty($name)) {
                        PartyContactPerson::create([
                            'party_id'        => $id,
                            'contact_name'       => $name,
                            'contact_department' => $request->contactdepartment[$index] ?? null,
                            'contact_mobile'     => $request->contactmobile[$index] ?? null,
                            'contact_email'      => $request->contactemail[$index] ?? null,
                        ]);
                    }
                }
            }

            return redirect()->route('party.index')
                ->with('success', 'Party updated successfully!');
        } catch (\Exception $e) {
            // 📝 Log the error with trace
            Log::error('Party update failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $request->all(),
                'party_id' => $id
            ]);

            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.')
                ->withInput();
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // ✅ Find record
            $party = Party::findOrFail($id);

            // ✅ Soft delete (make sure Party model uses SoftDeletes trait)
            $party->delete();


            PartyContactPerson::where('party_id', $id)->delete();

            return redirect()->route('party.index')
                ->with('success', 'Party deleted successfully.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // 🚨 Record not found
            Log::warning('Party not found for deletion: ' . $e->getMessage(), [
                'party_id' => $id,
            ]);

            return redirect()->route('party.index')
                ->with('error', 'Party not found.');
        } catch (\Exception $e) {
            // 📝 Log unexpected errors
            Log::error('Error deleting Party: ' . $e->getMessage(), [
                'party_id' => $id,
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('party.index')
                ->with('error', 'Something went wrong while deleting the party.');
        }
    }
}

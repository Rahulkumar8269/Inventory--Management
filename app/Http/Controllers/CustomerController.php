<?php

namespace App\Http\Controllers;

use App\Models\CityStateModel;
use App\Models\Customer;
use App\Models\CustomerContactPerson;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:Customer-Index', ['only' => ['index']]);
        $this->middleware('permission:Customer-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:Customer-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:Customer-Delete', ['only' => ['destroy']]);
        $this->middleware('permission:Customer-View', ['only' => ['show']]);
    }
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = Customer::latest('updated_at')->get();
        // dd($customers);

        return view('customers.index', compact('customers', 'search'));
    }

    public function create()
    {

        $state_list = CityStateModel::select('state')
            ->distinct()
            ->get();
        // dd($state_list);    
        return view('customers.create', compact('state_list'));
    }

    public function store(Request $request)
    {
        // dd($request);

        $request->validate([
            // 'name' => 'required|string|max:255',
            // 'type' => 'required|string',
            // 'status' => 'required|in:Active,Inactive',
            'name' => 'required|string|max:255|unique:customers,name',
            'phone' => 'nullable|digits:10|unique:customers,phone',
            'email' => 'nullable|email|unique:customers,email',
            'pan_no' => 'nullable|string|unique:customers,pan_no',
            'ifsc_code' => 'nullable|string|unique:customers,ifsc_code',
            'gst_no' => 'nullable|string|unique:customers,gst_no',
            'tan_no' => 'nullable|string|unique:customers,tan_no',
        ], [
            'phone.unique' => 'This phone number is already registered.',
            'email.unique' => 'This email address is already registered.',
            'pan_no.unique' => 'This PAN number is already registered.',
            'ifsc_code.unique' => 'This IFSC code is already registered.',
            'gst_no.unique' => 'This GST number is already registered.',
            'tan_no.unique' => 'This Tan number is already registered.',
        ]);
        // Manual extra validation
        if ($request->phone && $request->phone === $request->phone__2) {
            return back()->withErrors(['phone__2' => 'Phone 2 must not be same as Phone']);
        }
        if ($request->phone && $request->phone === $request->phone__3) {
            return back()->withErrors(['phone__3' => 'Phone 3 must not be same as Phone']);
        }
        if ($request->phone__2 && $request->phone__2 === $request->phone__3) {
            return back()->withErrors(['phone__3' => 'Phone 3 must not be same as Phone 2']);
        }

        // ✅ Generate enquiry number
        $year = date('Y');
        $month = date('m');
        $fy_start = $month >= 4 ? $year : $year - 1;
        $fy_end = $month >= 4 ? $year + 1 : $year;
        $fy_short_start = substr($fy_start, -2);
        $fy_short_end = substr($fy_end, -2);

        $last = Customer::withTrashed()
            ->whereBetween('created_at', [
                "$fy_start-04-01 00:00:00",
                "$fy_end-03-31 23:59:59"
            ])
            ->latest('id')
            ->first();

        $next_serial = $last ? str_pad(((int) substr($last->code, -4)) + 1, 4, '0', STR_PAD_LEFT) : '0001';
        $code = 'CUS_' . $fy_short_start . $fy_short_end . '_' . $next_serial;


        // dd($code);
        $customer  = Customer::create([
            'code' => $code,
            'name' => $request->name,
            'type' => $request->type,
            'company_name' => $request->company_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'gst_no' => $request->gst_no,
            'pan_no' => $request->pan_no,
            'tan_no' => $request->tan_no,
            'invoice_address' => $request->invoice_address,
            'invoice_city' => $request->invoice_city,
            'invoice_state' => $request->invoice_state,
            'invoice_pincode' => $request->invoice_pincode,
            'delivery_address' => $request->delivery_address,
            'delivery_city' => $request->delivery_city,
            'delivery_state' => $request->delivery_state,
            'delivery_pincode' => $request->delivery_pincode,
            'bank_name' => $request->bank_name,
            'branch_name' => $request->branch_name,
            'account_holder' => $request->account_holder,
            'ifsc_code' => $request->ifsc_code,
            'account_number' => $request->account_number,
            // 'status' => $request->status ?? 'Inactive',
        ]);

        // ✅ Store Contact Persons
        if ($request->filled('contactname')) {
            foreach ($request->contactname as $index => $name) {
                if (!empty($name)) {
                    CustomerContactPerson::create([
                        'customer_id'        => $customer->id,
                        'contact_name'       => $name,
                        'contact_department' => $request->contactdepartment[$index] ?? null,
                        'contact_mobile'     => $request->contactmobile[$index] ?? null,
                        'contact_email'      => $request->contactemail[$index] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('customers.index')->with('success', 'Customer added successfully.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $state_list = CityStateModel::select('state')
            ->distinct()
            ->get();
        $inv_city_list = CityStateModel::where('state', $customer->invoice_state)->select('city')
            ->distinct()
            ->get();
        $dil_city_list = CityStateModel::where('state', $customer->delivery_state)->select('city')
            ->distinct()
            ->get();
        $invoice_address =  $customer->invoice_address;
        $invoice_state =  $customer->invoice_state;
        $invoice_city =  $customer->invoice_city;
        $delivery_address =  $customer->delivery_address;
        $delivery_state =  $customer->delivery_state;
        $delivery_city =  $customer->delivery_city;


        $persons = CustomerContactPerson::where('customer_id', $id)->get();
        // dd($persons);

        return view('customers.edit', compact(
            'customer',
            'state_list',
            'inv_city_list',
            'dil_city_list',
            'invoice_address',
            'invoice_state',
            'invoice_city',
            'delivery_address',
            'delivery_state',
            'delivery_city',
            'persons',
        ));
    }

    public function update(Request $request, $id)
    {
        // dd($request);


        $customer = Customer::findOrFail($id);

        // 1. Normalize unique fields
        $request->merge([
            'gst_no' => $request->gst_no ? strtoupper(trim($request->gst_no)) : null,
            'pan_no' => $request->pan_no ? strtoupper(trim($request->pan_no)) : null,
            'ifsc_code' => $request->ifsc_code ? strtoupper(trim($request->ifsc_code)) : null,
            'email' => $request->email ? trim($request->email) : null,
        ]);

        // 2. Validation
        $request->validate([
            // 'name' => 'required|string|max:255',
            'name' => 'required|string|max:255|unique:customers,name,' . $customer->id,
            'type' => 'required|array',
            'type.*' => 'in:Broker,Stockist,Consumer,Trader',
            'phone' => 'nullable|digits:10|unique:customers,phone,' . $customer->id,
            'email' => 'nullable|email|unique:customers,email,' . $customer->id,
            'gst_no' => 'nullable|string|max:20|unique:customers,gst_no,' . $customer->id,
            'pan_no' => 'nullable|string|unique:customers,pan_no,' . $customer->id,
            'ifsc_code' => 'nullable|string|unique:customers,ifsc_code,' . $customer->id,
            'tan_no' => 'nullable|string|unique:customers,tan_no,' . $customer->id,
            'account_number' => 'nullable|string|unique:customers,account_number,' . $customer->id,
        ], [
            'phone.unique' => 'This phone number is already registered.',
            'email.unique' => 'This email address is already registered.',
            'gst_no.unique' => 'This GST number is already registered.',
            'pan_no.unique' => 'This PAN number is already registered.',
            'ifsc_code.unique' => 'This IFSC code is already registered.',
            'tan_no.unique' => 'This Tan number is already registered.',
        ]);

        // dd($customer);

        // 3. Manual extra validation (cross check)
        if ($request->phone && $request->phone === $request->phone__2) {
            return back()->withErrors(['phone__2' => 'Phone 2 must not be same as Phone']);
        }
        if ($request->phone && $request->phone === $request->phone__3) {
            return back()->withErrors(['phone__3' => 'Phone 3 must not be same as Phone']);
        }
        if ($request->phone__2 && $request->phone__2 === $request->phone__3) {
            return back()->withErrors(['phone__3' => 'Phone 3 must not be same as Phone 2']);
        }

        // 4. Update customer
        $customer->update($request->only([
            'name',
            'type',
            'company_name',
            'phone',
            'email',
            'gst_no',
            'pan_no',
            'tan_no',
            'invoice_address',
            'invoice_city',
            'invoice_state',
            'invoice_pincode',
            'delivery_address',
            'delivery_city',
            'delivery_state',
            'delivery_pincode',
            'status',
            'bank_name',
            'account_holder',
            'ifsc_code',
            'account_number'
        ]));

        // 5. Update Contact Persons
        // Clear old records first (if you don’t want duplicates)
        $customer->contactPersons()->delete();

        if ($request->filled('contactname')) {
            foreach ($request->contactname as $index => $name) {
                if (!empty($name)) {
                    CustomerContactPerson::create([
                        'customer_id'        => $customer->id,
                        'contact_name'       => $name,
                        'contact_department' => $request->contactdepartment[$index] ?? null,
                        'contact_mobile'     => $request->contactmobile[$index] ?? null,
                        'contact_email'      => $request->contactemail[$index] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }


    public function show($id)
    {
        $customer = Customer::findOrFail($id);
        $persons = CustomerContactPerson::where('customer_id', $id)->get();
        // dd($persons);
        return view('customers.show', compact('customer', 'persons'));
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }

    public function exportCSV()
    {
        $customers = Customer::orderBy('id')->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="customers.csv"',
        ];

        $columns = ['Code', 'Name', 'Type', 'Phone', 'City', 'GST No.', 'Status'];

        $callback = function () use ($customers, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->code,
                    $customer->name,
                    $customer->type,
                    $customer->phone,
                    $customer->city,
                    $customer->gst_no ?? '-',
                    $customer->status,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }


    public function getCustomerDetails($id)
    {
        $customer = Customer::findOrFail($id);

        return response()->json([
            'company_name' => $customer->company_name,
            'gst_no' => $customer->gst_no,
            'pan_no' => $customer->pan_no,
            'phone' => $customer->phone,
            // 'contact_no' => $customer->contact_no,
            'email' => $customer->email,
            'address' => $customer->address,
            'state' => $customer->state,
            'city' => $customer->city,
            'pincode' => $customer->pincode,
            'state_code' => $customer->state_code
        ]);
    }

    public function get_city_list(Request $request)
    {
        $state_id = $request->state_id;
        $where = [
            'state' => $state_id

        ];
        $data = CityStateModel::where($where)->get();
        // $data = City::where($where)->get();
        return json_encode($data);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AppUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AppUserController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:AppUserMgmt-Index', ['only' => ['index']]);
        $this->middleware('permission:AppUserMgmt-Create', ['only' => ['create', 'store']]);
        $this->middleware('permission:AppUserMgmt-Edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:AppUserMgmt-InActive', ['only' => ['destroy']]);
        $this->middleware('permission:AppUserMgmt-Active', ['only' => ['activate']]);
        $this->middleware('permission:AppUserMgmt-View', ['only' => ['show']]);
    }
    public function index()
    {
        $users = User::withTrashed()->where('user_type', 'app')->latest('updated_at')->get();
        return view('app_users.index', compact('users'));
    }

    public function create()
    {
        return view('app_users.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'user_name' => 'required',
                'phone' => 'required|digits:10|unique:users,mobile',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8|same:confirm-password',
                'confirm-password' => 'required|string|min:8',
                'customer_type' => 'required|array',
            ],
            [
                'phone.unique' => 'This phone number is already registered.',
            ]
        );
        try {
            // dd($request->all());

            // 1. Determine current financial year
            $today = Carbon::today();
            $year = $today->month >= 4 ? $today->year : $today->year - 1;
            $nextYear = substr($year + 1, -2);
            $financialYear = $year . '-' . $nextYear;

            // 2. Filter users created in the same financial year
            $startOfYear = Carbon::create($year, 4, 1);
            $endOfYear = Carbon::create($year + 1, 3, 31, 23, 59, 59);

            $lastUser = User::whereBetween('created_at', [$startOfYear, $endOfYear])
                ->latest('id')
                ->first();

            // 3. Calculate next number
            $nextId = $lastUser ? ((int) substr($lastUser->user_id, -4)) + 1 : 1;

            // 4. Format ID
            $userId = 'U' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            // 5. Create User
            User::create([
                'user_id'       => $userId,
                'name'          => $request->user_name,
                'last_name'     => 'N/A',
                'mobile'        => $request->phone,
                'email'         => $request->email,
                'app_user_type' => json_encode($request->customer_type), // array directly save
                'user_type'     => 'app',
                'password'      => Hash::make($request->password),
            ]);

            return redirect()->route('app_users.index')
                ->with('success', 'User created successfully!');
        } catch (\Throwable $e) {
            Log::error('Error creating user: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return redirect()->back()
                ->withInput()
                ->with(['error' => 'Something went wrong while creating the user.']);
        }
    }


    // View single user
    public function show($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        return view('app_users.show', compact('user'));
    }

    // Edit form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('app_users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_name' => 'required',
            'email' => 'nullable|email|unique:users,email,' . $id,
            'customer_type' => 'required',
            'password' => 'nullable|min:8|same:confirm-password',
        ]);

        $user = User::findOrFail($id);

        $user->name = $request->user_name;
        $user->email = $request->email;
        $user->mobile = $request->phone;
        $user->app_user_type = json_encode($request->customer_type);

        // Only update password if provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return redirect()->route('app_users.index')->with('success', 'User updated successfully.');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->status = $user->status === 'Active' ? 'Inactive' : 'Active';
        $user->save();

        return redirect()->route('app_users.index')->with('success', 'Status updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('app_users.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Activate the specified resource.
     */
    public function activate(string $id)
    {
        $item = User::withTrashed()->findOrFail($id);

        if ($item->trashed()) {
            $item->restore();
            return redirect()->route('app_users.index')->with('success', 'User activated successfully.');
        }

        return redirect()->route('app_users.index')->with('info', 'User is already active.');
    }
}

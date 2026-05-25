<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MobileUser;
use App\Models\PasswordOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Notifications\ResetPasswordOtp;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'login' => 'required', // This can be either email or mobile
            'password' => 'required',
        ]);

        // Determine if login is email or mobile
        $login_type = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';


        // Find the user
        $user = User::where($login_type, $request->login)->first();

        // Validate user and password
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Create token
        $token = $user->createToken('API Token')->plainTextToken;

        // Decode JSON string safely
        $appUserTypeArray = [];

        // Agar DB me JSON string hai to decode karo
        if (is_string($user->app_user_type)) {
            $decoded = json_decode($user->app_user_type, true);
            $appUserTypeArray = is_array($decoded) ? $decoded : [$user->app_user_type];
        }
        // Agar already array hai
        elseif (is_array($user->app_user_type)) {
            $appUserTypeArray = $user->app_user_type;
        }
        // Agar null ya empty hai
        else {
            $appUserTypeArray = [];
        }

        // Convert to comma-separated string
        $appUserType = implode(', ', $appUserTypeArray);

        return response()->json([
            'message' => 'User login successfully',
            'token' => $token,
            'user'  => array_merge($user->makeHidden(['last_name'])->toArray(), [
                'app_user_type' => $appUserType
            ]),
        ]);
    }


    public function register(Request $request)
    {
        try {
            // Step 1: Validate input
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                // 'last_name' => 'required|string|max:255',
                'email' => 'nullable|email|unique:users,email',
                'mobile' => 'required|digits:10|unique:users,mobile',
                'date' => 'required|date',
                'password' => 'required|min:8|confirmed',
            ]);

            if ($validator->fails()) {
                $firstError = $validator->errors()->first();
                return response()->json([
                    'status' => false,
                    'message' => $firstError,
                ], 422);
            }

            // 1. Determine current financial year
            $today = Carbon::today();
            $year = $today->month >= 4 ? $today->year : $today->year - 1;
            $nextYear = substr($year + 1, -2); // get last 2 digits of next year
            $financialYear = $year . '-' . $nextYear;

            // 2. Filter users created in the same financial year
            $startOfYear = Carbon::create($year, 4, 1);  // April 1 of current FY
            $endOfYear = Carbon::create($year + 1, 3, 31, 23, 59, 59); // March 31 next year

            $lastUser = User::whereBetween('created_at', [$startOfYear, $endOfYear])
                ->latest('id')
                ->first();

            // 3. Calculate next number
            $nextId = $lastUser ? ((int) substr($lastUser->user_id, -4)) + 1 : 1;

            // 4. Format ID
            $userId = 'U' . $financialYear . '_' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

            // Step 2: Create user
            $user = User::create([
                // 'user_id' => $userId,
                'name' => $request->name,
                // 'last_name' => $request->last_name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'user_type' => 'app',
                'app_user_type' => json_encode($request->app_user_type),
                'date' => $request->date,
                'password' => Hash::make($request->password),
            ]);

            // Step 3: Generate Sanctum token
            $token = $user->createToken('mobile-token')->plainTextToken;

            // Decode JSON string to array
            $appUserType = is_string($user->app_user_type)
                ? implode(', ', json_decode($user->app_user_type, true))
                : implode(', ', $user->app_user_type);

            // Step 4: Return API response
            return response()->json([
                'token' => $token,
                'user'  => array_merge($user->toArray(), [
                    'app_user_type' => $appUserType
                ]),
                'status' => true,
                'message' => 'User registered successfully',
            ], 201);
        } catch (\Exception $e) {


            // Handle any unexpected errors
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }
    }


    public function update(Request $request)
    {
        try {
            $user = Auth::user();

            // Step 1: Validate input
            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|string|max:255',
                // 'last_name' => 'sometimes|string|max:255',
                'email' => 'nullable|email|unique:users,email,' . $user->id,
                'mobile' => 'required|digits:10|unique:users,mobile,' . $user->id,
                // 'app_user_type' => 'required|in:Broker,Stockist,Consumer',
                // 'date' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                // Get the first error message from the validator
                $firstError = $validator->errors()->first();

                return response()->json([
                    'status' => false,
                    'message' => $firstError,
                ], 422);
            }
            // Step 2: Update fields if provided
            $user->update([
                'name' => $request->input('name', $user->name),
                // 'last_name' => $request->input('last_name', $user->last_name),
                'email' => $request->input('email', $user->email),
                'mobile' => $request->input('mobile', $user->mobile),
                // 'app_user_type' => $request->input('app_user_type', $user->app_user_type),
                'date' => $request->input('date', $user->date),
            ]);

            // Step 3: Return updated data
            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully',
                'data' => $user->makeHidden(['last_name']),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }

    public function list()
    {
        $user = Auth::user();

        if ($user) {
            // Decode JSON string to array
            $appUserType = is_string($user->app_user_type)
                ? implode(', ', json_decode($user->app_user_type, true))
                : implode(', ', $user->app_user_type);


            // Check if profile image exists
            if ($user->profile) {
                $user->profile = asset('storage/' . $user->profile);
            }

            return response()->json([
                'status' => true,
                'message' => 'User fetched successfully.',
                'data'  => array_merge($user->makeHidden(['last_name'])->toArray(), [
                    'app_user_type' => $appUserType
                ]),
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'No authenticated user found.',
                'data' => null,
            ], 404);
        }
    }


    public function upload_profile(Request $request)
    {
        try {
            // Validate input
            $request->validate([
                'profile' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            ]);

            $user = Auth::user(); // or Auth::guard('mobile')->user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not authenticated.',
                ], 401);
            }

            // Delete old image if exists
            if ($user->profile) {
                Storage::disk('public')->delete($user->profile);
            }

            // Store new image
            $path = $request->file('profile')->store('users', 'public');
            $user->profile = $path;
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'Profile image updated successfully.',
                'profile_url' => asset('storage/' . $path),
                'user' => $user->makeHidden(['last_name']),
            ]);
        } catch (\Exception $e) {
            // Log the error (optional)
            Log::error('Profile upload failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while uploading the profile image.',
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Check if user exists
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found'
            ], 404);
        }

        // Generate 4-digit OTP
        $otp = str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT);

        // Store OTP in database (valid for 10 minutes)
        PasswordOtp::updateOrInsert(
            ['email' => $request->email],
            ['otp' => $otp, 'created_at' => now()->addMinutes(10)] // Set expiry 10 mins from now
        );

        // Send OTP via email
        $user->notify(new ResetPasswordOtp($otp));

        return response()->json([
            'status' => true,
            'message' => 'OTP sent to your email',
            'email' => $request->email
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4'
        ]);

        $record = PasswordOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        // Step 2: Check if record exists
        if (!$record) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP or user not found.',
            ], 404);
        }

        // Step 3: Check if OTP is expired (more than 10 minutes)
        if (now()->greaterThan($record->created_at)) {
            return response()->json([
                'status' => false,
                'message' => 'OTP has expired. Please request a new one.',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully'
        ]);
    }

    public function resetWithOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4',
            'password' => 'required|confirmed|min:8',
        ]);


        // Verify OTP again
        $record = PasswordOtp::where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        // Step 2: Check if record exists
        if (!$record) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP or user not found.',
            ], 404);
        }

        // Step 3: Check if OTP is expired (more than 10 minutes)
        if (now()->greaterThan($record->created_at)) {
            return response()->json([
                'status' => false,
                'message' => 'OTP has expired. Please request a new one.',
            ], 422);
        }


        // Update password
        $user = User::where('email', $request->email)->firstOrFail();
        $user->password = Hash::make($request->password);
        $user->save();

        // Clear OTP
        PasswordOtp::where('email', $request->email)->delete();

        return response()->json([
            'status' => true,
            'message' => 'Password reset successful'
        ]);
    }


    public function password_update(Request $request)
    {
        try {
            // Step 1: Validate inputs
            $validator = validator($request->all(), [
                'email' => 'required|email',
                'current_password' => 'required',
                'password' => 'required|confirmed|min:8',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(), // Return first validation error
                ], 422);
            }

            // Step 2: Find the user
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User with this email not found.',
                ], 404);
            }

            // Step 3: Check current password
            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Current password is incorrect.',
                ], 401);
            }

            // Step 4: Update password
            $user->password = Hash::make($request->password);
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'Password updated successfully.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Something went wrong. Please try again.',
                'error' => $e->getMessage(), // Optional for debugging
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */

    public function destroy()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized. Please login again.'
                ], 401);
            }

            $id = $user->id;
            $user = User::find($id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            $user->delete();

            return response()->json([
                'status' => true,
                'message' => 'User deleted successfully.'
            ], 200);
        } catch (\Exception $e) {
            // Optional: Log error
            Log::error('User deletion failed: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }


    public function active()
    {
        try {
            $user = Auth::user();

            if ($user->deleted_at == null) {
                return response()->json([
                    'success' => true,
                    'message' => 'User is active.'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'User is inactive.'
                ], 404);
            }
        } catch (\Exception $e) {
            // Optional: Log error
            Log::error('Check User active status: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }
}

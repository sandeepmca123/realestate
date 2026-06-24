<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\OtpMail;
use Carbon\Carbon;  
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $otp = rand(100000, 999999);

        User::updateOrCreate(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'otp_expiry' => now()->addMinutes(5)
            ]
        );

        // SEND EMAIL (Mail)
        Mail::to($request->email)->send(new OtpMail($otp));

        return response()->json([
            'message' => 'OTP sent successfully'
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $customer = User::where('email', $request->email)->first();

        if (!$customer) {
            return response()->json([
                'message' => 'User not found'
            ], 404);
        }

        // ✅ check OTP match (force string compare)
        if ((string)$customer->otp !== (string)$request->otp) {
            return response()->json([
                'message' => 'Invalid OTP'
            ], 401);
        }

        // ❌ expiry check
        if (Carbon::now()->gt($customer->otp_expiry)) {
            return response()->json([
                'message' => 'OTP expired'
            ], 401);
        }

        // ✅ success → clear OTP
        $customer->otp = null;
        $customer->otp_expiry = null;
        
        $token = Str::random(80);

        $customer->api_token = $token;
        $customer->save();

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'customer' => $customer
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $token = Str::random(80);
        $user->api_token = $token;
        $user->save();

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'customer' => $user
        ]);
    }

    public function checkUser(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        return response()->json([
            'exists' => $user ? true : false,
            'has_password' => $user && $user->password ? true : false
        ]);
    }

    public function profile(Request $request, $id)
    {
        $user = User::find($id);
        return response()->json([
            'status' => true,
            'data' => $user,
            'has_password' => !empty($user->password)
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = User::find($request->id);

        $request->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'address' => 'nullable',
            'city' => 'nullable',
            'state' => 'nullable',
            'country' => 'nullable',
        ]);

        if ($request->hasFile('img')) {
            $request->validate([
                'img' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
            ]);
            
            $file = $request->file('img');

            $filename = time() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('uploads/customers'), $filename);

            $user->img = '/uploads/customers/' . $filename;
        }

        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->city = $request->city;
        $user->state = $request->state;
        $user->country = $request->country;

        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Profile updated successfully',
            'customer' => $user
        ]);
    }

    public function changePassword(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user->password) {

            $request->validate([
                'new_password' => 'required|min:6|confirmed'
            ]);

            $user->password = Hash::make($request->new_password);
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'Password created successfully'
            ]);
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        if (!Hash::check($request->current_password, $user->password)) {

            return response()->json([
                'status' => false,
                'message' => 'Current password incorrect'
            ], 422);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Password updated successfully'
        ]);
    }
}

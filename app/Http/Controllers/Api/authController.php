<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    // ✅ Helper method to format user response with date-only DOB
     // ✅ Helper method to format user response with date-only DOB
    private function formatUserResponse($user)
    {
        $userArray = $user->toArray();
        // Force DOB to be date-only format (Y-m-d) without timezone
        if (isset($userArray['dob']) && $user->dob) {
            // ✅ FIX: Handle both Carbon objects and string dates
            if ($user->dob instanceof \Carbon\Carbon) {
                $userArray['dob'] = $user->dob->format('Y-m-d');
            } else {
                // If it's already a string, just use it as-is (or parse it if needed)
                $userArray['dob'] = date('Y-m-d', strtotime($user->dob));
            }
        }
        return $userArray;
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|string|max:10|unique:users',
            'password' => 'required|min:6|confirmed',
            'dob' => 'nullable|date_format:Y-m-d',
            'country' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'financial_goal'=> ['nullable', 'string', Rule::in(['General Savings', 'Pay off Debt', 'Invest', 'Vacation', 'Large Purchase'])],
            'gender' => ['nullable', 'string', Rule::in(['Male', 'Female', 'Other'])],
            'occupation' => 'nullable|string|max:255',
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'dob' => $request->dob,
            'country' => $request->country,
            'city' => $request->city,
            'financial_goal' => $request->financial_goal,
            'gender' => $request->gender,
            'occupation' => $request->occupation,
        ]);
        
        $token = $user->createToken('API Token')->plainTextToken;
        
        return response()->json([
            'status' => true,
            'message' => 'User registered successfully',
            'token' => $token,
            'user' => $this->formatUserResponse($user) // ✅ Format user response
        ], 201);
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'login_identifier' => 'required|string',
            'password' => 'required|min:6',
        ]);
        
        $loginField = filter_var($request->login_identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone_number';
        
        $credentials = [
            $loginField => $request->login_identifier,
            'password' => $request->password,
        ];
        
        $user = User::where($loginField, $request->login_identifier)->first();
        
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials!'
            ], 401);
        }
        
        $token = $user->createToken('API Token')->plainTextToken;
        
        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $this->formatUserResponse($user) // ✅ Format user response
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json([
            'status' => true,
            'user' => $this->formatUserResponse($request->user()) // ✅ Format user response
        ]);
    }

    public function updateProfile(Request $request) 
{ 
    $user = $request->user(); 

    $request->validate([ 
        'name'          => 'sometimes|required|string|max:255', 
        'phone_number'  => ['sometimes', 'required', 'string', 'max:10', Rule::unique('users')->ignore($user->id)], 
        'dob'           => 'sometimes|required|date_format:Y-m-d', 
        'country'       => 'sometimes|required|string|max:100', 
        'city'          => 'sometimes|required|string|max:100', 
        'financial_goal'=> ['sometimes', 'required', Rule::in(['General Savings', 'Pay off Debt', 'Invest', 'Vacation', 'Large Purchase'])], 
        'gender'        => ['sometimes', 'required', Rule::in(['Male', 'Female', 'Other', 'male', 'female', 'other'])], 
        'occupation'    => 'sometimes|required|string|max:255',
        'avatar_config' => 'sometimes|nullable|array', // ✅ ADD THIS
        'avatar_config.style' => 'sometimes|nullable|string', // ✅ ADD THIS
        'avatar_config.seed' => 'sometimes|nullable|string', // ✅ ADD THIS
    ]); 

    // Get all request data
    $data = $request->all();
    
    // Normalize gender to capitalized format before saving
    if (isset($data['gender'])) {
        $data['gender'] = ucfirst(strtolower($data['gender']));
    }
    
    // Update user with normalized data
    $user->update($data); 
    
    // Refresh user to get updated data
    $user->refresh();

    return response()->json([ 
        'status' => true, 
        'message' => 'Profile updated successfully', 
        'user' => $this->formatUserResponse($user)
    ]); 
}

    public function lookupByPhone(Request $request)
    { 
        $request->validate([
            'phone_number' => 'required|string|max:15',
        ]);

        $user = User::where('phone_number', $request->phone_number)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'No user found with this phone number.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'User found.',
            'user' => $this->formatUserResponse($user), // ✅ Format user response
        ], 200);
    }

    public function firebaseLogin(Request $request)
    {
        $request->validate(['firebase_uid' => 'required|string']);

        $user = User::where('firebase_uid', $request->firebase_uid)->first();

        if (!$user) {
            return response()->json([
                'status' => false, 
                'message' => 'User profile not found in our system.'
            ], 404);
        }

        $token = $user->createToken('API Token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'token' => $token,
            'user' => $this->formatUserResponse($user) // ✅ Format user response
        ]);
    }

    public function createProfile(Request $request)
{
    $request->validate([
        'firebase_uid' => 'required|string|unique:users,firebase_uid',
        'email' => 'required|email|unique:users,email',
        'name' => 'required|string|max:255',
        'phone_number' => 'required|string|max:10|unique:users',
        'dob' => 'required|date_format:Y-m-d',
        'country' => 'required|string|max:100',
        'city' => 'required|string|max:100',
        'financial_goal'=> 'required|in:General Savings,Pay off Debt,Invest,Vacation,Large Purchase',
        'gender' => 'required|in:Male,Female,Other',
        'occupation' => 'required|string|max:255',
        'avatar_config' => 'nullable|array', // ✅ ADD THIS
        'avatar_config.style' => 'nullable|string', // ✅ ADD THIS
        'avatar_config.seed' => 'nullable|string', // ✅ ADD THIS
    ]);

    $user = User::create([
        'firebase_uid' => $request->firebase_uid,
        'email' => $request->email,
        'name' => $request->name,
        'phone_number' => $request->phone_number,
        'dob' => $request->dob,
        'country' => $request->country,
        'city' => $request->city,
        'financial_goal'=> $request->financial_goal,
        'gender' => $request->gender,
        'occupation' => $request->occupation,
        'avatar_config' => $request->avatar_config, // ✅ ADD THIS
        'role' => 'user',
        'password' => Hash::make(Str::random(16)),
    ]);

    $token = $user->createToken('API Token')->plainTextToken;

    return response()->json([
        'status' => true,
        'message' => 'Profile created successfully',
        'token' => $token,
        'user' => $this->formatUserResponse($user)
    ], 201);
}

    public function checkProfileByFirebaseUid(Request $request, $firebase_uid)
    {
        $user = User::where('firebase_uid', $firebase_uid)->first();

        if (!$user) {
            return response()->json([
                'status' => false, 
                'message' => 'Profile not found'
            ], 404);
        }

        // ✅ FIX: Wrap the response properly with status field
        return response()->json([
            'status' => true,
            'user' => $this->formatUserResponse($user)
        ], 200);
    }
}
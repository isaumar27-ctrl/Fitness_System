<?php

namespace App\Http\Controllers\Api;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
{
     // Check the submitted information
 $credentials = $request->validate([
    'email' => 'required|email',
    'password' => 'required',
]);
       // Find the user
 $user = User::where('email', $credentials['email'])->first();

 if (!$user) {
    return response()->json(['message' => 'User not found'], 401);
}
   // Check the password
if (!Hash::check($credentials['password'], $user->password)) {
    return response()->json(['message' => 'Wrong password'], 401);
}
      // Create token
$token = $user->createToken('fitness-api')->plainTextToken;
   // Return token
return response()->json([
    'token' => $token,
    'user' => $user,
]);
}
}

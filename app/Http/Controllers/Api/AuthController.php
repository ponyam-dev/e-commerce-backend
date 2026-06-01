<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
  public function register(RegisterRequest $request)
  {
    $user = User::create([
      'name' => $request->name,
      'email' => $request->email,
      'password' => bcrypt($request->password),
      'role' => 'customer'
    ]);

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'access_token' => $token,
      'token_type' => 'Bearer',
      'user' => $user
    ], 201);
  }

  public function login(Request $request)
  {
    $request->validate([
      'email' => 'required|email',
      'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

  // ពិនិត្យ Email និង Password
    if(!$user || !Hash::check($request->password, $user->password)) {
      return response()->json([
        'message' => 'អ៊ីមែល ឬលេខសម្ងាត់មិនត្រឹមត្រូវឡើយ!'
      ], 401);
    }

  // បង្កើត Token ថ្មីជូនអ្នកប្រើប្រាស់
    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'access_token' => $token,
      'token_type' => 'Bearer',
      'user' => $user
    ]);
  }

  public function logout(Request $request){

    // លុប Token បច្ចុប្បន្នចោល
    $request->user()->currentAccessToken()->delete();

    return response()->json([
      'message' => 'បានចាកចេញដោយជោគជ័យ!'
    ]);
  }

  public function user(Request $request) {
   return $request->user(); // សម្រាប់ឱ្យ React ទាញយកព័ត៌មាន Profile មកបង្ហាញ
  }

}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (!\Illuminate\Support\Facades\Auth::attempt($data)) {
            return response()->json(['message' => 'Invalid credentials'], 422);
        }

        $user = $request->user();
        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}







//public function login(Request $request)
//{
//    $data = $request->validate([
//        'email' => ['required','email'],
//        'password' => ['required','string'],
//    ]);
//
//    if (!Auth::attempt($data)) {
//        return response()->json(['message' => 'Invalid credentials'], 422);
//    }
//
//    $user = $request->user();
//
//    // ✅ MERGE guest cart -> user cart (по X-Session-Id)
//    $sid = $request->header('X-Session-Id');
//    if ($sid) {
//        $guestCart = Cart::whereNull('user_id')->where('session_id', $sid)->first();
//        $userCart  = Cart::firstOrCreate(['user_id' => $user->id]);
//
//        if ($guestCart && $guestCart->id !== $userCart->id) {
//            foreach ($guestCart->items as $gi) {
//                $it = $userCart->items()->where('dish_id', $gi->dish_id)->first();
//                if ($it) {
//                    $it->qty += $gi->qty;
//                    $it->price = $gi->price;
//                    $it->save();
//                } else {
//                    $userCart->items()->create([
//                        'dish_id' => $gi->dish_id,
//                        'qty' => $gi->qty,
//                        'price' => $gi->price,
//                    ]);
//                }
//            }
//
//            $guestCart->items()->delete();
//            $guestCart->delete();
//        }
//    }
//
//    $token = $user->createToken('mobile')->plainTextToken;
//
//    return response()->json([
//        'token' => $token,
//        'user' => $user,
//    ]);
//}

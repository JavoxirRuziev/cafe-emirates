<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Cart;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // ✅ перенос корзины гостя в корзину пользователя
        $sid = $request->session()->getId();

        $guestCart = Cart::where('session_id', $sid)->first();
        $userCart  = Cart::firstOrCreate(['user_id' => auth()->id()]);

        if ($guestCart && $guestCart->id !== $userCart->id) {
            foreach ($guestCart->items as $gi) {
                $it = $userCart->items()->where('dish_id', $gi->dish_id)->first();
                if ($it) {
                    $it->qty += $gi->qty;
                    $it->save();
                } else {
                    $userCart->items()->create([
                        'dish_id' => $gi->dish_id,
                        'qty' => $gi->qty,
                        'price' => $gi->price,
                    ]);
                }
            }
            $guestCart->delete();
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }


}

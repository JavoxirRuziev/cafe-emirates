<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status');
        $q      = $request->string('q');

        $query = Order::with('user')->latest();
        if ($status && in_array($status, ['new','in_progress','delivered','cancelled'])) {
            $query->where('status', $status);
        }
        if ($q) {
            $query->whereHas('user', fn($u) => $u->where('name','like',"%{$q}%")->orWhere('email','like',"%{$q}%"));
        }

        $orders = $query->paginate(20);

        return view('admin.orders.index', compact('orders','status','q'));
    }
}

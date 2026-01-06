<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Dish;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'  => User::count(),
            'dishes' => Dish::count(),
            'orders' => Order::count(),
            'sum'    => Order::sum('total_amount'),
        ];

        $latestOrders = Order::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact('stats','latestOrders'));
    }
}

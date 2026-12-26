<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'orders' => Order::latest()->take(8)->get(),
            'ordersCount' => Order::count(),
            'pendingCount' => Order::where('status', 'pending')->count(),
            'productsCount' => Product::count(),
            'newsletterCount' => NewsletterSubscriber::count(),
            'sales' => (int) Order::whereNotIn('status', ['canceled'])->sum('total'),
        ]);
    }
}

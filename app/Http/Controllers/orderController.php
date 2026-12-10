<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Toon alle orders, nieuwste eerst.
     */
    public function index()
    {
        $orders = Order::with('user')
            ->orderBy('order_date', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }
}
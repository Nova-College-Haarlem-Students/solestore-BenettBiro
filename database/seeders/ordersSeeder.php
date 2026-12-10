<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\User;
use App\Models\Sneaker;
use App\Models\OrderRow;

class OrdersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run(): void
{
    $user = User::first();

    // [datum, status, [sneakernaam, aantal, prijs per stuk]]
    $orders = [
        ['2026-11-01 10:15:00', 'ordered', [['Air Max 90', 1, 11999], ['Samba OG', 2, 12999]]],
        ['2026-11-15 14:30:00', 'ordered', [['Dunk Low', 1, 11999]]],
        ['2026-12-02 09:45:00', 'ordered', [['Gazelle', 1, 8999], ['574', 1, 9999]]],
    ];

    foreach ($orders as [$date, $status, $rows]) {
        $order = new Order();
        $order->user_id = $user->id;
        $order->order_date = $date;
        $order->status = $status;
        $order->total_price = 0;
        $order->save();

        foreach ($rows as [$name, $quantity, $price]) {
            $row = new OrderRow();
            $row->order_id = $order->id;
            $row->sneaker_id = Sneaker::where('name', $name)->first()->id;
            $row->quantity = $quantity;
            $row->price = $price;
            $row->save();

            $order->total_price += $quantity * $price;
        }

        $order->save();
    }
}
}
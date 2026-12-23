<?php

namespace App\Services;

use App\Models\Order;

class OrderService
{
    public function allOrders()
    {
        $orders = Order::with('products')->latest()->paginate(3);
        return $orders;
    }

    public function createOrder(array $data)
    {
        $order = Order::create($data);
        $order->products()->sync($data['products']);
        return $order;
    }

    public function deleteOrder(Order $order)
    {
        $order->delete();
    }
}

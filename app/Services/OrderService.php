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
        return $order;
    }

    public function updateOrder(Order $order, array $data)
    {
        $order->update($data);
        return $order;
    }

    public function deleteOrder(Order $order)
    {
        $order->delete();
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}
    public function index()
    {
        $orders = $this->orderService->allOrders();
        return response()->json([
            'message' => 'Order retrieved successfully',
            'Orders'    => $orders,
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->createOrder($request->validated());
        return response()->json([
            'message' => 'Order created successfully',
            'Orders'    => $order,
        ]);
    }

    public function show(Order $order)
    {
        return response()->json([
            'message' => 'Order retrieved successfully',
            'Orders'    => $order,
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $this->orderService->updateOrder($order, $request->validated());
        return response()->json([
            'message' => 'Order updated successfully',
            'Orders'    => $order,
        ]);
    }

    public function destroy(Order $order)
    {
        $this->orderService->deleteOrder($order);
        return response()->json([
            'message' => 'Order deleted successfully',
        ]);
    }
}

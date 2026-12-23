<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}
    public function index()
    {
        $orders = $this->orderService->allOrders();
        return OrderResource::collection($orders)->additional([
            'message' => 'orders retrieved successfully',
        ]);
    }

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orderService->createOrder($request->validated());
        return response()->json([
            'message' => 'Order created successfully',
            'Orders'    => new OrderResource($order),
        ]);
    }

    public function show(Order $order)
    {
        Gate::authorize('view', $order);
        return response()->json([
            'message' => 'Order retrieved successfully',
            'Orders'    => new OrderResource($order),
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

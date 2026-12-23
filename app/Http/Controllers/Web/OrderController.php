<?php

namespace App\Http\Controllers\Web;

use App\Enum\StatusOrderEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Models\Address;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}
    public function index()
    {
        $orders = $this->orderService->allOrders();
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::query()->get();
        $addresses = Address::query()->get();
        return view('orders.create', compact('products' , 'addresses'));
    }

    public function store(StoreOrderRequest $request)
    {
        $this->orderService->createOrder($request->validated());

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        return view('orders.edit', [
            'order'     => $order,
            'addresses' => Address::query()->get(),
            'statuses'  => StatusOrderEnum::cases(),
        ]);
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $this->orderService->updateOrder($order, $request->validated());

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $this->orderService->deleteOrder($order);
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}

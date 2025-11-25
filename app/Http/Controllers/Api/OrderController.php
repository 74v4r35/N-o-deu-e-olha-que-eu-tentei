<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $orderService = new OrderService();
        
        $order = $orderService->createOrder(
            $request->input('product', 'Notebook'),
            $request->input('quantity', 2)
        );

        return response()->json([
            'status' => 'success',
            'order' => $order
        ]);
    }

    public function show($id)
    {
        $orderService = new OrderService();
        $order = $orderService->getOrder($id);

        return response()->json([
            'status' => 'success',
            'order' => $order
        ]);
    }

    public function example()
    {
        $orderService = new OrderService();
        $order = $orderService->getExampleOrder();

        return response()->json([
            'status' => 'success',
            'order' => $order
        ]);
    }
}
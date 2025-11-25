<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiConsumerController extends Controller
{
    public function consumeOrderService()
    {
        try {
            $response = Http::post('http://127.0.0.1:8000/api/orders', [
                'product' => 'Smartphone',
                'quantity' => 1
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return [
                'error' => 'Erro ao consumir API: ' . $e->getMessage(),
                'url' => 'http://127.0.0.1:8000/api/orders'
            ];
        }
    }

    public function getOrder($id = 4721)
    {
        try {
            $response = Http::get("http://127.0.0.1:8000/api/orders/{$id}");
            return $response->json();
        } catch (\Exception $e) {
            return [
                'error' => 'Erro ao buscar pedido: ' . $e->getMessage(),
                'url' => "http://127.0.0.1:8000/api/orders/{$id}"
            ];
        }
    }

    public function getExampleOrder()
    {
        try {
            $response = Http::get('http://127.0.0.1:8000/api/orders/example');
            return $response->json();
        } catch (\Exception $e) {
            return [
                'error' => 'Erro ao buscar exemplo: ' . $e->getMessage(),
                'url' => 'http://127.0.0.1:8000/api/orders/example'
            ];
        }
    }
}
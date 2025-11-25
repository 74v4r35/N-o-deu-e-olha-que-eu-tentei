<?php

namespace App\Services;

class OrderService
{
    /**
     * Simula a criação de um pedido
     */
    public function createOrder($product = 'Notebook', $quantity = 2)
    {
        return [
            'id' => rand(1000, 9999),
            'product' => $product,
            'quantity' => $quantity
        ];
    }

    /**
     * Retorna um pedido específico
     */
    public function getOrder($id = 4721)
    {
        return [
            'id' => $id,
            'product' => 'Notebook',
            'quantity' => 2
        ];
    }

    /**
     * Retorna o pedido do exercício 1
     */
    public function getExampleOrder()
    {
        return [
            'id' => 4721,
            'product' => 'Notebook',
            'quantity' => 2
        ];
    }
}
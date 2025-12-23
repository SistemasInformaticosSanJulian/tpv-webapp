<?php

namespace App\Views;

class VPedidoProducto
{
    public function showForm(array $pedidos_productos, array $pedido_producto = []): void
    {
        $tittle = 'Pedido de Productos';
        $content = '../templates/pedidoProducto/formulario.html';
        include '../templates/layouts/base.html';
    }
}
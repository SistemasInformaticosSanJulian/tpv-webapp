<?php

namespace App\Views;

class VPedido
{
    public function showList(array $pedidos): void
    {
        $tittle = 'Pedido';
        $content = '../templates/pedido/listado.html';
        include '../templates/layouts/base.html';
    }

    public function showForm(array $productos, array $clientes)
    {
        $tittle = 'Pedido';
        $content = '../templates/pedido/formulario.html';
        include '../templates/layouts/base.html';
    }

    public function showFormPedido(array $pedido, array $productos): void
    {
        $tittle = 'Pedido';
        $content = '../templates/pedido/detalle.html';
        include '../templates/layouts/base.html';
    }
}

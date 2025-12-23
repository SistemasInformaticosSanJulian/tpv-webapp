<?php

namespace App\Controllers;

use App\Models\MPedidoProducto;
use App\Views\VPedidoProducto;

class CPedidoProducto
{
        private MPedidoProducto $model;
        private VPedidoProducto $views;
        public function __construct()
        {
            $this->model = new MPedidoProducto();
            $this->views = new VPedidoProducto();
        }
        public function showForm(int $id=0): void
        {
            $pedido_producto = $this->model->find($id);
            $pedido_producto = $this->model->findAll();
            $this->views->showForm($pedididos_productios, $pedido_producto);
        }
        public function store(array $data): void
        {
            $this->model->setRequest($data);
            $pedido_producto = $this->model->save();
            if (!array_key_exists('error', $pedido_producto)) {
                header('Location: /pedido-producto/' . $pedido_producto['id']);
                return;
            }
            $pedido_producto = $data;
            $pedido_producto = $this->model->findAll();
            $this->views->showForm($pedido_producto, $pedido_producto);
        }
}
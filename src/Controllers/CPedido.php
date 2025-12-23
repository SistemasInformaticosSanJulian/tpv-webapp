<?php

namespace App\Controllers;

use App\Models\MCliente;
use App\Models\MPedido;
use App\Models\MPedidoProducto;
use App\Models\MProducto;
use App\Utils\Ulid;
use App\Views\VPedido;

class CPedido
{
    private MPedido $model;
    private VPedido $views;
    private MCliente $modelCliente;
    private MProducto $modelProducto;
    private MPedidoProducto $modelPedidoProducto;

    public function __construct()
    {
        $this->model = new MPedido();
        $this->views = new VPedido();
        $this->modelCliente = new MCliente();
        $this->modelProducto = new MProducto();
        $this->modelPedidoProducto = new MPedidoProducto();
    }

    public function showList(): void
    {
        $pedidos = $this->model->findAll();
        $this->views->showList($pedidos);
    }

    public function showForm(): void
    {
        $clientes = $this->modelCliente->findAll();
        $productos = $this->modelProducto->findAll();
        $this->views->showForm($productos, $clientes);
    }

    public function showFormPedido(int $id): void
    {
        $pedido = $this->model->find($id);
        $productos = $this->modelPedidoProducto->findAllByPedidoId($id);
        $this->views->showFormPedido($pedido, $productos);
    }

    public function storeProducto(array $request)
    {
        $productosCantidad = $request['productos']['cantidad'];
        $productosMonto = $request['productos']['monto'];
        $productosMontoTotal = $request['productos']['monto_total'];
        $productosItem = $request['productos']['producto_id'];

        $request['fecha'] = date('Y-m-d H:i:s');
        $request['codigo'] = Ulid::generate(6);

        $this->model->setRequest($request);
        $pedido = $this->model->save();

        if (!array_key_exists('error', $pedido)) {
            $this->modelPedidoProducto->eliminarPedido($pedido['id']);
            $montoTotal = 0;
            foreach ($productosCantidad as $key => $producto) {
                if ($producto != 0) {
                    $this->modelPedidoProducto->setRequest([
                        'producto_id' => $productosItem[$key],
                        'cantidad' => $productosCantidad[$key],
                        'monto' => $productosMonto[$key],
                        'monto_total' => $productosMontoTotal[$key],
                        'pedido_id' => $pedido['id'],
                    ]);
                    $this->modelPedidoProducto->save();
                    $montoTotal += (int)$productosMontoTotal[$key];
                }
            }
            $this->model->saveMontoTotal($pedido['id'], $montoTotal);
            header('Location: /pedido/productos/' . $pedido['id']);
        }
    }
}

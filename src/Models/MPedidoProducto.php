<?php

namespace App\Models;

use App\Utils\Sqlite;

class MPedidoProducto
{
    private int $id;
    private int $cantidad;
    private float $monto;
    private float $monto_total;
    private int $pedido_id;
    private int $producto_id;

    public function __construct()
    {
        $this->id = 0;
        $this->cantidad = 0;
        $this->monto = 0;
        $this->monto_total = 0;
        $this->pedido_id = 0;
        $this->producto_id = 0;
    }

    public function setRequest(array $request): void
    {
        $this->id = array_key_exists('id', $request) ? (int)$request['id'] : 0;
        $this->cantidad = array_key_exists('cantidad', $request) ? (int)$request['cantidad'] : 0;
        $this->monto = (array_key_exists('monto', $request) ? (float)$request['monto'] : 0);
        $this->monto_total = array_key_exists('monto_total', $request) ? (float)$request['monto_total'] : 0;
        $this->pedido_id = array_key_exists('pedido_id', $request) ? (int)$request['pedido_id'] : 0;
        $this->producto_id = array_key_exists('producto_id', $request) ? (int)$request['producto_id'] : 0;
    }

    public function find($value, string $column = 'id'): array
    {
        $query = "select * from pedido_producto where $column=?;";
        return Sqlite::fetchOne($query, [$value]);
    }

    public function findAll(): array
    {
        $query = "select * from pedido_producto; ";
        return Sqlite::fetchAll($query);
    }

    public function save(): array
    {
        if ($this->id != 0) {
            $query = 'update pedido_producto set cantidad=?,monto=?, monto_total=?,pedido_id=?,producto_id=? where id=?;';
            $values = [$this->cantidad, $this->monto, $this->monto_total, $this->pedido_id, $this->producto_id, $this->id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($this->id) : ['error' => 'Error en registra pedido'];
        }

        $query = 'insert into pedido_producto (cantidad, monto,monto_total, pedido_id, producto_id) values (?, ?, ?, ?, ?);';
        $values = [$this->cantidad, $this->monto, $this->monto_total, $this->pedido_id, $this->producto_id];
        $id = Sqlite::execInsert($query, $values);
        return $id > 0 ? $this->find($id) : ['error' => 'Error en registra pedido'];
    }

    public function eliminarPedido($pedidoId): void
    {
        $query = 'delete from pedido_producto where pedido_id=?';
        Sqlite::execUpdateOrDelete($query, [$pedidoId]);
    }

    public function findAllByPedidoId($pedidoId): array
    {
        $query = "select pp.*, p.nombre as producto from pedido_producto pp, producto p where pp.producto_id=p.id and pp.pedido_id=?;";
        return Sqlite::fetchAll($query, [$pedidoId]);
    }
}

<?php

namespace App\Models;

use App\Utils\Sqlite;

class MPedido
{
    private int $id;
    private string $fecha;
    private string $codigo;
    private string $detalle;
    private float $monto_total;
    private string $forma_de_pago;
    private bool $delivery;
    private string $estado;
    private int $cliente_id;

    public function __construct()
    {
        $this->id = 0;
        $this->fecha = date('Y-m-d H:i:s');
        $this->codigo = '';
        $this->detalle = '';
        $this->monto_total = 0.0;
        $this->forma_de_pago = '';
        $this->delivery = false;
        $this->estado = '';
        $this->cliente_id = 0;
    }

    public function setRequest(array $data): void
    {
        $this->id = array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->fecha = array_key_exists('fecha', $data) ? $data['fecha'] : date('Y-m-d H:i:s');
        $this->codigo = array_key_exists('codigo', $data) ? $data['codigo'] : '';
        $this->detalle = array_key_exists('detalle', $data) ? $data['detalle'] : '';
        $this->monto_total = array_key_exists('monto_total', $data) ? (float)$data['monto_total'] : 0;
        $this->forma_de_pago = array_key_exists('forma_de_pago', $data) ? $data['forma_de_pago'] : 'efectivo';
        $this->delivery = array_key_exists('delivery', $data);
        $this->estado = array_key_exists('estado', $data) ? $data['estado'] : 'pendiente';
        $this->cliente_id = array_key_exists('cliente_id', $data) ? (int)$data['cliente_id'] : 0;
    }

    public function find($value, string $column = 'id'): array
    {
        $query = "select p.*, c.nombres, c.apellidos from pedido p, cliente c where p.cliente_id=c.id and p.$column=?;";
        return Sqlite::fetchOne($query, [$value]);
    }

    public function findAll(): array
    {
        $query = "select p.*, c.nombres, c.apellidos from pedido p, cliente c where p.cliente_id=c.id order by fecha desc;";
        return Sqlite::fetchAll($query);
    }

    public function save(): array
    {
        if ($this->id !== 0) {
            $query = 'update pedido set detalle=?, monto_total=?, forma_de_pago=?, delivery=?, estado=?, cliente_id=? where id=?; ';
            $values = [$this->detalle, $this->monto_total, $this->forma_de_pago, $this->delivery, $this->estado, $this->cliente_id, $this->id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($this->id) : ['error' => 'Se ha producido un error al insertar el pedido'];
        }

        $query = 'insert into pedido (fecha, codigo, detalle, monto_total, forma_de_pago, delivery, estado, cliente_id) values (?, ?, ?, ?, ?, ?, ?, ?)';
        $values = [$this->fecha, $this->codigo, $this->detalle, $this->monto_total, $this->forma_de_pago, $this->delivery, $this->estado, $this->cliente_id];
        $id = Sqlite::execInsert($query, $values);
        return $id > 0 ? $this->find($id) : ['error' => 'Se ha producido un error al registrar el pedido'];
    }

    public function saveMontoTotal($pedidoId, $montoTotal): void
    {
        $query = 'update pedido set monto_total=? where id=?;';
        $values = [$montoTotal, $pedidoId];
        Sqlite::execUpdateOrDelete($query, $values);
    }
}

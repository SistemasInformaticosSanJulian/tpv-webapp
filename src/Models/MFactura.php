<?php

namespace App\Models;

use App\Utils\Sqlite;
use DateTime;

class MFactura
{
    private int $id;
    private int $monto_total;
    private datetime $fecha;
    private int $cajero_id;
    private int $pedido_id;
    private int $cliente_id;

    public function __construct()
    {
        $this->id = 0;
        $this->monto_total = 0;
        $this->fecha = new DateTime();
        $this->cajero_id = 0;
        $this->pedido_id = 0;
        $this->cliente_id = 0;
    }

    public function setRequest(array $data): void
    {
        $this->id = (array)$data['id'] ?? 0;
        $this->monto_total = array_key_exists('monto_total', $data) ? $data['monto_total'] : 0;
        $this->fecha = new DateTime();
        $this->cajero_id = array_key_exists('cajero_id', $data) ? $data['cajero_id'] : 0;
        $this->pedido_id = array_key_exists('pedido_id', $data) ? $data['pedido_id'] : 0;
        $this->cliente_id = array_key_exists('cliente_id', $data) ? $data['cliente_id'] : 0;
    }

    public function find($value, string $column = 'id'): array
    {
        $query = "select * from factura where $column=?; order by id desc;";
        return Sqlite::fetchOne($query, [$value]);
    }

    public function findAll(): array
    {
        $query = "select * from factura order by id desc;";
        return Sqlite::fetchAll($query);
    }

    public function save(): array
    {
        if ($this->id !== 0) {
            $query = 'update factura set monto_total=?, cajero_id=?, pedido_id=?, cliente_id=? where id=?';
            $values = [$this->monto_total, $this->fecha, $this->cajero_id, $this->pedido_id, $this->cliente_id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($this->id) : ['error' => 'Sin datos'];
        }

        $query = 'insert into factura (monto_total, cajero_id, pedido_id, cliente_id) values (?, ?, ?, ?)';
        $values = [$this->monto_total, $this->cajero_id, $this->pedido_id, $this->cliente_id];
        $id = Sqlite:: execInsert($query, $values);
        return $id > 0 ? $this->find($this->id) : ['error' => 'Sin datos para la factura'];
    }
}
<?php

namespace App\Models;

use App\Utils\Sqlite;
use DateTime;

class MOrdenCocina
{
    private int $id;
    private int $pedido_id;
    private string $fecha;
    public function __construct()
    {
        $this->id = 0;
        $this->pedido_id = 0;
        $this->fecha = '';
    }
    public function setRequest(array $data): void
    {
        $this->id = array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->pedido_id = array_key_exists('pedido_id', $data) ? (int)$data['pedido_id'] : 0;
        $this->fecha = '';
    }
    public function find($value, string $column = 'id'): array
    {
        $query = "select * from orden_cocina where $column=?; order by id desc;";
        return Sqlite::fetchOne($query, [$value]);
    }
    public function findAll(): array
    {
        $query = "select * from orden_cocina order by id desc;";
        return Sqlite::fetchAll($query);
    }
    public function save(): array
    {
        if ($this->id == 0) {
            $query = 'update orden_cocina set pedido_id=?, fecha=? where id=?';
            $values = [$this->pedido_id, $this->fecha, $this->id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($id) : ['error' => 'Error al actualizar orden de cocina.'];
        }

        $query = 'insert into orden_cocina (pedido_id, pedido_fecha) values (?, ?)';
        $id = $values = [$this->pedido_id, $this->fecha->getTimestamp()];
        Sqlite::execInsert($query, $values);
        return $id > 0 ? $this->find($id) : ['error' => 'Error al insertar orden de cocina.'];
    }
}

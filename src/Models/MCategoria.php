<?php

namespace App\Models;

use App\Utils\Sqlite;

class MCategoria
{
    private int $id;
    private string $nombre;

    public function __construct()
    {
        $this->id = 0;
        $this->nombre = "";
    }

    public function setRequest(array $data): void
    {
        $this->id = array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->nombre = array_key_exists('nombre', $data) ? $data['nombre'] : '';
    }

    public function find($value, string $column = 'id'): array
    {
        $query = "select * from categoria where $column=?;";
        return Sqlite::fetchOne($query, [$value]);
    }

    public function findAll(): array
    {
        $query = "select * from categoria order by nombre;";
        return Sqlite::fetchAll($query);
    }

    public function save(): array
    {
        if ($this->id !== 0) {
            $query = 'update categoria set nombre=? where id=?;';
            $values = [$this->nombre, $this->id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($this->id) : ['error' => 'Error en el registro'];
        }

        $query = 'insert into categoria (nombre) values (?);';
        $values = [$this->nombre];
        $id = Sqlite::execInsert($query, $values);
        return $id > 0 ? $this->find($id) : ['error' => 'Error al registrar el producto'];
    }
}

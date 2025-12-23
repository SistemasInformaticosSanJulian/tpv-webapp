<?php

namespace App\Models;

use App\Utils\Sqlite;

class MProducto
{
    private int $id;
    private string $nombre;
    private string $imagen;
    private string $descripcion;
    private int $precio;
    private int $categoria_id;

    public function __construct()
    {
        $this->id = 0;
        $this->nombre = "";
        $this->imagen = "";
        $this->descripcion = "";
        $this->precio = 0;
        $this->categoria_id = 0;
    }

    public function setRequest(array $data): void
    {
        $this->id = array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->nombre = array_key_exists('nombre', $data) ? $data['nombre'] : '';
        $this->imagen = array_key_exists('imagen', $data) ? $data['imagen'] : '';
        $this->descripcion = array_key_exists('descripcion', $data) ? $data['descripcion'] : '';
        $this->precio = array_key_exists('precio', $data) ? (float)$data['precio'] : 0.0;
        $this->categoria_id = array_key_exists('categoria_id', $data) ? (int)$data['categoria_id'] : 0;
    }

    public function find($value, string $column = 'id'): array
    {
        $query = "select * from producto where $column=?;";
        return Sqlite::fetchOne($query, [$value]);
    }

    public function findAll(): array
    {
        $query = "select p.*, c.nombre as categoria from producto p, categoria c where p.categoria_id=c.id order by p.nombre, p.categoria_id;";
        return Sqlite::fetchAll($query);
    }

    public function save(): array
    {
        if ($this->id !== 0) {
            $query = 'update producto set nombre=?,imagen=?,descripcion=?,precio=?,categoria_id=? where id=?;';
            $values = [$this->nombre, $this->imagen, $this->descripcion, $this->precio, $this->categoria_id, $this->id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($this->id) : ['error' => 'Error al actualizar el producto'];
        }

        $query = 'insert into producto (nombre, imagen, descripcion, precio, categoria_id) values (?, ?, ?, ?, ?);';
        $values = [$this->nombre, $this->imagen, $this->descripcion, $this->precio, $this->categoria_id];
        $id = Sqlite::execInsert($query, $values);
        return $id > 0 ? $this->find($id) : ['error' => 'Error al registrar el producto'];
    }
}

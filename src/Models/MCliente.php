<?php

namespace App\Models;

use App\Utils\Sqlite;

class MCliente
{
    private int $id;
    private string $nombres;
    private string $apellidos;
    private string $celular;
    private string $correo;

    public function __construct()
    {
        $this->id = 0;
        $this->nombres = "";
        $this->apellidos = "";
        $this->celular = "";
        $this->correo = "";
    }

    public function setRequest(array $data): void
    {
        $this->id = array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->nombres = array_key_exists('nombres', $data) ? $data['nombres'] : '';
        $this->apellidos = array_key_exists('apellidos', $data) ? $data['apellidos'] : '';
        $this->celular = array_key_exists('celular', $data) ? $data['celular'] : '';
        $this->correo = array_key_exists('correo', $data) ? $data['correo'] : '';
    }

    public function find($value, string $column = 'id'): array
    {
        $query = "select * from cliente where $column=?;";
        return Sqlite::fetchOne($query, [$value]);
    }

    public function findAll(): array
    {
        $query = "select * from cliente order by nombres ;";
        return Sqlite::fetchAll($query);
    }

    public function save(): array
    {
        if ($this->id !== 0) {
            $query = 'update cliente set nombres=?, apellidos=?, celular=?, correo=? where id=?; ';
            $values = [$this->nombres, $this->apellidos, $this->celular, $this->correo, $this->id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($this->id) : ['error' => 'Error al registrar el cliente'];
        }

        $query = 'insert into cliente (nombres, apellidos, celular, correo) values (?, ?, ?, ?);';
        $values = [$this->nombres, $this->apellidos, $this->celular, $this->correo];
        $id = Sqlite::execInsert($query, $values);
        return $id > 0 ? $this->find($id) : ['error' => 'Error al registrar el cliente'];
    }
}

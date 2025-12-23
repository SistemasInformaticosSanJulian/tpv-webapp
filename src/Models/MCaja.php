<?php

namespace App\Models;

use App\Utils\Sqlite;
use DateTime;

class MCaja
{
    private int $id;
    private int $cajero_id;
    private int $moneda_050;
    private int $moneda_1;
    private int $moneda_2;
    private int $moneda_5;
    private int $billete_10;
    private int $billete_20;
    private int $billete_50;
    private int $billete_100;
    private int $billete_200;
    private int $total_apertura;
    private int $total_cierre;
    private string $fecha_apertura;
    private string $fecha_cierre;

    public function __construct()
    {
        $this->id = 0;
        $this->cajero_id = 0;
        $this->moneda_050 = 0;
        $this->moneda_1 = 0;
        $this->moneda_2 = 0;
        $this->moneda_5 = 0;
        $this->billete_10 = 0;
        $this->billete_20 = 0;
        $this->billete_50 = 0;
        $this->billete_100 = 0;
        $this->billete_200 = 0;
        $this->total_apertura = 0;
        $this->total_cierre = 0;
        $this->fecha_apertura = '';
        $this->fecha_cierre = '';
    }

    public function setRequest(array $data): void
    {
        $this->id = array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->cajero_id = array_key_exists('cajero_id', $data) ? (int)$data['cajero_id'] : 0;
        $this->moneda_050 = array_key_exists('moneda_050', $data) ? (int)$data['moneda_050'] : 0;
        $this->moneda_1 = array_key_exists('moneda_1', $data) ? (int)$data['moneda_1'] : 0;
        $this->moneda_2 = array_key_exists('moneda_2', $data) ? (int)$data['moneda_2'] : 0;
        $this->moneda_5 = array_key_exists('moneda_5', $data) ? (int)$data['moneda_5'] : 0;
        $this->billete_10 = array_key_exists('billete_10', $data) ? (int)$data['billete_10'] : 0;
        $this->billete_20 = array_key_exists('billete_20', $data) ? (int)$data['billete_10'] : 0;
        $this->billete_50 = array_key_exists('billete_50', $data) ? (int)$data['billete_50'] : 0;
        $this->billete_100 = array_key_exists('billete_100', $data) ? (int)$data['billete_100'] : 0;
        $this->billete_200 = array_key_exists('billete_200', $data) ? (int)$data['billete_200'] : 0;
        $this->total_apertura = array_key_exists('total_apertura', $data) ? (int)$data['total_apertura'] : 0;
        $this->total_cierre = array_key_exists('total_cierre', $data) ? (int)$data['total_cierre'] : 0;
        $this->fecha_apertura = array_key_exists('fecha_apertura', $data) ? $data['fecha_apertura'] : '';
        $this->fecha_cierre = array_key_exists('fecha_cierre', $data) ? $data['fecha_cierre'] : '';
    }

    public function find($value, string $column = 'id'): array
    {
        $query = "select * from caja where $column=?; order by id desc;";
        return Sqlite::fetchOne($query, [$value]);
    }

    public function findAll(): array
    {
        $query = "select * from caja order by id desc;";
        return Sqlite::fetchAll($query);
    }

    public function findAllCajero(int $cajeroId): array
    {
        $query = "select * from caja where cajero_id = $cajeroId order by fecha_apertura desc;";
        return Sqlite::fetchAll($query);
    }

    public function save(): array
    {
        if ($this->id !== 0) {
            $query = 'update caja set cajero_id=?, moneda_050=?, moneda_1=?, moneda_2=?, moneda_5=?, billete_10=?, billete_20=?, billete_50=?, billete_100=?, billete_200=?, total_apertura=?, total_cierre=?, fecha_apertura=?,fecha_cierre=? where id=?; ';
            $values = [$this->cajero_id, $this->moneda_050, $this->moneda_1, $this->moneda_2, $this->moneda_5, $this->billete_10, $this->billete_20, $this->billete_50, $this->billete_100, $this->billete_200, $this->total_apertura, $this->total_cierre, $this->fecha_apertura, $this->fecha_cierre, $this->id];
            $id = Sqlite::execUpdateOrDelete($query, $values);
            return $id > 0 ? $this->find($this->id) : ['error' => 'sin datos'];
        }
        $query = 'insert into caja (cajero_id, moneda_050, moneda_1, moneda_2, moneda_5, billete_10, billete_20, billete_50, billete_100, billete_200, total_apertura, total_cierre, fecha_apertura, fecha_cierre) values (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);';
        $values = [$this->cajero_id, $this->moneda_050, $this->moneda_1, $this->moneda_2, $this->moneda_5, $this->billete_10, $this->billete_20, $this->billete_50, $this->billete_100, $this->billete_200, $this->total_apertura, $this->total_cierre, $this->fecha_apertura, $this->fecha_cierre];
        $id = Sqlite::execInsert($query, $values);
        return $id > 0 ? $this->find($id) : ['error' => 'sin datos'];
    }
}

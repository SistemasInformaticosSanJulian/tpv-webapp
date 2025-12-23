<?php

namespace App\Controllers;

use App\Models\MCaja;
use App\Models\MCajero;
use App\Views\VCaja;

class CCaja
{
    private MCaja $model;
    private VCaja $views;
    private MCajero $modelCajero;

    public function __construct()
    {
        $this->model = new MCaja();
        $this->views = new VCaja();
        $this->modelCajero = new MCajero();
    }

    public function showForm(int $id = 0): void
    {
        $caja = $this->model->find($id);
        $cajas = $this->model->findAll();
        $this->views->showForm($cajas, $caja);
    }

    public function store(array $request): void
    {
        if ($request['estado'] == 'apertura') {
            $request['fecha_apertura'] = date('Y-m-d H:i:s');
            $m050 = (int)$request['moneda_050'];
            $m1 = (int)$request['moneda_1'];
            $m2 = (int)$request['moneda_2'];
            $m5 = (int)$request['moneda_5'];
            $b10 = (int)$request['billete_10'];
            $b20 = (int)$request['billete_20'];
            $b50 = (int)$request['billete_50'];
            $b100 = (int)$request['billete_100'];
            $b200 = (int)$request['billete_200'];
            $total_apertura = ($m050 / 2) + $m1 + ($m2 * 2) + ($m5 * 5) + ($b10 * 10) + ($b20 * 20) + ($b50 * 50) + ($b100 * 100) + ($b200 * 200);
            $request['total_apertura'] = $total_apertura;
        }

        if ($request['estado'] == 'cierre') {
            $request['fecha_cierre'] = date('Y-m-d H:i:s');
            $m050 = (int)$request['moneda_050'];
            $m1 = (int)$request['moneda_1'];
            $m2 = (int)$request['moneda_2'];
            $m5 = (int)$request['moneda_5'];
            $b10 = (int)$request['billete_10'];
            $b20 = (int)$request['billete_20'];
            $b50 = (int)$request['billete_50'];
            $b100 = (int)$request['billete_100'];
            $b200 = (int)$request['billete_200'];
            $total_cierre = ($m050 / 2) + $m1 + ($m2 * 2) + ($m5 * 5) + ($b10 * 10) + ($b20 * 20) + ($b50 * 50) + ($b100 * 100) + ($b200 * 200);
            $request['total_cierre'] = $total_cierre - ((int)$request['total_apertura']);
        }

        $usuarioId = CSession::getInstance()->getUserId();
        $cajero = $this->modelCajero->find($usuarioId, 'usuario_id');
        $request['cajero_id'] = $cajero['id'] ?? 0;
        $this->model->setRequest($request);
        $caja = $this->model->save();

        if (!array_key_exists('error', $caja)) {
            header('Location: /caja/' . $caja['id']);
            return;
        }
        $caja = $request;
        $cajas = $this->model->findAllCajero($request['cajero_id']);
        $this->views->showForm($cajas, $caja);
    }

}

<?php

namespace App\Controllers;

use App\Models\MFactura;
use App\Views\VFactura;

class CFactura
{
    private MFactura $model;
    private VFactura $views;

    public function __construct()
    {
        $this->model = new MFactura();
        $this->views = new VFactura();
    }

    public function showForm(int $id = 0): void
    {
        $factura = $this->model->find($id);
        $factura = $this->views->findAll();
    }

    public function store(array $data): void
    {
        $this->model->setRequest($data);
        $factura = $this->model->save();
        if (!array_key_exists('error', $factura)) {
            header('Location: /factura/' . $factura['id']);
            return;
        }
        $factura = $data;
        $factura = $this->model->findAll();
        $this->views->showForm($factura, $factura);
    }

}
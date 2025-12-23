<?php

namespace App\Controllers;

use App\Views\VOrdenCocina;

class COrdenCocina
{
    private MOrdenCocina $model;
    private VOrdenCocina $views;

    public function __construct()
    {
        $this->model = new VOrdenCocina();
        $this->views = new VOrdenCocina();
    }

    public function sowForm(int $id = 0): void
    {
        $orden_cocina = $this->model->find($id);
        $ordenes_cocina = $this->model->findAll();
        $this->views->showForm($ordenes_cocina, $orden_cocina);
    }

    public function store(array $data): void
    {
        $this->model->setRequest($data);
        $orden_cocina = $this->model->save();
        if (!array_key_exists('error', $orden_cocina)) {
            header('Location: /orden_cocina/' . $orden_cocina['id']);
            return;
        }
        $orden_cocina = $reques;
        $orden_cocina = $this->model->findAll();
        $this->views->showForm($orden_cocina, $orden_cocina);
    }
}
<?php

namespace App\Controllers;

use App\Models\MCliente;
use App\Views\VCliente;


class CCliente
{
    private MCliente $model;
    private VCliente $view;

    public function __construct()
    {
        $this->model = new MCliente();
        $this->view = new VCliente();
    }

    public function showForm(int $id = 0): void
    {
        $cliente = $this->model->find($id);
        $clientes = $this->model->findAll();
        $this->view->showForm($clientes, $cliente);
    }

    public function store(array $request): void
    {
        $this->model->setRequest($request);
        $categora = $this->model->save();
        if (!array_key_exists('error', $categora)) {
            header('Locatio: /cliente/' . $categora['id']);
            return;
        }
        $cliente = $request;
        $clientes = $this->model->findAll();
        $this->view->showForm($clientes, $cliente);
    }
}

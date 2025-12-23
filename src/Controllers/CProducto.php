<?php

namespace App\Controllers;

use App\Models\MCategoria;
use App\Models\MProducto;
use App\Views\VProducto;

class CProducto
{
    private MProducto $model;
    private VProducto $view;
    private MCategoria $modelCategoria;

    public function __construct()
    {
        $this->model = new MProducto();
        $this->view = new VProducto();
        $this->modelCategoria = new MCategoria();
    }

    public function showForm(int $id = 0): void
    {
        $producto = $this->model->find($id);
        $productos = $this->model->findAll();
        $categorias = $this->modelCategoria->findAll();
        $this->view->showForm($categorias, $productos, $producto);
    }

    public function store(array $request): void
    {
        $this->model->setRequest($request);
        $producto = $this->model->save();
        if (!array_key_exists('error', $producto)) {
            header('Location: /producto/' . $producto['id']);
            return;
        }
        $producto = $request;
        $productos = $this->model->findAll();
        $categorias = $this->modelCategoria->findAll();
        $this->views->showform($categorias, $productos, $producto);
    }
}

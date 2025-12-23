<?php

namespace App\Controllers;

use  App\Models\MCategoria;
use  App\Views\VCategoria;


class CCategoria
{
    private MCategoria $model;
    private VCategoria $views;

    public function __construct()
    {
        $this->model = new MCategoria();
        $this->views = new VCategoria();
    }

    public function showForm(int $id = 0): void
    {
        $categoria = $this->model->find($id);
        $categorias = $this->model->findAll();
        $this->views->showForm($categorias, $categoria);
    }

    public function store(array $request): void
    {
        $this->model->setRequest($request);
        $categoria = $this->model->save();
        if (!array_key_exists('error', $categoria)) {
            header('Location: /categoria/' . $categoria['id']);
            return;
        }
        $categoria = $request;
        $categorias = $this->model->findAll();
        $this->views->showForm($categorias, $categoria);
    }
}

<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MCajero;
use App\Views\VCajero;

class CCajero
{
    private VCajero $view;
    private MCajero $model;

    public function __construct()
    {
        $this->view = new VCajero();
        $this->model = new MCajero();
    }

    public function showForm(): void
    {
        $usuario['id'] = CSession::getInstance()->getUserId();
        $usuario['nombre'] = CSession::getInstance()->getUserName();

        $cajero = $this->model->find($usuario['id'], 'usuario_id');
        $this->view->showForm($usuario, $cajero);
    }

    public function store(array $request): void
    {
        $this->model->setRequest($request);
        $cajero = $this->model->save();
        if (!array_key_exists('error', $cajero)) {
            header('Location: /cajero');
            return;
        }

        $usuario['id'] = CSession::getInstance()->getUserId();
        $usuario['nombre'] = CSession::getInstance()->getUserName();
        $this->view->showForm($usuario, $cajero);
    }
}

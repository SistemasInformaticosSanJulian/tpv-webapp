<?php

namespace App\Views;

class VCliente
{
    public function showForm(array $clientes, array $cliente = []): void
    {
        $tittle = 'Cliente';
        $content = '../templates/cliente/formulario.html';
        include '../templates/layouts/base.html';
    }
}
<?php

declare(strict_types=1);

namespace App\Views;

class VCajero
{
    public function showForm(array $usuario, array $cajero): void
    {
        $title = 'Datos del cajero';
        $content = '../templates/cajero/formulario.html';
        include '../templates/layouts/base.html';
    }
}

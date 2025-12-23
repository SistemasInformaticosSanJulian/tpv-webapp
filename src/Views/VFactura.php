<?php

namespace App\Views;

class VFactura
{
    public function showForm(array $facturas, array $factura = []): void
    {
        $title = 'Facturas';
        $content = '../templates/factura/formulario.html';
        include '../templates/layouts/base.html';
    }
}
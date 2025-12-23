<?php

namespace App\Views;

class VCaja
{
    public function showForm(array $cajas, array $caja): void
    {
        $title = 'Apertura y cierre de caja';
        $content = '../templates/caja/formulario.html';
        include '../templates/layouts/base.html';
    }

}
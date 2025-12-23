<?php

namespace App\Views;

class VProducto
{
    public function showForm(array $categorias, array $productos, array $producto = []): void
    {
        $tittle = 'Productos';
        $content = '../templates/producto/formulario.html';
        include '../templates/layouts/base.html';
    }
}

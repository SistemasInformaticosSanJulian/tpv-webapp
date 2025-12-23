<?php

namespace App\Views;

class VCategoria
{
    public function showForm(array $categorias, array $categoria): void
    {
        $title = 'Categorias de productos';
        $content = '../templates/categoria/formulario.html';
        include '../templates/layouts/base.html';
    }
}
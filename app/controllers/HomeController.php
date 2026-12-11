<?php

class HomeController
{
    public function index()
    {
        $produto = new Produto();
        $produtos = $produto->listar();

        $titulo = 'Cuidados Capilares';
        require 'app/views/home.php';
    }
}

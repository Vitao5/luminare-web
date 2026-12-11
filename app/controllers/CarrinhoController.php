<?php

class CarrinhoController
{
    public function index()
    {
        $carrinho = new Carrinho();
        $itens = $carrinho->itens();
        $total = $carrinho->total($itens);

        $titulo = 'Carrinho';
        require 'app/views/carrinho.php';
    }

    public function adicionar()
    {
        $carrinho = new Carrinho();
        $carrinho->adicionar($_POST['id']);

        header('Location: index.php?rota=carrinho');
    }

    public function atualizar()
    {
        $carrinho = new Carrinho();
        $carrinho->atualizar($_POST['id'], $_POST['quantidade']);

        header('Location: index.php?rota=carrinho');
    }

    public function remover()
    {
        $carrinho = new Carrinho();
        $carrinho->remover($_POST['id']);

        header('Location: index.php?rota=carrinho');
    }

    public function limpar()
    {
        $carrinho = new Carrinho();
        $carrinho->limpar();

        header('Location: index.php?rota=carrinho');
    }
}

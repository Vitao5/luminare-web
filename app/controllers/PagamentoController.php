<?php

class PagamentoController
{
    public function index()
    {
        $carrinho = new Carrinho();
        $itens = $carrinho->itens();
        $total = $carrinho->total($itens);

        $titulo = 'Pagamento';
        require 'app/views/pagamento.php';
    }

    public function pagar()
    {
        $carrinho = new Carrinho();
        $carrinho->limpar();

        $titulo = 'Pagamento aprovado';
        require 'app/views/confirmacao.php';
    }
}

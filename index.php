<?php
session_start();

$_SESSION['carrinho'] = $_SESSION['carrinho'] ?? [];

require 'app/models/Model.php';
require 'app/models/Produto.php';
require 'app/models/Carrinho.php';
require 'app/controllers/HomeController.php';
require 'app/controllers/CarrinhoController.php';
require 'app/controllers/PagamentoController.php';

$rota = $_GET['rota'] ?? 'home';

switch ($rota) {
    case 'carrinho':
        $controller = new CarrinhoController();
        $controller->index();
        break;
    case 'carrinho/adicionar':
        $controller = new CarrinhoController();
        $controller->adicionar();
        break;
    case 'carrinho/atualizar':
        $controller = new CarrinhoController();
        $controller->atualizar();
        break;
    case 'carrinho/remover':
        $controller = new CarrinhoController();
        $controller->remover();
        break;
    case 'carrinho/limpar':
        $controller = new CarrinhoController();
        $controller->limpar();
        break;
    case 'pagamento':
        $controller = new PagamentoController();
        $controller->index();
        break;
    case 'pagamento/pagar':
        $controller = new PagamentoController();
        $controller->pagar();
        break;
    default:
        $controller = new HomeController();
        $controller->index();
}

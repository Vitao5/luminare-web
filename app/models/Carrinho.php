<?php

class Carrinho
{
    public function adicionar($id)
    {
        $quantidade = $_SESSION['carrinho'][$id] ?? 0;
        $_SESSION['carrinho'][$id] = $quantidade + 1;
    }

    public function atualizar($id, $quantidade)
    {
        if ($quantidade > 0) {
            $_SESSION['carrinho'][$id] = $quantidade;
        } else {
            $this->remover($id);
        }
    }

    public function remover($id)
    {
        $novoCarrinho = [];

        foreach ($_SESSION['carrinho'] as $produtoId => $quantidade) {
            if ($produtoId != $id) {
                $novoCarrinho[$produtoId] = $quantidade;
            }
        }

        $_SESSION['carrinho'] = $novoCarrinho;
    }

    public function limpar()
    {
        $_SESSION['carrinho'] = [];
    }

    public function itens()
    {
        $produto = new Produto();
        $itens = [];

        foreach ($_SESSION['carrinho'] as $id => $quantidade) {
            $item = $produto->buscar($id);
            $item['quantidade'] = $quantidade;
            $item['subtotal'] = $item['preco'] * $quantidade;
            $itens[] = $item;
        }

        return $itens;
    }

    public function total($itens)
    {
        $total = 0;
        foreach ($itens as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }
}

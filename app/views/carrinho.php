<?php require 'app/views/layout/topo.php'; ?>

    <main class="pagina-carrinho">
        <h2>Seu carrinho</h2>

        <?php if (count($itens) == 0): ?>
            <div class="carrinho-vazio">
                <p>Seu carrinho está vazio.</p>
                <a class="botao" href="index.php#produtos">Ver produtos</a>
            </div>
        <?php else: ?>
            <table class="tabela-carrinho">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens as $item): ?>
                        <tr>
                            <td class="produto">
                                <img src="<?= $item['imagem'] ?>" alt="<?= $item['nome'] ?>">
                                <?= $item['nome'] ?>
                            </td>
                            <td data-label="Preço">R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                            <td data-label="Quantidade">
                                <form class="form-quantidade" action="index.php?rota=carrinho/atualizar" method="post">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <input type="number" name="quantidade" value="<?= $item['quantidade'] ?>">
                                    <button type="submit">Atualizar</button>
                                </form>
                            </td>
                            <td data-label="Subtotal">R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></td>
                            <td>
                                <form action="index.php?rota=carrinho/remover" method="post">
                                    <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                    <button class="remover" type="submit">Remover</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="resumo">
                <p>Total: <strong>R$ <?= number_format($total, 2, ',', '.') ?></strong></p>
                <div class="acoes">
                    <form action="index.php?rota=carrinho/limpar" method="post">
                        <button class="botao botao-claro" type="submit">Esvaziar carrinho</button>
                    </form>
                    <a class="botao botao-claro" href="index.php#produtos">Continuar comprando</a>
                    <a class="botao" href="index.php?rota=pagamento">Ir para o pagamento</a>
                </div>
            </div>
        <?php endif; ?>
    </main>

<?php require 'app/views/layout/rodape.php'; ?>

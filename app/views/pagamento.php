<?php require 'app/views/layout/topo.php'; ?>

    <main class="pagina-carrinho">
        <h2>Pagamento</h2>

        <div class="checkout">
            <form class="form-pagamento" action="index.php?rota=pagamento/pagar" method="post">
                <fieldset>
                    <legend>Seus dados</legend>
                    <label>
                        Nome completo
                        <input type="text" name="nome">
                    </label>
                    <label>
                        E-mail
                        <input type="email" name="email">
                    </label>
                </fieldset>

                <fieldset>
                    <legend>Cartão de crédito</legend>
                    <label>
                        Número do cartão
                        <input type="text" name="cartao_numero" placeholder="0000 0000 0000 0000">
                    </label>
                </fieldset>

                <button class="botao" type="submit">Confirmar pagamento</button>
            </form>

            <aside class="resumo-pedido">
                <h3>Resumo</h3>
                <?php foreach ($itens as $item): ?>
                    <p>
                        <span><?= $item['quantidade'] ?>x <?= $item['nome'] ?></span>
                        <span>R$ <?= number_format($item['subtotal'], 2, ',', '.') ?></span>
                    </p>
                <?php endforeach; ?>
                <p class="total">
                    <span>Total</span>
                    <strong>R$ <?= number_format($total, 2, ',', '.') ?></strong>
                </p>
                <a href="index.php?rota=carrinho">Voltar ao carrinho</a>
            </aside>
        </div>
    </main>

<?php require 'app/views/layout/rodape.php'; ?>

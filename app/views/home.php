<?php require 'app/views/layout/topo.php'; ?>

    <header class="header" id="inicio">
        <div class="headline">
            <p class="eyebrow">Cuidados capilares</p>
            <h1>Seu cabelo bem cuidado, todos os dias.</h1>
            <p>Produtos simples para hidratar, nutrir e proteger os fios.</p>
            <a class="botao" href="#produtos">Ver produtos</a>
        </div>
        <div class="img-headline">
            <img src="img/hero.jpg" alt="Frascos de óleo capilar sobre tecido claro">
        </div>
    </header>

    <main>
        <section class="produtos" id="produtos">
            <h2>Produtos em destaque</h2>
            <div class="cards">
                <?php foreach ($produtos as $produto): ?>
                    <article class="card">
                        <img src="<?= $produto['imagem'] ?>" alt="<?= $produto['nome'] ?>">
                        <h3><?= $produto['nome'] ?></h3>
                        <p><?= $produto['descricao'] ?></p>
                        <strong>R$ <?= number_format($produto['preco'], 2, ',', '.') ?></strong>
                        <form action="index.php?rota=carrinho/adicionar" method="post">
                            <input type="hidden" name="id" value="<?= $produto['id'] ?>">
                            <button class="botao" type="submit">Adicionar ao carrinho</button>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="contato" id="contato">
            <h2>Fale com a gente</h2>
            <p>Tem dúvidas sobre os produtos? Envie uma mensagem.</p>
            <a class="botao" href="https://api.whatsapp.com/send?phone=5534999322116" rel="noopener" target="_blank">Entrar em contato</a>
        </section>
    </main>

<?php require 'app/views/layout/rodape.php'; ?>

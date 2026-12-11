<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Lumire Hair: cuidados simples para cabelos saudáveis.">
    <title>Lumire Hair | <?= $titulo ?></title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <nav class="navbar">
        <a class="logo" href="index.php">Lumire Hair</a>
        <div class="menu">
            <a href="index.php#inicio">Início</a>
            <a href="index.php#produtos">Produtos</a>
            <a href="index.php#contato">Contato</a>
            <a class="link-carrinho" href="index.php?rota=carrinho">
                Carrinho
                <span class="contador"><?= array_sum($_SESSION['carrinho']) ?></span>
            </a>
        </div>
    </nav>

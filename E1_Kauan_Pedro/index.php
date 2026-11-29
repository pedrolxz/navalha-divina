<?php require_once 'dados.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($nomeNegocio) ?> - Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="stylesnavalha.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-gold">
    <div class="container">
        <a class="navbar-brand" href="index.php"><img src="https://i.imgur.com/euixHFI.png" alt="Navalha Divina"></a>
        <a class="navbar-brand" href="index.php"><?= e($nomeNegocio) ?></a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="servicos.php">Serviços</a>
            <a class="nav-link" href="contato.php">Agendamento</a>
        </div>
    </div>
</nav>
<div class="container text-center my-5">
    <h1 class="titulo">Bem-vindo à <?= e($nomeNegocio) ?></h1>
    <p class="subtitulo"><?= e($slogan) ?></p>
</div>
<div class="container">
    <div class="destaque">
        <div class="containercabelo">
            <div class="containerimagem"><img src="https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=800&q=80" alt="Corte de cabelo em barbearia"></div>
            <div class="containertextofoto">
                <h2>Corte Masculino</h2>
                <p class="textocabelo">Corte personalizado ao estilo de cada cliente.</p>
                <p>Trabalhamos com cortes tradicionais e modernos, sempre buscando deixar seu visual na régua.</p>
                <p class="textopreco">R$ 30,00</p>
                <a href="contato.php" class="btn btn-gold">Agendar corte</a>
            </div>
        </div>
    </div>
</div>
<div class="container mb-5">
    <h2 class="text-center mb-4">Nossos Serviços</h2>
    <div class="row">
        <?php foreach (array_slice($servicos, 0, 3) as $servico): ?>
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <img src="<?= e($servico['imagem']) ?>" class="card-img-top" alt="<?= e($servico['nome']) ?>">
                    <div class="card-body text-center">
                        <h5 class="card-title"><?= e($servico['nome']) ?></h5>
                        <p><?= e($servico['descricao']) ?></p>
                        <p class="preco">R$ <?= number_format($servico['preco'], 2, ',', '.') ?></p>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<div class="text-center mb-5"><a href="servicos.php" class="btn btn-dark btn-lg">Ver todos os serviços</a></div>
<footer class="text-center p-4"><p class="mb-0"><?= e($nomeNegocio) ?> | Contato: <?= e($contato) ?></p></footer>
</body>
</html>

<?php require_once 'dados.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($nomeNegocio) ?> - Serviços</title>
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
<div class="container text-center titulo-servicos">
    <h1 class="titulo">Nossos Serviços</h1>
    <p class="subtitulo">Confira os serviços oferecidos pela <?= e($nomeNegocio) ?>.</p>
</div>
<div class="container mb-5">
    <div class="row">
        <?php foreach ($servicos as $servico): ?>
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <img src="<?= e($servico['imagem']) ?>" class="card-img-top" alt="<?= e($servico['nome']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= e($servico['nome']) ?></h5>
                        <p class="card-text"><?= e($servico['descricao']) ?></p>
                        <p class="preco">R$ <?= number_format($servico['preco'], 2, ',', '.') ?></p>
                        <?php if ($servico['disponivel']): ?>
                            <span class="badge bg-success">Disponível</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Indisponível</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<footer class="text-center p-4"><p class="mb-0"><?= e($nomeNegocio) ?> | Contato: <?= e($contato) ?></p></footer>
</body>
</html>

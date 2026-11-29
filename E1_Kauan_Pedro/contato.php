
<?php
require_once 'dados.php';

$erros = [];
$sucesso = false;

$dados = [
    'nome' => '',
    'telefone' => '',
    'email' => '',
    'servico' => '',
    'mensagem' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($dados as $campo => $valor) {
        $dados[$campo] = trim($_POST[$campo] ?? '');
    }

    if ($dados['nome'] === '') {
        $erros[] = 'Informe seu nome.';
    }

    if ($dados['telefone'] === '') {
        $erros[] = 'Informe seu telefone.';
    }

    if ($dados['email'] === '' || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }

    if ($dados['servico'] === '') {
        $erros[] = 'Escolha um serviço.';
    } else {
        $servicoEncontrado = false;

        foreach ($servicos as $servico) {
            if ($servico['nome'] === $dados['servico']) {
                $servicoEncontrado = true;

                if (!$servico['disponivel']) {
                    $erros[] = 'Este serviço está indisponível no momento.';
                }

                break;
            }
        }

        if (!$servicoEncontrado) {
            $erros[] = 'Serviço inválido.';
        }
    }

    if (empty($erros)) {
        $sucesso = true;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($nomeNegocio) ?> - Agendamento</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="stylesnavalha.css">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-gold">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <img src="https://i.imgur.com/euixHFI.png" alt="Navalha Divina">
        </a>

        <a class="navbar-brand" href="index.php">
            <?= e($nomeNegocio) ?>
        </a>

        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Home</a>
            <a class="nav-link" href="servicos.php">Serviços</a>
            <a class="nav-link" href="contato.php">Agendamento</a>
        </div>
    </div>
</nav>

<div class="container my-5">
    <div class="formulario">

        <h1 class="titulo">Agende seu horário</h1>
        <p class="subtitulo mb-4">Escolha o serviço e informe seus dados.</p>

        <?php if (!empty($erros)): ?>
            <div class="alert alert-danger">
                <strong>Não foi possível enviar:</strong>
                <ul class="mb-0">
                    <?php foreach ($erros as $erro): ?>
                        <li><?= e($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($sucesso): ?>
            <div class="alert alert-success">
                Agendamento enviado com sucesso! Confira os dados abaixo.
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Dados recebidos</h5>

                    <p><strong>Nome:</strong> <?= e($dados['nome']) ?></p>
                    <p><strong>Telefone:</strong> <?= e($dados['telefone']) ?></p>
                    <p><strong>E-mail:</strong> <?= e($dados['email']) ?></p>
                    <p><strong>Serviço:</strong> <?= e($dados['servico']) ?></p>
                    <p><strong>Mensagem:</strong> <?= e($dados['mensagem'] ?: 'Nenhuma') ?></p>
                </div>
            </div>
        <?php endif; ?>

        <form method="POST" action="contato.php">

            <div class="mb-3">
                <label for="nome" class="form-label">Nome *</label>
                <input class="form-control" type="text" id="nome" name="nome"
                    value="<?= e($dados['nome']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="telefone" class="form-label">Telefone *</label>
                <input class="form-control" type="tel" id="telefone" name="telefone"
                    value="<?= e($dados['telefone']) ?>"
                    placeholder="(28) 99999-9999" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-mail *</label>
                <input class="form-control" type="email" id="email" name="email"
                    value="<?= e($dados['email']) ?>" required>
            </div>

            <div class="mb-3">
                <label for="servico" class="form-label">Serviço *</label>

                <select class="form-select" id="servico" name="servico" required>
                    <option value="">Selecione um serviço</option>

                    <?php foreach ($servicos as $servico): ?>
                        <option
                            value="<?= e($servico['nome']) ?>"
                            <?= $dados['servico'] === $servico['nome'] ? 'selected' : '' ?>
                            <?= !$servico['disponivel'] ? 'disabled' : '' ?>
                        >
                            <?= e($servico['nome']) ?> -
                            R$ <?= number_format($servico['preco'], 2, ',', '.') ?>
                            <?= !$servico['disponivel'] ? '(Indisponível)' : '' ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label for="mensagem" class="form-label">Observações</label>
                <textarea class="form-control" id="mensagem" name="mensagem" rows="4"><?= e($dados['mensagem']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-gold btn-lg">
                Enviar agendamento
            </button>

        </form>
    </div>
</div>

<footer class="text-center p-4">
    <p class="mb-0">
        <?= e($nomeNegocio) ?> | Contato: <?= e($contato) ?>
    </p>
</footer>

</body>
</html>

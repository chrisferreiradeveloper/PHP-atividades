<?php
$nome = trim($_POST['nome'] ?? '');
$nota1 = trim($_POST['nota1'] ?? '');
$nota2 = trim($_POST['nota2'] ?? '');
$erro = '';
$media = null;
$situacao = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_numeric($nota1) || !is_numeric($nota2) || $nota1 < 0 || $nota1 > 10 || $nota2 < 0 || $nota2 > 10) {
        $erro = 'Existe uma nota inválida.';
    } else {
        $media = ((float)$nota1 + (float)$nota2) / 2;
        if ($media >= 7) {
            $situacao = 'APROVADO';
        } elseif ($media >= 4) {
            $situacao = 'RECUPERAÇÃO';
        } else {
            $situacao = 'REPROVADO';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de Média</title>
</head>
<body>
    <h1>Calculadora de Média</h1>
    <form method="post">
        <p>Nome: <input type="text" name="nome" value="<?= htmlspecialchars($nome, ENT_QUOTES) ?>"></p>
        <p>Nota 1: <input type="text" name="nota1" value="<?= htmlspecialchars($nota1, ENT_QUOTES) ?>"></p>
        <p>Nota 2: <input type="text" name="nota2" value="<?= htmlspecialchars($nota2, ENT_QUOTES) ?>"></p>
        <button type="submit">Calcular</button>
    </form>

    <?php if ($erro !== ''): ?>
        <p style="color:red"><?= $erro ?></p>
    <?php endif; ?>

    <?php if ($media !== null): ?>
        <p>Aluno: <?= htmlspecialchars($nome, ENT_QUOTES) ?></p>
        <p>Média: <?= number_format($media, 2, ',', '.') ?></p>
        <p>Situação: <?= $situacao ?></p>
    <?php endif; ?>
</body>
</html>

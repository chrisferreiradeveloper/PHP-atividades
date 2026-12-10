<?php
$nome = trim($_POST['nome'] ?? '');
$curso = trim($_POST['curso'] ?? '');
$idade = trim($_POST['idade'] ?? '');
$erro = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nome === '' || !is_numeric($idade) || $idade <= 0) {
        $erro = 'Existem dados inválidos.';
    } else {
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Aluno</title>
</head>
<body>
    <h1>Cadastro de Aluno</h1>
    <form method="post">
        <p>Nome: <input type="text" name="nome" value="<?= htmlspecialchars($nome, ENT_QUOTES) ?>"></p>
        <p>Curso: <input type="text" name="curso" value="<?= htmlspecialchars($curso, ENT_QUOTES) ?>"></p>
        <p>Idade: <input type="number" name="idade" value="<?= htmlspecialchars($idade, ENT_QUOTES) ?>"></p>
        <button type="submit">Enviar</button>
    </form>

    <?php if ($erro !== ''): ?>
        <p style="color:red"><?= $erro ?></p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <h2>Resumo</h2>
        <p>Nome: <?= htmlspecialchars($nome, ENT_QUOTES) ?></p>
        <p>Curso: <?= htmlspecialchars($curso, ENT_QUOTES) ?></p>
        <p>Idade: <?= htmlspecialchars($idade, ENT_QUOTES) ?></p>
    <?php endif; ?>
</body>
</html>

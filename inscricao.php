<?php
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$idade = trim($_POST['idade'] ?? '');
$cidade = trim($_POST['cidade'] ?? '');
$curso = trim($_POST['curso'] ?? '');
$erro = '';
$sucesso = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nome === '') {
        $erro = 'O nome é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Informe um e-mail válido.';
    } elseif (!is_numeric($idade) || $idade < 16) {
        $erro = 'A idade mínima é 16 anos.';
    } elseif ($cidade === '') {
        $erro = 'Informe a cidade.';
    } elseif ($curso === '') {
        $erro = 'Selecione um curso.';
    } else {
        $sucesso = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Inscrição — Workshop EventTech</title>
</head>
<body>
    <h1>Inscrição — Workshop EventTech</h1>
    <form method="post">
        <p>Nome completo: <input type="text" name="nome" value="<?= htmlspecialchars($nome, ENT_QUOTES) ?>"></p>
        <p>E-mail: <input type="text" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES) ?>"></p>
        <p>Idade: <input type="number" name="idade" value="<?= htmlspecialchars($idade, ENT_QUOTES) ?>"></p>
        <p>Cidade: <input type="text" name="cidade" value="<?= htmlspecialchars($cidade, ENT_QUOTES) ?>"></p>
        <p>Curso desejado:
            <select name="curso">
                <option value="">-- Selecione --</option>
                <option value="Desenvolvimento Web" <?= $curso === 'Desenvolvimento Web' ? 'selected' : '' ?>>Desenvolvimento Web</option>
                <option value="Banco de Dados" <?= $curso === 'Banco de Dados' ? 'selected' : '' ?>>Banco de Dados</option>
                <option value="Inteligência Artificial" <?= $curso === 'Inteligência Artificial' ? 'selected' : '' ?>>Inteligência Artificial</option>
            </select>
        </p>
        <button type="submit">Inscrever</button>
    </form>

    <?php if ($erro !== ''): ?>
        <p style="color:red"><?= htmlspecialchars($erro, ENT_QUOTES) ?></p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <p style="color:green">Inscrição realizada com sucesso!</p>
        <p>Nome: <?= htmlspecialchars($nome, ENT_QUOTES) ?></p>
        <p>Cidade: <?= htmlspecialchars($cidade, ENT_QUOTES) ?></p>
        <p>Curso: <?= htmlspecialchars($curso, ENT_QUOTES) ?></p>
    <?php endif; ?>
</body>
</html>

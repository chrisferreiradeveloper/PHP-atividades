<?php
$nome = trim($_POST['nome'] ?? '');
$categoria = trim($_POST['categoria'] ?? '');
$preco = trim($_POST['preco'] ?? '');
$quantidade = trim($_POST['quantidade'] ?? '');
$erros = [];
$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $precoNum = str_replace(',', '.', $preco);

    if ($nome === '') {
        $erros[] = 'O nome é obrigatório.';
    }
    if ($categoria === '') {
        $erros[] = 'A categoria é obrigatória.';
    }
    if (!is_numeric($precoNum) || $precoNum <= 0) {
        $erros[] = 'O preço deve ser maior que zero.';
    }
    if (filter_var($quantidade, FILTER_VALIDATE_INT) === false || $quantidade < 0) {
        $erros[] = 'A quantidade não pode ser negativa.';
    }

    if (empty($erros)) {
        require 'conexao.php';

        $sql = 'INSERT INTO produtos (nome, categoria, preco, quantidade) VALUES (:nome, :categoria, :preco, :quantidade)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':nome', $nome);
        $stmt->bindValue(':categoria', $categoria);
        $stmt->bindValue(':preco', (float)$precoNum);
        $stmt->bindValue(':quantidade', (int)$quantidade, PDO::PARAM_INT);
        $stmt->execute();

        $mensagem = 'Produto cadastrado com sucesso!';
        $nome = $categoria = $preco = $quantidade = '';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produtos</title>
</head>
<body>
    <h1>Cadastro de Produtos</h1>

    <?php if ($mensagem !== ''): ?>
        <p style="color:green"><?= $mensagem ?></p>
    <?php endif; ?>

    <?php foreach ($erros as $erro): ?>
        <p style="color:red"><?= htmlspecialchars($erro, ENT_QUOTES) ?></p>
    <?php endforeach; ?>

    <form method="post">
        <p>Nome: <input type="text" name="nome" value="<?= htmlspecialchars($nome, ENT_QUOTES) ?>"></p>
        <p>Categoria: <input type="text" name="categoria" value="<?= htmlspecialchars($categoria, ENT_QUOTES) ?>"></p>
        <p>Preço: <input type="text" name="preco" value="<?= htmlspecialchars($preco, ENT_QUOTES) ?>"></p>
        <p>Quantidade: <input type="text" name="quantidade" value="<?= htmlspecialchars($quantidade, ENT_QUOTES) ?>"></p>
        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>

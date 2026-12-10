<?php
$cliente = trim($_POST['cliente'] ?? '');
$produto = trim($_POST['produto'] ?? '');
$preco = trim($_POST['preco'] ?? '');
$quantidade = trim($_POST['quantidade'] ?? '');
$tipo = $_POST['tipo'] ?? 'comum';
$erro = '';
$resumo = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($cliente === '' || $produto === '' || !is_numeric($preco) || $preco <= 0 || !is_numeric($quantidade) || $quantidade <= 0) {
        $erro = 'Existem dados inválidos.';
    } else {
        $preco = (float)$preco;
        $quantidade = (int)$quantidade;
        $subtotal = $preco * $quantidade;

        if ($subtotal >= 500) {
            $percentual = 10;
        } elseif ($subtotal >= 200) {
            $percentual = 5;
        } else {
            $percentual = 0;
        }

        if ($tipo === 'premium') {
            $percentual += 2;
        }

        $desconto = $subtotal * $percentual / 100;
        $total = $subtotal - $desconto;
        $resumo = true;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Simulador de Pedido</title>
</head>
<body>
    <h1>Simulador de Pedido</h1>
    <form method="post">
        <p>Cliente: <input type="text" name="cliente" value="<?= htmlspecialchars($cliente, ENT_QUOTES) ?>"></p>
        <p>Produto: <input type="text" name="produto" value="<?= htmlspecialchars($produto, ENT_QUOTES) ?>"></p>
        <p>Preço unitário: <input type="text" name="preco" value="<?= htmlspecialchars((string)$preco, ENT_QUOTES) ?>"></p>
        <p>Quantidade: <input type="text" name="quantidade" value="<?= htmlspecialchars((string)$quantidade, ENT_QUOTES) ?>"></p>
        <p>Tipo de cliente:
            <select name="tipo">
                <option value="comum" <?= $tipo === 'comum' ? 'selected' : '' ?>>Comum</option>
                <option value="premium" <?= $tipo === 'premium' ? 'selected' : '' ?>>Premium</option>
            </select>
        </p>
        <button type="submit">Simular</button>
    </form>

    <?php if ($erro !== ''): ?>
        <p style="color:red"><?= $erro ?></p>
    <?php endif; ?>

    <?php if ($resumo): ?>
        <h2>Resumo</h2>
        <p>Cliente: <?= htmlspecialchars($cliente, ENT_QUOTES) ?></p>
        <p>Produto: <?= htmlspecialchars($produto, ENT_QUOTES) ?></p>
        <p>Preço unitário: R$ <?= number_format($preco, 2, ',', '.') ?></p>
        <p>Quantidade: <?= $quantidade ?></p>
        <p>Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?></p>
        <p>Desconto total: <?= $percentual ?>%</p>
        <p>Valor do desconto: R$ <?= number_format($desconto, 2, ',', '.') ?></p>
        <p>Valor final: R$ <?= number_format($total, 2, ',', '.') ?></p>
    <?php endif; ?>
</body>
</html>

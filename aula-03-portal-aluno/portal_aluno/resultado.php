<?php
session_start();

$aluno = $_SESSION['aluno'] ?? null;

$sucesso = $_SESSION['sucesso'] ?? '';
unset($_SESSION['sucesso']);

include 'includes/cabecalho.php';
?>
<h2>Resultado</h2>

<?php if ($sucesso !== ''): ?>
    <p style="color:green"><?= htmlspecialchars($sucesso, ENT_QUOTES) ?></p>
<?php endif; ?>

<?php if ($aluno): ?>
    <p>Nome: <?= htmlspecialchars($aluno['nome'], ENT_QUOTES) ?></p>
    <p>E-mail: <?= htmlspecialchars($aluno['email'], ENT_QUOTES) ?></p>
    <p>Idade: <?= htmlspecialchars((string)$aluno['idade'], ENT_QUOTES) ?></p>
<?php else: ?>
    <p>Nenhum aluno cadastrado.</p>
<?php endif; ?>
<?php
include 'includes/rodape.php';

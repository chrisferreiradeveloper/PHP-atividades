<?php
session_start();

$erro = $_SESSION['erro'] ?? '';
unset($_SESSION['erro']);

$dados = $_SESSION['dados'] ?? [];
unset($_SESSION['dados']);

$nome = $dados['nome'] ?? '';
$email = $dados['email'] ?? '';
$idade = $dados['idade'] ?? '';

include 'includes/cabecalho.php';
?>
<h2>Cadastro</h2>

<?php if ($erro !== ''): ?>
    <p style="color:red"><?= htmlspecialchars($erro, ENT_QUOTES) ?></p>
<?php endif; ?>

<form method="post" action="processar_cadastro.php">
    <p>Nome: <input type="text" name="nome" value="<?= htmlspecialchars($nome, ENT_QUOTES) ?>"></p>
    <p>E-mail: <input type="text" name="email" value="<?= htmlspecialchars($email, ENT_QUOTES) ?>"></p>
    <p>Idade: <input type="text" name="idade" value="<?= htmlspecialchars($idade, ENT_QUOTES) ?>"></p>
    <button type="submit">Cadastrar</button>
</form>
<?php
include 'includes/rodape.php';

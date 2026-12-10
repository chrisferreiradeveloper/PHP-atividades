<?php
session_start();
require_once 'includes/funcoes.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

$nome = limparTexto($_POST['nome'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$idade = filter_var($_POST['idade'] ?? '', FILTER_VALIDATE_INT);

$erro = '';

if ($nome === '') {
    $erro = 'O nome é obrigatório.';
} elseif ($email === false) {
    $erro = 'Informe um e-mail válido.';
} elseif ($idade === false || $idade <= 0) {
    $erro = 'A idade deve ser um número inteiro maior que zero.';
}

if ($erro !== '') {
    $_SESSION['erro'] = $erro;
    $_SESSION['dados'] = [
        'nome' => $nome,
        'email' => trim($_POST['email'] ?? ''),
        'idade' => trim($_POST['idade'] ?? ''),
    ];
    header('Location: cadastro.php');
    exit;
}

$_SESSION['aluno'] = [
    'nome' => $nome,
    'email' => $email,
    'idade' => $idade,
];
$_SESSION['sucesso'] = 'Cadastro realizado com sucesso!';
header('Location: resultado.php');
exit;

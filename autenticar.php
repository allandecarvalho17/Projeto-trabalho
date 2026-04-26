<?php
require_once 'sessao.php';

$usuarioDigitado = $_POST['usuario'] ?? '';
$senhaDigitada = $_POST['senha'] ?? '';

$usuarioFixo = 'admin';
$senhaHash = password_hash('123', PASSWORD_DEFAULT);

if ($usuarioDigitado == $usuarioFixo && password_verify($senhaDigitada, $senhaHash)) {
    $_SESSION['logado'] = true;
    $_SESSION['usuario'] = 'Admin';

    header("Location: index.php");
    exit();
}

header("Location: login.php?msg=Usuário ou senha inválidos");
exit();
?>

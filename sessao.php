<?php
session_start();

if (!isset($_SESSION['transacoes'])) {
    $_SESSION['transacoes'] = [];
}

function verificarLogin() {
    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        header("Location: login.php?msg=Faça login primeiro");
        exit();
    }
}
?>

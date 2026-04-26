<?php
require_once 'sessao.php';
verificarLogin();

$_SESSION['transacoes'] = [];

header("Location: index.php?msg=Histórico zerado com sucesso");
exit();
?>

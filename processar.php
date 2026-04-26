<?php
require_once 'sessao.php';
verificarLogin();

$nome = trim($_POST['nome'] ?? '');
$valor = floatval($_POST['valor'] ?? 0);
$tipo = $_POST['tipo'] ?? '';

if ($nome == '' || $valor <= 0 || ($tipo != 'Receita' && $tipo != 'Despesa')) {
    header("Location: index.php?msg=Preencha todos os campos corretamente");
    exit();
}

$transacao = [
    'nome' => $nome,
    'valor' => $valor,
    'tipo' => $tipo,
    'data' => date('d/m/Y H:i:s')
];

$_SESSION['transacoes'][] = $transacao;

header("Location: index.php?msg=Transação cadastrada com sucesso");
exit();
?>

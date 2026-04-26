<?php
function formatarMoeda($valor) {
    return "R$ " . number_format($valor, 2, ',', '.');
}

function totalReceitas($transacoes) {
    $total = 0;

    foreach ($transacoes as $transacao) {
        if ($transacao['tipo'] == 'Receita') {
            $total += $transacao['valor'];
        }
    }

    return $total;
}

function totalDespesas($transacoes) {
    $total = 0;

    foreach ($transacoes as $transacao) {
        if ($transacao['tipo'] == 'Despesa') {
            $total += $transacao['valor'];
        }
    }

    return $total;
}

function calcularSaldo($transacoes) {
    return totalReceitas($transacoes) - totalDespesas($transacoes);
}

function percentualDespesa($valor, $totalDespesas) {
    if ($totalDespesas <= 0) {
        return 0;
    }

    return ($valor / $totalDespesas) * 100;
}
?>

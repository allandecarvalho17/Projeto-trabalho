<?php
require_once 'sessao.php';
require_once 'funcoes.php';
verificarLogin();

$transacoes = $_SESSION['transacoes'];
$totalDespesas = totalDespesas($transacoes);
$saldoAtual = 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histórico</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<main class="container">
    <section class="historico-box">
        <div class="historico-topo">
            <h1>Histórico de Movimentações</h1>
            <div>
                <a href="index.php" class="botao-secundario pequeno">Voltar</a>
                <a href="zerar.php" class="botao-zerar pequeno">Zerar Mês</a>
            </div>
        </div>

        <?php if (count($transacoes) == 0): ?>
            <p class="sem-dados">Nenhuma transação cadastrada.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Nome</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Impacto no saldo</th>
                        <th>% da despesa</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transacoes as $transacao): ?>
                        <?php
                        if ($transacao['tipo'] == 'Receita') {
                            $saldoAtual += $transacao['valor'];
                            $impacto = '+' . formatarMoeda($transacao['valor']);
                            $classe = 'texto-receita';
                            $percentual = '-';
                        } else {
                            $saldoAtual -= $transacao['valor'];
                            $impacto = '-' . formatarMoeda($transacao['valor']);
                            $classe = 'texto-despesa';
                            $percentual = number_format(percentualDespesa($transacao['valor'], $totalDespesas), 2, ',', '.') . '%';
                        }
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($transacao['data']); ?></td>
                            <td><?php echo htmlspecialchars($transacao['nome']); ?></td>
                            <td><span class="tag <?php echo strtolower($transacao['tipo']); ?>"><?php echo htmlspecialchars($transacao['tipo']); ?></span></td>
                            <td><?php echo formatarMoeda($transacao['valor']); ?></td>
                            <td class="<?php echo $classe; ?>"><?php echo $impacto; ?></td>
                            <td><?php echo $percentual; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="saldo-final">
                Saldo final: <?php echo formatarMoeda($saldoAtual); ?>
            </div>
        <?php endif; ?>
    </section>
</main>

</body>
</html>

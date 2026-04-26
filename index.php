<?php
require_once 'sessao.php';
require_once 'funcoes.php';
verificarLogin();

$msg = $_GET['msg'] ?? '';
$transacoes = $_SESSION['transacoes'];
$receitas = totalReceitas($transacoes);
$despesas = totalDespesas($transacoes);
$saldo = calcularSaldo($transacoes);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Financeiro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'menu.php'; ?>

<main class="container">
    <section class="cards">
        <div class="card receita">
            <h2>Total Receitas</h2>
            <p><?php echo formatarMoeda($receitas); ?></p>
        </div>

        <div class="card despesa">
            <h2>Total Despesas</h2>
            <p><?php echo formatarMoeda($despesas); ?></p>
        </div>

        <div class="card saldo">
            <h2>Saldo Disponível</h2>
            <p><?php echo formatarMoeda($saldo); ?></p>
        </div>
    </section>

    <section class="formulario-box">
        <h2>Nova Transação</h2>

        <form action="processar.php" method="POST" class="form-transacao">
            <div>
                <label>Nome</label>
                <input type="text" name="nome" placeholder="Ex: Salário, aluguel, mercado" required>
            </div>

            <div>
                <label>Valor</label>
                <input type="number" name="valor" placeholder="0,00" min="0.01" step="0.01" required>
            </div>

            <div>
                <label>Tipo</label>
                <select name="tipo" required>
                    <option value="Receita">Receita</option>
                    <option value="Despesa">Despesa</option>
                </select>
            </div>

            <button type="submit">Adicionar</button>
        </form>

        <?php if ($msg != ''): ?>
            <p class="mensagem sucesso"><?php echo htmlspecialchars($msg); ?></p>
        <?php endif; ?>

        <div class="acoes-centro">
            <a href="historico.php" class="botao-secundario">Ver Detalhes do Histórico</a>
        </div>
    </section>
</main>

</body>
</html>

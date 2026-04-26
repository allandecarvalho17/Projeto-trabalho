<?php
require_once 'sessao.php';

if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header("Location: index.php");
    exit();
}

$msg = $_GET['msg'] ?? '';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-body">

<div class="login-container">
    <div class="login-card">
        <div class="login-topo">
            <h1>Gestão avançada</h1>
            <p>Gestão Financeira Pessoal</p>
        </div>

        <form action="autenticar.php" method="POST" class="login-form">
            <label>Usuário</label>
            <input type="text" name="usuario" placeholder="Digite admin" required>

            <label>Senha</label>
            <input type="password" name="senha" placeholder="Digite 123" required>

            <button type="submit">Entrar no sistema</button>
        </form>

        <?php if ($msg != ''): ?>
            <p class="mensagem"><?php echo htmlspecialchars($msg); ?></p>
        <?php endif; ?>

        <p class="rodape-login">PHP Academic Project © 2026</p>
    </div>
</div>

</body>
</html>

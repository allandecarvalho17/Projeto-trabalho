<?php
$nomeUsuario = $_SESSION['usuario'] ?? 'Usuário';
?>

<div class="menu">
    <div class="marca">Gestão avançada</div>
    <div class="menu-direita">
        <span>Olá, <?php echo htmlspecialchars($nomeUsuario); ?></span>
        <a href="index.php">Dashboard</a>
        <a href="historico.php">Histórico</a>
        <a href="logout.php" class="sair">Sair</a>
    </div>
</div>

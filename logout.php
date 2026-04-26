<?php
require_once 'sessao.php';

session_destroy();

header("Location: login.php?msg=Você saiu do sistema");
exit();
?>

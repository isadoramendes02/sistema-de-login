<?php
session_start();
if (!isset($_SESSION['logado'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Dashboard</title></head>
<body>
    <h1>Olá, <?php echo $_SESSION['usuario_nome']; ?>!</h1>
    <p>Você está em uma área segura.</p>
    <a href="logout.php">Sair do sistema</a>
</body>
</html>

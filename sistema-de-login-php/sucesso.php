<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit;
}
?>

<h1>✅ Login Realizado com Sucesso!</h1>
<p>Bem-vindo(a), <?php echo $_SESSION['usuario']; ?>.</p>
<br>
<a href="logout.php">Sair do sistema</a>
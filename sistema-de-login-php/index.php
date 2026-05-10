<?php session_start(); ?>
<h2>Login do Sistema</h2>

<?php
// Mostra erro se a validação falhar
if (isset($_SESSION['erro'])) {
    echo "<p style='color:red'>" . $_SESSION['erro'] . "</p>";
    unset($_SESSION['erro']);
}
?>

<form action="validar.php" method="POST">
    Email: <input type="email" name="email" required><br><br>
    Senha: <input type="password" name="senha" required><br><br>
    <button type="submit">Entrar</button>
</form>
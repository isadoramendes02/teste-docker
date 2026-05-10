<?php
require_once 'config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Busca o usuário no banco de dados
    $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = ? AND senha = ?");
    $sql->execute([$email, $senha]);
    $usuario = $sql->fetch();

    if ($usuario) {
        // Se achou, salva na sessão e vai para o sucesso
        $_SESSION['usuario'] = $usuario['nome'];
        header("Location: sucesso.php");
    } else {
        // Se não achou, cria um erro e volta para o login
        $_SESSION['erro'] = "Usuário ou senha incorretos!";
        header("Location: index.php");
    }
    exit;
}
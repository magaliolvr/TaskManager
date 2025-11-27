<?php

session_start();

// Garantir que o formulário foi submetido corretamente
if (!isset($_POST["botaoAutenticar"])) {
    header("Location: sign-in.php");
    exit;
}

require_once "lib/Medoo.php";

$email = trim($_POST['email']);
$password = trim($_POST['password']);

// Buscar usuário no banco
$user = $basedados->get("users", "*", ["email" => $email]);

// Verifica usuário encontrado e senha correta
if ($user && password_verify($password, $user['password'])) {

    session_regenerate_id(true);

    // Guardar dados essenciais na sessão
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];

    header("Location: dashboard.php");
    exit;

} else {
    echo "<script>alert('Email ou senha inválidos.');</script>";
    echo "<script>window.location.href = 'sign-in.php';</script>";
    exit;
}

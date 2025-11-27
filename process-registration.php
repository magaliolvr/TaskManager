<?php

session_start();

// Garantir que o formulário foi submetido corretamente
if (!isset($_POST["botaoRegistration"])) {
    header("Location: register.php");
    exit;
}

require_once "lib/Medoo.php"; // ligação ao BD

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$password = $_POST['password'];




// 1 — Verificar se o email já existe
$existingUser = $basedados->get("users", "*", ["email" => $email]);

if ($existingUser) {
    echo "<script>alert('Este email já está registado.');</script>";
    echo "<script>window.location.href = 'sign-in.php';</script>";
    exit;
}

// 2 — Criar hash da senha
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// 3 — Inserir usuário no banco
$userId = $basedados->insert("users", [
    "name" => $name,
    "email" => $email,
    "password" => password_hash($password, PASSWORD_DEFAULT)
]);

// Medoo retorna o ID do novo registro
if ($userId) {

    // Evitar fixation attacks
    session_regenerate_id(true);

    // Guardar dados essenciais do usuário
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;

    header("Location: sign-in.php");
    exit;

} else {
    echo "<script>alert('Erro ao registar usuário.');</script>";
    echo "<script>window.location.href = 'register.php';</script>";
    exit;
}

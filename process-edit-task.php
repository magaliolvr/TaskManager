<?php
// Iniciar sessão
session_start();

// Verificar se usuário está logado
if (!isset($_SESSION["user_id"])) {
    header("Location: sign-in.php");
    exit();
}

$userLoggedId = $_SESSION["user_id"];

// Garante que o formulário foi submetido
if (!isset($_POST["botaoEnvio"])) {
    header("Location: dashboard.php");
    exit();
}


// RECEBE DADOS DO FORM
$task_id = $_POST["id"] ?? null;
$taskTitle = $_POST["title"] ?? null;
$description = $_POST["description"] ?? null;
$finalDate = $_POST["finalDate"] ?? null;
$priority = $_POST["priority"] ?? null;
$status = $_POST["status"] ?? null;
$assignee = $_POST["assignee"] ?? null;

// Valida se task_id foi enviado
if (!$task_id) {
    die("Erro: ID da tarefa não foi enviado.");
}


// DATABASE
require_once "lib/Medoo.php";
$database = $basedados; // renomeando para ficar claro


// UPDAT

$update = $database->update("task", [
    "title" => $taskTitle,
    "description" => $description,
    "priority" => $priority,
    "final_date" => $finalDate,
    "status" => $status,
    "assigned_to" => $assignee,
], [
    "id" => $task_id,
    "user_id" => $userLoggedId, // segurança: só pode editar sua própria tarefa
]);

// Verifica erro do Medoo
if ($update->rowCount() === 0) {
    // Pode ser porque nada mudou OU ID inválido
    // Apenas para debug temporário:
    // die("Nada foi atualizado. Verifique o ID ou os dados.");
}

// REDIRECIONA

header("Location: my-tasks.php");
exit();


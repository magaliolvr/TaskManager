<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: sign-in.php");
    exit();
}

$userLoggedId = $_SESSION["user_id"];

if (!isset($_POST["botaoEnvio"])) {
    header("Location: my-tasks.php");
    exit();
}

$task_id = $_POST["id"] ?? null;
$taskTitle = $_POST["title"] ?? null;
$description = $_POST["description"] ?? null;
$finalDate = $_POST["finalDate"] ?? null;
$priority = $_POST["priority"] ?? null;
$status = $_POST["status"] ?? null;
$assignee = $_POST["assignee"] ?? null;

if (!$task_id) {
    die("Erro: ID da tarefa não foi enviado.");
}

// Conecta ao banco
require_once "config.php"; // garante $basedados existe
$database = $basedados;

// Atualiza a tarefa
$update = $database->update("task", [
    "title" => $taskTitle,
    "description" => $description,
    "priority" => $priority,
    "final_date" => $finalDate,
    "status" => $status,
    "assigned_to" => $assignee,
], [
    "id" => $task_id,
    "assigned_to" => $userLoggedId // agora usamos a coluna correta
]);


if ($update === false) {
    $errorMessage = 'Erro ao atualizar tarefa.';
    if (isset($database->pdo) && is_object($database->pdo)) {
        $errorInfo = $database->pdo->errorInfo();
        if (isset($errorInfo[2]) && $errorInfo[2]) {
            $errorMessage .= ' ' . $errorInfo[2];
        } elseif (isset($errorInfo[0]) || isset($errorInfo[1])) {
            $errorMessage .= ' SQLSTATE: ' . ($errorInfo[0] ?? '') . ' Code: ' . ($errorInfo[1] ?? '');
        }
    }
    die($errorMessage);
}

header("Location: my-tasks.php");
exit();

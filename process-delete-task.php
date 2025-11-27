<?php
session_start();
require_once "config.php";

// Verifica login
if (!isset($_SESSION["user_id"])) {
    http_response_code(403);
    exit("NOT LOGGED");
}

$userLoggedId = $_SESSION["user_id"];

// Lê ID enviado via GET
$task_id = $_GET['id'] ?? null;
if (!$task_id) {
    http_response_code(400);
    exit("NO ID");
}

// Deletar somente se pertencer ao usuário
$deleted = $basedados->delete("task", [
    "id" => $task_id,
    "assigned_to" => $userLoggedId
]);

if ($deleted === false) {
    http_response_code(500);
    exit("DELETE ERROR");
}

echo "OK";

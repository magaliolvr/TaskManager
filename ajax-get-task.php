<?php
require_once __DIR__ . "/config.php";

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(["error" => "Not authenticated"]);
    exit;
}

if (!isset($_POST['task_id'])) {
    http_response_code(400);
    echo json_encode(["error" => "Task ID not provided"]);
    exit;
}

$taskId = (int) $_POST['task_id'];

// Obter dados da tarefa
$task = $basedados->get("task", [
    "[>]users" => ["assigned_to" => "id"]
], [
    "task.id",
    "task.title",
    "task.description",
    "task.final_date",
    "task.priority",
    "task.status",
    "assigned_to",
    "users.name(assigned_user)"
], [
    "task.id" => $taskId
]);

if (!$task) {
    echo json_encode(["error" => "Task not found"]);
    exit;
}

echo json_encode($task);

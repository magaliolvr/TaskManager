<?php
session_start();


if (!isset($_SESSION["user_id"])) {
    header("Location: sign-in.php");
    exit();
}
?>
<?php

//Garantir que o formulario foi submetido
if (!isset($_POST["botaoEnvio"])) {
    header("Location:create-task.php"); // redireciona para a pagina create-task.php
    exit; //se falhar ao redirecionar a pagina create-task, ele sai logo da pagina
}


// --- Recebe dados do formulário ---
$title = $_POST["taskTitle"] ?? '';
$description = $_POST["description"] ?? '';
$date = $_POST["finalDate"] ?? '';
$priority = $_POST["priority"] ?? '';
$status = $_POST["status"] ?? '';
$assignee = $_POST["assignee"] ?? '';


// limpar campos de valores perigosos (para guardar na base de dados)
$title = filter_var($title, FILTER_SANITIZE_STRING);
$description = filter_var($description, FILTER_SANITIZE_STRING);
$date = filter_var($date, FILTER_SANITIZE_STRING);
$priority = filter_var($priority, FILTER_SANITIZE_STRING);
$status = filter_var($status, FILTER_SANITIZE_STRING);
$assignee = filter_var($assignee, FILTER_SANITIZE_STRING);

// faz com que todo texto,em caso de codigo injetado, nao seja executado 
$title = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($description, ENT_QUOTES, 'UTF-8');
$priority = htmlspecialchars($priority, ENT_QUOTES, 'UTF-8');
$status = htmlspecialchars($status, ENT_QUOTES, 'UTF-8');
$assignee = htmlspecialchars($assignee, ENT_QUOTES, 'UTF-8');



// guardar dados na base de dados
require_once "lib/Medoo.php";

$basedados->insert("task", [
    "title" => $title,
    "description" => $description,
    "final_date" => $date,
    "priority" => $priority,
    "status" => $status,
    "assigned_to" => $assignee
]);

header("Location: dashboard.php");

?>
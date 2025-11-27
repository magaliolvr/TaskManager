<?php
require_once __DIR__ . "/config.php";

$currentUserId = $_SESSION["user_id"];

// Receber filtros
$text = $_POST["text"] ?? "";
$status = $_POST["status"] ?? "";
$priority = $_POST["priority"] ?? "";

// Construir filtros Medoo
$filters = [
    "assigned_to" => $currentUserId
];

if ($text !== "") {
    $filters["OR"] = [
        "task.title[~]" => $text,
        "task.description[~]" => $text
    ];
}

if ($status !== "" && $status !== "All Status") {
    $filters["task.status"] = $status;
}

if ($priority !== "" && $priority !== "All Priority") {
    $filters["task.priority"] = $priority;
}

// Buscar tarefas filtradas
$tasks = $basedados->select("task", [
    "[>]users" => ["assigned_to" => "id"]
], [
    "task.id",
    "task.title",
    "task.description",
    "task.priority",
    "task.final_date",
    "task.status",
    "users.name(assigned_user)"
], $filters);

if (!$tasks) {
    echo "<p class='text-muted'>No tasks match your search.</p>";
    exit;
}

// Usar o teu component()
foreach ($tasks as $t) {

    $priorityColors = [
        "Low" => "primary",
        "Medium" => "warning",
        "Normal" => "warning",
        "High" => "danger"
    ];

    $color = $priorityColors[$t["priority"]] ?? "primary";

    $bodyHtml = '
        <span class="badge mx-2 text-bg-' . $color . '">' . $t["priority"] . '</span>
        <span style="font-size:14px;" class="text-body-tertiary">' . $t['final_date'] . '</span>
    ';

    component("card-complete", [
        "header" => [
            "title" => $t["title"],
            "description" => $t["description"],
            "checkbox" => true
        ],
        "body" => $bodyHtml,
        "additional" => "
            <div class='mt-2'>
                <img src='./assets/favicon.ico' style='width: 24px; height: 24px;' class='rounded-circle'>
                <span style='font-size:14px;'>{$t['assigned_user']}</span>
            </div>
        ",
        "editNavigateTo" => "edit-task.php?id={$t['id']}"
    ]);
}

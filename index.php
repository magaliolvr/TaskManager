<?php
require_once __DIR__ . "/config.php";


// Verifica se o user está logado
if (!isset($_SESSION['user_id'])) {
    header("Location: sign-in.php");
    exit();
}

// Obter todas as tarefas e devolver total
$tasks = $basedados->select("task", "*");
$totalTasks = count($tasks);

// Obter tarefas por estado 
$tasksByStatus = [];
foreach (["To do", "In Progress", "Completed", "Cancelled"] as $status) {
    $tasksByStatus[$status] = count(array_filter($tasks, fn($t) => $t["status"] === $status));
    //o array filter filtra o array de tarefas, busca no arraay de tarefas, faz callback function para cada tarefa(explicando : verifica se o estado da tarefa é igual ao estado atual do loop), se for igual adiciona essa tarefa ao novo array que o array_filter está a criar.
}

// SELECT COM JOIN PARA OBTER O NOME DO UTILIZADOR
$task = $basedados->select("task", [
    "[>]users" => ["assigned_to" => "id"] // junta a tabela users onde task.assigned_to = users.id 
], [
    "task.id",
    "task.title",
    "task.priority",
    "task.final_date",
    "task.status",
    "users.name(assigned_user)"
]);
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <title>Dashboard</title>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/utils.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            addClassExceptLast(".task-list", ".card", "mb-3");
        });
    </script>
</head>

<body class="bg-light">

    <main class="d-flex flex-nowrap">

        <!-- Navbar -->
        <?php require_once "components/navbar.php"; ?>

        <div class="container text-start bg-light">

            <!-- Header -->
            <div class="row">
                <div class="col">
                    <h2>Dashboard</h2>
                    <p>Welcome back! Here's your task overview</p>
                </div>
            </div>

            <!-- Summary Cards -->


            <div class="row" style="display: flex; gap: 16px; height: auto; white-space: nowrap;">

                <!-- Total Tasks -->

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Total tasks</span>
                            <span><?= count($task); ?></span>
                        </div>
                    </div>
                </div>

                <!-- To Do -->

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>To Do</span>
                            <span><?= count(array_filter($task, fn($t) => $t["status"] === "To do")); ?></span>
                        </div>
                    </div>
                </div>

                <!-- In Progress -->

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>In Progress</span>
                            <span><?= count(array_filter($task, fn($t) => $t["status"] === "In Progress")); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Completed -->

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Completed</span>
                            <span><?= count(array_filter($task, fn($t) => $t["status"] === "Completed")); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Cancelled -->

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Cancelled</span>
                            <span><?= count(array_filter($task, fn($t) => $t["status"] === "Cancelled")); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task Cards -->
            <!-- <div class="row mt-4 gap-4">
                <div class="col">
                    <?php require "components/card-status.php"; ?>
                </div>

                <div class="col">
                    <?php require "components/card-priority.php"; ?>
                </div>
            </div> -->

            <!-- Recent Tasks -->
            <div class="card p-3 mt-4">
                <h2 class="fs-5">Recent Tasks</h2>
                <p>Your latest task activity</p>

                <?php if (empty($task)): ?>
                    <p>No tasks found.</p>
                <?php else: ?>

                    <div class="task-list">

                        <?php foreach ($task as $t): ?>

                            <?php
                            // Cores por prioridade
                            $priorityColors = [
                                "Low" => "primary",
                                "Normal" => "warning",
                                "High" => "danger"
                            ];

                            $color = $priorityColors[$t["priority"]] ?? "primary";

                            ?>

                            <?php
                            component("card-simple", [
                                "title" => $t["title"],
                                "assigned_to" => $t["assigned_user"],
                                "priority" => $t["priority"],
                                "final_date" => $t["final_date"],
                                "type" => $color
                            ]);
                            ?>

                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>

            </div>
        </div>

    </main>

</body>

</html>
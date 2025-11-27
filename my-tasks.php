<?php
require_once __DIR__ . "/config.php";


// só pode acessar se estiver logado
if (!isset($_SESSION['user_id'])) {
    header("Location: sign-in.php");
    exit();
}

$currentUserId = $_SESSION['user_id'];

// Busca tarefas do usuário com JOIN para pegar nome do usuário
$myTasks = $basedados->select("task", [
    "[>]users" => ["assigned_to" => "id"] // join users.id = task.assigned_to
], [
    "task.id",
    "task.title",
    "task.description",
    "task.priority",
    "task.final_date",
    "task.status",
    "users.name(assigned_user)" // nome do usuário como assigned_user
], [
    "assigned_to" => $currentUserId,

]);

$totalTasks = count($myTasks);

// Obter tarefas por estado 
$tasksByStatus = [];
foreach (["To do", "In Progress", "Completed", "Cancelled"] as $status) {
    $tasksByStatus[$status] = count(array_filter($myTasks, fn($t) => $t["status"] === $status));
    //o array filter filtra o array de tarefas, busca no arraay de tarefas, faz callback function para cada tarefa(explicando : verifica se o estado da tarefa é igual ao estado atual do loop), se for igual adiciona essa tarefa ao novo array que o array_filter está a criar.
}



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
            // Se houver cards já renderizados pelo PHP no carregamento inicial, aplica classes
            if (typeof addClassExceptLast === "function") {
                addClassExceptLast(".task-list", ".card", "mb-3");
            } else {
                console.warn("addClassExceptLast não encontrada. Verifica js/utils.js");
            }
        });

        // Função de carregamento (fetch) que reaplica a classe após atualizar o HTML
        function loadTasks() {
            const text = document.getElementById("inputSearch")?.value ?? "";
            const status = document.getElementById("inputStatus")?.value ?? "";
            const priority = document.getElementById("inputPriority")?.value ?? "";

            // opcional: mostrar spinner simples
            const container = document.querySelector(".task-list");
            if (container) container.innerHTML = '<div class="text-center my-3"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';

            fetch("ajax-search-tasks.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({
                    text: text,
                    status: status,
                    priority: priority
                })
            })
                .then(res => res.text())
                .then(html => {
                    const list = document.querySelector(".task-list");

                    // Se não existir .task-list, cria-a
                    if (!list) {
                        const wrapper = document.querySelector(".row.mt-4") || document.body;
                        const newList = document.createElement("div");
                        newList.className = "task-list";
                        wrapper.appendChild(newList);
                    }

                    // Atualiza o HTML
                    document.querySelector(".task-list").innerHTML = html;

                    // **Reaplica** as classes aos cards NOVAMENTE (agora que o HTML novo já está na página)
                    if (typeof addClassExceptLast === "function") {
                        addClassExceptLast(".task-list", ".card", "mb-3");
                    }
                })
                .catch(err => {
                    console.error("Erro no loadTasks:", err);
                    const list = document.querySelector(".task-list");
                    if (list) list.innerHTML = "<p class='text-danger'>Erro ao carregar tarefas</p>";
                });
        }

        // Debounce simples para evitar requests a cada tecla
        function debounce(fn, wait = 200) {
            let t;
            return (...args) => {
                clearTimeout(t);
                t = setTimeout(() => fn.apply(this, args), wait);
            };
        }

        const debouncedLoad = debounce(loadTasks, 250);

        // Registar listeners depois do DOM pronto
        document.addEventListener("DOMContentLoaded", () => {
            const inputSearch = document.getElementById("inputSearch");
            const inputStatus = document.getElementById("inputStatus");
            const inputPriority = document.getElementById("inputPriority");

            if (inputSearch) inputSearch.addEventListener("input", debouncedLoad);
            if (inputStatus) inputStatus.addEventListener("change", debouncedLoad);
            if (inputPriority) inputPriority.addEventListener("change", debouncedLoad);

            // Carrega a lista inicial (reaplica classes no final do fetch)
            debouncedLoad();
        });
    </script>


</head>

<body class="bg-light">

    <!-- Example Code Start -->
    <main class="d-flex flex-nowrap">

        <!-- Navbar -->
        <?php require_once "components/navbar.php" ?>

        <container class="container text-start bg-light">

            <!-- Header -->
            <div class="row">
                <div class="col">
                    <h2>My Tasks</h2>
                    <p>Manage and track your tasks efficiently</p>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row" style="display: flex; gap: 16px; height: auto; white-space: nowrap;">
                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Total tasks</span>
                            <span><?= count($myTasks); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>To Do</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "To do")); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>In Progress</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "In Progress")); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Completed</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "Completed")); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Cancelled</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "Cancelled")); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="row mt-4 gap-4">
                <div class="col">
                    <div class="card">
                        <div class="card-body d-flex gap-4 flex-wrap">
                            <div class="col-md-6">
                                <label for="inputSearch" class="form-label">Search</label>
                                <input type="search" class="form-control" id="inputSearch"
                                    placeholder="Search tasks...">
                            </div>

                            <div class="col-md-2">
                                <label for="inputStatus" class="form-label">Status</label>
                                <select id="inputStatus" class="form-select">
                                    <option selected>All Status</option>
                                    <option>To Do</option>
                                    <option>In Progress</option>
                                    <option>Completed</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="inputPriority" class="form-label">Priority</label>
                                <select id="inputPriority" class="form-select">
                                    <option selected>All Priority</option>
                                    <option>Low</option>
                                    <option>Medium</option>
                                    <option>High</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task Cards -->
            <div class="row mt-4 gap-4 ">

                <div class="">
                    <?php if (empty($myTasks)): ?>
                        <p>No tasks found.</p>
                    <?php else: ?>
                        <div class="task-list">
                            <?php foreach ($myTasks as $t): ?>

                                <?php
                                // Definindo cores por prioridade
                                $priorityColors = [
                                    "Low" => "primary",
                                    "Normal" => "warning",
                                    "High" => "danger"
                                ];

                                $color = $priorityColors[$t["priority"]] ?? "primary";

                                // HTML do corpo do card (badge + data final)
                                $bodyHtml = '
                                <span class="badge mx-2 text-bg-' . $color . '">' . $t["priority"] . '</span>
                                <span style="font-size:14px;" class="text-body-tertiary">' . $t['final_date'] . '</span>
                            ';

                                // Renderiza o card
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
                                    "editNavigateTo" => "edit-task.php?id={$t['id']}",

                                ]);
                                ?>

                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

        </container>

    </main>
    <!-- Example Code End -->
</body>

</html>